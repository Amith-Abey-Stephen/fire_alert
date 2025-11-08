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
    // Use file_get_contents for simplicity; in production use cURL with retries
    $ctx = stream_context_create(['http' => ['timeout' => 5]]);
    $res = @file_get_contents($url, false, $ctx);
    if ($res === false) return null;
    return json_decode($res, true);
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
