<?php
// public/api/all_nodes.php
// Returns the full /nodes object from Firebase RTDB via server-side fetch.

require_once __DIR__ . '/../../src/lib/firebase.php';

header('Content-Type: application/json; charset=utf-8');

$data = get_all_nodes_from_rtdb();
if ($data === null) {
    http_response_code(502);
    echo json_encode(null);
    exit;
}

echo json_encode($data);
