<?php
// src/lib/firebase.php
$config = require __DIR__ . '/../config.php';

function firebase_get($path = ''){
    // Ensure we have config available inside function scope
    $cfg = $GLOBALS['config'] ?? null;
    if (!$cfg) {
        // fallback: try to require config (safe because config.php returns an array)
        $cfg = @require __DIR__ . '/../config.php';
    }
    $base = rtrim($cfg['FIREBASE_URL'] ?? '', '/');
    if ($base === '') return null;
    $url = $base . ($path ? '/' . ltrim($path, '/') : '') . '.json';
    // Try file_get_contents first (if allowed), else fallback to cURL.
    // This makes RTDB reads more reliable across different PHP setups.
    if (ini_get('allow_url_fopen')){
        $ctx = stream_context_create([
            'http' => ['timeout' => 5],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]
        ]);
        $res = @file_get_contents($url, false, $ctx);
        if ($res !== false) {
            return json_decode($res, true);
        }
        error_log("firebase_get: file_get_contents failed for $url");
    }

    if (function_exists('curl_init')){
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        // verify TLS by default; change only for debugging
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        $res = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($res !== false && $httpCode >= 200 && $httpCode < 300){
            curl_close($ch);
            return json_decode($res, true);
        }
        $err = curl_error($ch);
        error_log("firebase_get curl error: $err ; http_code=$httpCode ; url=$url");
        curl_close($ch);
    } else {
        error_log('firebase_get: allow_url_fopen disabled and curl not available');
    }

    return null;
}

function get_node_sensors(string $node_id){
    return firebase_get("nodes/{$node_id}/sensors");
}

function get_all_nodes_from_rtdb(){
    return firebase_get('nodes');
}

function get_node_alerts(string $node_id){
    return firebase_get("nodes/{$node_id}/alerts");
}
