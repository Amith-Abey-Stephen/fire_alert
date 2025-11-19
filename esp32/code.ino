#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiClientSecure.h>
#include <ArduinoJson.h>
#include <DHT.h>
#include "time.h"

// ----- CONFIG - set these -----
const char* WIFI_SSID = "Infinix NOTE 40 5G";
const char* WIFI_PASS = "Samsunga20s@";

const char* FIREBASE_HOST = "https://fire-alert-system-fe2a1-default-rtdb.asia-southeast1.firebasedatabase.app";
const char* FIREBASE_AUTH = ""; 

const char* NODE_ID = "NODE001";

const int DHT_PIN = 4;
const int DHT_TYPE = DHT11;
const int MQ_PIN = 34;
const int FLAME_PIN = 35;
const int BUZZER_PIN = 2;

const unsigned long SEND_INTERVAL = 15UL * 1000UL;

// *** UPDATED THRESHOLDS ***
const int MQ_ALERT_THRESHOLD_RAW = 100;      // updated
const float MQ_ALERT_THRESHOLD_PPM = 50.0;   // updated
const int FLAME_ACTIVE_LEVEL = LOW;

// Cooldown
const unsigned long ALERT_COOLDOWN_MS = 60UL * 1000UL;

// ----- MQ CONFIG -----
const float RL = 5.0;         // Load resistor in kilo-ohms
float R0 = 10.0;              // Must be calibrated in clean air!

// ----- END CONFIG -----

DHT dht(DHT_PIN, DHT_TYPE);

unsigned long lastSend = 0;
unsigned long lastAlertAt = 0;
unsigned long buzzerUntil = 0;

// NTP Servers
const char* NTP_SERVER1 = "pool.ntp.org";
const char* NTP_SERVER2 = "time.nist.gov";

// WiFi connection helper
bool wifiConnect() {
  if (WiFi.status() == WL_CONNECTED) return true;
  Serial.printf("Connecting to WiFi %s ...\n", WIFI_SSID);
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  unsigned long start = millis();

  while (WiFi.status() != WL_CONNECTED && millis() - start < 20000) {
    delay(300);
    Serial.print(".");
  }
  Serial.println();

  if (WiFi.status() == WL_CONNECTED) {
    Serial.print("WiFi connected, IP: ");
    Serial.println(WiFi.localIP());
    return true;
  }

  Serial.println("WiFi connect timed out");
  return false;
}

// ISO timestamp
String isoTimeNow() {
  time_t now = time(nullptr);
  if (now == 0) {
    char buf[32];
    snprintf(buf, sizeof(buf), "uptime-ms-%lu", millis());
    return String(buf);
  }

  struct tm tm;
  gmtime_r(&now, &tm);
  char buf[32];
  strftime(buf, sizeof(buf), "%Y-%m-%dT%H:%M:%SZ", &tm);
  return String(buf);
}

// ----------------------
// CORRECT MQ SENSOR PPM
// ----------------------
float mqRawToApproxPpm(int raw) {
  if (raw <= 0) return 0;

  float vRatio = raw / 4095.0;
  if (vRatio <= 0 || vRatio >= 1) return 0;

  float Rs = RL * ((1.0 / vRatio) - 1.0);  // sensor resistance

  // MQ2 curve values (LPG)
  const float a = 574.25;
  const float b = -2.222;

  float ratio = Rs / R0;   // Rs/R0
  float ppm = a * pow(ratio, b);

  if (ppm < 0 || isnan(ppm) || isinf(ppm)) ppm = 0;
  return ppm;
}

// upload sensor data
bool sendSensorsToFirebase(float lpg_ppm, int lpg_raw, float temp_c, float hum, bool flame) {
  String url = String(FIREBASE_HOST);
  if (url.endsWith("/")) url.remove(url.length() - 1);
  url += "/nodes/" + String(NODE_ID) + "/sensors.json";

  if (strlen(FIREBASE_AUTH) > 0) {
    url += "?auth=";
    url += FIREBASE_AUTH;
  }

  StaticJsonDocument<256> doc;
  doc["lpg_ppm"] = lpg_ppm;
  doc["lpg_raw"] = lpg_raw;
  doc["temp"] = temp_c;
  doc["hum"] = hum;
  doc["flame"] = flame;
  doc["last_seen"] = isoTimeNow();
  doc["rssi"] = WiFi.RSSI();

  String payload;
  serializeJson(doc, payload);

  WiFiClientSecure client;
  client.setInsecure();
  HTTPClient https;

  if (!https.begin(client, url)) return false;

  https.addHeader("Content-Type", "application/json");
  int code = https.sendRequest("PATCH", payload);

  if (code > 0) {
    Serial.printf("PATCH %d\n", code);
    https.end();
    return (code >= 200 && code < 300);
  }

  Serial.printf("HTTP error: %s\n", https.errorToString(code).c_str());
  https.end();
  return false;
}

