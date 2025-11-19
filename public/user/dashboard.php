<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/firebase.php';
require_role('user');
$u = current_user();
$config = require __DIR__ . '/../../src/config.php';

$assigned = $u['assigned_node'] ?? null;
$summary = [];
$sensors = null;
$online = false;
if ($assigned){
  $sensors = get_node_sensors($assigned);
  $summary['last_seen'] = $sensors['last_seen'] ?? 'N/A';
  // Consider node online if sensors array present and last_seen looks set
  $online = is_array($sensors) && !empty($sensors['last_seen']);
} else {
  $summary['last_seen'] = 'N/A';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>User Dashboard - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'dashboard'; require __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-6 max-w-7xl">
      <header class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-extrabold">Dashboard</h2>
        <div class="text-sm text-slate-300">Last updated: <span id="lastUpdated"><?=$summary['last_seen'] ?? 'N/A'?></span></div>
      </header>

      <!-- Live sensors card (populated by Firebase realtime or server polling) -->
      <div id="sensorsCard" class="feature-card p-4 mb-6 hidden">
        <div class="grid grid-cols-2 gap-3">
          <div><strong>LPG</strong><div id="lpgVal">- ppm</div></div>
          <div><strong>Temp</strong><div id="tempVal">- °C</div></div>
          <div><strong>Hum</strong><div id="humVal">- %</div></div>
          <div><strong>Flame</strong><div id="flameBadge" class="text-sm">No</div></div>
        </div>
        <div class="text-xs text-slate-400 mt-3">Last seen: <span id="lastSeen">-</span> • RSSI: <span id="rssiVal">-</span></div>
      </div>

      <section class="grid grid-cols-3 gap-4">
        <div class="p-4 feature-card">
          <h3 class="text-sm">Assigned Node</h3>
            <?php if (!$assigned): ?>
              <div class="text-slate-400">No nodes are assigned to your account. Request access to see readings.</div>
              <div class="mt-3">
                <label class="text-sm text-slate-400">Or enter a node id to view readings (testing):</label>
                <div class="flex gap-2 mt-2">
                  <input id="manualNodeInput" class="px-2 py-1 bg-slate-800 rounded border border-slate-700 text-slate-100" placeholder="NODE001">
                  <button id="manualNodeBtn" class="btn-primary">Connect</button>
                </div>
                <div class="text-xs text-slate-500 mt-1">This is for testing only — assign a node to your account in the admin panel for permanent access.</div>
              </div>
          else {
                // Polling fallback using a server-side proxy to avoid CORS/TLS problems.
                const pageAssignedNode = <?= json_encode($assigned ?? '') ?>;
                const proxyUrlBase = '/fire-alert/public/api/node_sensors.php?node=';
                const getNodeId = () => {
                  const manual = document.getElementById('manualNodeInput')?.value?.trim();
                  return (manual && manual.length > 0) ? manual : pageAssignedNode;
                };

                const update = async () => {
                  try {
                    const nodeId = getNodeId();
                    if (!nodeId) return; // nothing to poll
                    console.debug('proxy-poller: requesting', nodeId);
                    const res = await fetch(proxyUrlBase + encodeURIComponent(nodeId));
                    if (!res.ok) {
                      console.warn('proxy-poller: non-OK response', res.status);
                      return;
                    }
                    const s = await res.json();
                    console.debug('proxy-poller: result', s);
                    if (!s) return;
                    const card = document.getElementById('sensorsCard'); if (card) card.classList.remove('hidden');
                    document.getElementById('lpgVal').textContent = (s.lpg_ppm ?? s.lpg ?? '-') + ' ppm';
                    document.getElementById('tempVal').textContent = (s.temp ?? '-') + ' °C';
                    document.getElementById('humVal').textContent = (s.hum ?? '-') + ' %';
                    document.getElementById('flameBadge').textContent = s.flame ? 'Yes' : 'No';
                    document.getElementById('lastSeen').textContent = s.last_seen ?? '-';
                    document.getElementById('rssiVal').textContent = s.rssi ?? '-';
                    const pre = document.getElementById('sensorsPre'); if (pre) pre.classList.add('hidden');
                    const noData = document.getElementById('noSensorData'); if (noData) noData.classList.add('hidden');
                    const lu = document.getElementById('lastUpdated'); if (lu) lu.textContent = new Date().toISOString();
                  } catch (e) { console.error('proxy-poller error', e); }
                };

                // initial
                update();
                // poll every 10s
                setInterval(update, 10000);

                // Wire Connect button (if present) to trigger immediate update
                document.getElementById('manualNodeBtn')?.addEventListener('click', (e) => { e.preventDefault(); update(); });
          }
              <div class="text-slate-400">No nodes are assigned to your account. Request access to see readings.</div>
            <?php else: ?>
              <div id="liveReadings">
                <?php if ($sensors && is_array($sensors)): ?>
                  <pre id="sensorsPre" class="hidden"><?=htmlspecialchars(json_encode($sensors, JSON_PRETTY_PRINT))?></pre>
                <?php else: ?>
                  <div class="text-slate-400" id="noSensorData">No sensor data available for the assigned node.</div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
        </div>
      </section>
    
      <!-- Realtime alerts container (populated by Firebase onChildAdded) -->
      <div id="alertsContainer" class="mt-4"></div>
    </main>
  </div>

  <script src="/fire-alert/assets/js/main.js"></script>
  <script>
    // Expose server FIREBASE_URL to client for polling fallback
    // normalize: ensure no trailing slash
    window.FIREBASE_URL = (<?= json_encode($config['FIREBASE_URL'] ?? '') ?> || '').replace(/\/+$|\/$/g,'');
    console.debug('FIREBASE_URL', window.FIREBASE_URL);
  </script>
  <!-- Firebase realtime client (replace firebaseConfig with your project config) -->
  <script type="module">
    // Paste your Firebase web config object here (from Project Settings)
    const firebaseConfig = {
      // apiKey: "...",
      // authDomain: "...",
      // databaseURL: "https://your-db.firebaseio.com",
      // projectId: "...",
      // storageBucket: "...",
      // messagingSenderId: "...",
      // appId: "..."
    };

    // If you don't want to enable realtime on this page, leave firebaseConfig empty.
    if (Object.keys(firebaseConfig).length > 0) {
      import('https://www.gstatic.com/firebasejs/9.22.1/firebase-app.js').then(({ initializeApp }) => {
        import('https://www.gstatic.com/firebasejs/9.22.1/firebase-database.js').then(dbMod => {
          const app = initializeApp(firebaseConfig);
          const db = dbMod.getDatabase(app);
          const sensorsRef = dbMod.ref(db, `nodes/${(<?= json_encode($assigned ?? '') ?>)}/sensors`);
          dbMod.onValue(sensorsRef, snap => {
            const s = snap.val();
            if (!s) return;
            // show sensors card
            const card = document.getElementById('sensorsCard');
            if (card) card.classList.remove('hidden');
            document.getElementById('lpgVal').textContent = (s.lpg_ppm ?? s.lpg ?? '-') + ' ppm';
            document.getElementById('tempVal').textContent = (s.temp ?? '-') + ' °C';
            document.getElementById('humVal').textContent = (s.hum ?? '-') + ' %';
            document.getElementById('flameBadge').textContent = s.flame ? 'Yes' : 'No';
            document.getElementById('lastSeen').textContent = s.last_seen ?? '-';
            document.getElementById('rssiVal').textContent = s.rssi ?? '-';
            // hide fallback pre/no-data
            const pre = document.getElementById('sensorsPre'); if (pre) pre.classList.add('hidden');
            const noData = document.getElementById('noSensorData'); if (noData) noData.classList.add('hidden');
          });

          // subscribe to alerts and prepend to container
          const alertsRef = dbMod.ref(db, `nodes/${nodeId}/alerts`);
          dbMod.onChildAdded(alertsRef, snap => {
            const a = snap.val();
            if (!a) return;
            const container = document.getElementById('alertsContainer');
            if (!container) return;
            const el = document.createElement('div');
            el.className = 'feature-card p-3 mb-2';
            el.innerHTML = `<div class="flex justify-between"><div><strong>${a.type}</strong> — <small class="text-slate-400">${a.created_at}</small></div><div class="px-3 py-1 rounded-full ${a.level==='critical' ? 'status-danger' : 'status-warning'}">${a.level}</div></div><div class="text-sm mt-2">Value: ${a.value}</div>`;
            container.prepend(el);
          });
        });
      });
    }
    else {
        // Polling fallback using REST if firebaseConfig is not provided.
        // Imports the small helper in assets/js/firebase.js which performs a fetch to FIREBASE_URL.
        import('/fire-alert/assets/js/firebase.js').then(mod => {
          const nodeId = <?= json_encode($assigned ?? '') ?>;
          if (!nodeId) return;
          const update = async () => {
            try {
              console.debug('poller: fetching node', nodeId, 'from', window.FIREBASE_URL);
              const s = await mod.fetchNode(nodeId);
              console.debug('poller: fetch result', s);
              if (!s) return;
              const card = document.getElementById('sensorsCard'); if (card) card.classList.remove('hidden');
              document.getElementById('lpgVal').textContent = (s.lpg_ppm ?? s.lpg ?? '-') + ' ppm';
              document.getElementById('tempVal').textContent = (s.temp ?? '-') + ' °C';
              document.getElementById('humVal').textContent = (s.hum ?? '-') + ' %';
              document.getElementById('flameBadge').textContent = s.flame ? 'Yes' : 'No';
              document.getElementById('lastSeen').textContent = s.last_seen ?? '-';
              document.getElementById('rssiVal').textContent = s.rssi ?? '-';
              const pre = document.getElementById('sensorsPre'); if (pre) pre.classList.add('hidden');
              const noData = document.getElementById('noSensorData'); if (noData) noData.classList.add('hidden');
              const lu = document.getElementById('lastUpdated'); if (lu) lu.textContent = new Date().toISOString();
            } catch(e){ console.error('poller error', e); }
          };
          // initial
          update();
          // poll every 10s
          setInterval(update, 10000);
        }).catch(e => console.error('Polling fallback load failed', e));
      }
  </script>
</body>
</html>
