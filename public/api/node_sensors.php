<?php
// public/api/node_sensors.php
// Proxy endpoint to fetch node sensors from Firebase RTDB via server-side code.
// Query: /public/api/node_sensors.php?node=NODE_ID

require_once __DIR__ . '/../../src/lib/firebase.php';

header('Content-Type: application/json; charset=utf-8');

$node = $_GET['node'] ?? null;
if (!$node) {
    http_response_code(400);
    echo json_encode(['error' => 'node parameter required']);
    exit;
}

$data = get_node_sensors($node);
if ($data === null) {
    // upstream read failed
    http_response_code(502);
    echo json_encode(null);
    exit;
}

echo json_encode($data);