// push alert
bool pushAlertToFirebase(const char* type, float value, const char* level) {
  unsigned long now = millis();
  if (now - lastAlertAt < ALERT_COOLDOWN_MS) {
    Serial.println("Alert suppressed (cooldown)");
    return false;
  }

  String url = String(FIREBASE_HOST);
  if (url.endsWith("/")) url.remove(url.length() - 1);
  url += "/nodes/" + String(NODE_ID) + "/alerts.json";

  StaticJsonDocument<256> doc;
  doc["type"] = type;
  doc["value"] = value;
  doc["level"] = level;
  doc["status"] = "active";
  doc["created_at"] = isoTimeNow();

  String payload;
  serializeJson(doc, payload);

  WiFiClientSecure client;
  client.setInsecure();
  HTTPClient https;

  if (!https.begin(client, url)) return false;

  https.addHeader("Content-Type", "application/json");
  int code = https.POST(payload);

  if (code > 0) {
    Serial.printf("POST %d\n", code);
    String resp = https.getString();
    Serial.println("Response: " + resp);

    if (code >= 200 && code < 300) {
      lastAlertAt = now;
      https.end();
      return true;
    }
  }

  Serial.println("Alert POST failed");
  https.end();
  return false;
}

// buzzer
void beepBuzzer(unsigned long ms) {
  digitalWrite(BUZZER_PIN, HIGH);
  buzzerUntil = millis() + ms;
}

void setup() {
  Serial.begin(115200);
  delay(100);

  pinMode(FLAME_PIN, INPUT);
  pinMode(BUZZER_PIN, OUTPUT);
  digitalWrite(BUZZER_PIN, LOW);

  dht.begin();
  wifiConnect();
  configTime(0, 0, NTP_SERVER1, NTP_SERVER2);
  delay(2000);
}

void loop() {
  unsigned long now = millis();

  if (buzzerUntil && now >= buzzerUntil) {
    digitalWrite(BUZZER_PIN, LOW);
    buzzerUntil = 0;
  }

  if (now - lastSend < SEND_INTERVAL) {
    delay(100);
    return;
  }
  lastSend = now;

  float hum = dht.readHumidity();
  float temp = dht.readTemperature();

  int mqRaw = analogRead(MQ_PIN);
  float lpgPpm = mqRawToApproxPpm(mqRaw);

  int flameRaw = digitalRead(FLAME_PIN);
  bool flameDetected = (flameRaw == FLAME_ACTIVE_LEVEL);

  Serial.printf("Read: MQ raw=%d ppm=%.2f temp=%.1f hum=%.1f flame=%d\n",
                mqRaw, lpgPpm, temp, hum, flameDetected);

  if (wifiConnect()) {
    bool ok = sendSensorsToFirebase(lpgPpm, mqRaw, temp, hum, flameDetected);
    Serial.println(ok ? "Sensors uploaded" : "Upload failed");
  }

  bool shouldAlert = false;
  const char* alertType = nullptr;
  float alertValue = 0;
  const char* alertLevel = "critical";

  if (flameDetected) {
    shouldAlert = true;
    alertType = "flame";
    alertValue = 1.0;
    alertLevel = "critical";
  } else if (mqRaw >= MQ_ALERT_THRESHOLD_RAW || lpgPpm >= MQ_ALERT_THRESHOLD_PPM) {
    shouldAlert = true;
    alertType = "lpg";
    alertValue = mqRaw;
    alertLevel = "warning";
  }

  if (shouldAlert) {
    beepBuzzer(700);
    if (wifiConnect()) {
      bool posted = pushAlertToFirebase(alertType, alertValue, alertLevel);
      Serial.println(posted ? "Alert posted" : "Alert post failed");
    }
  }

  delay(50);
}
