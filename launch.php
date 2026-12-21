<?php
// Returns ip/port for ONE server id. servers.json never contains addresses.
// Put the real addresses in $SERVERS below (or read them from a file outside the web root).
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$SERVERS = [
    '1' => ['ip' => '188.127.241.74', 'port' => 3182, 'status' => 'online'],
    '2' => ['ip' => '188.127.241.74', 'port' => 3182, 'status' => 'maintenance'],
];

$id = $_GET['id'] ?? '';
if (!isset($SERVERS[$id]) || $SERVERS[$id]['status'] !== 'online') {
    http_response_code(404);
    echo json_encode(['error' => 'server not available']);
    exit;
}
echo json_encode(['ip' => $SERVERS[$id]['ip'], 'port' => $SERVERS[$id]['port']]);
