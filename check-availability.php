<?php
require_once __DIR__ . '/../../src/inc/db.php';
header('Content-Type: application/json');

try {
	if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
		http_response_code(405);
		echo json_encode(['ok' => false, 'error' => 'Method Not Allowed']);
		exit;
	}
	$pdo = get_db();
	$roomId = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;
	$checkIn = trim($_GET['check_in'] ?? '');
	$checkOut = trim($_GET['check_out'] ?? '');
	if (!$roomId || !$checkIn || !$checkOut) {
		http_response_code(400);
		echo json_encode(['ok' => false, 'error' => 'Missing parameters']);
		exit;
	}
	$in = DateTime::createFromFormat('Y-m-d', $checkIn);
	$out = DateTime::createFromFormat('Y-m-d', $checkOut);
	if (!$in || !$out || $out <= $in) {
		http_response_code(400);
		echo json_encode(['ok' => false, 'error' => 'Invalid date range']);
		exit;
	}
	// Check overlap
	$overlap = $pdo->prepare("
		SELECT COUNT(*) FROM bookings
		WHERE room_id = ?
		  AND NOT (check_out <= ? OR check_in >= ?)
	");
	$overlap->execute([$roomId, $checkIn, $checkOut]);
	$available = ((int)$overlap->fetchColumn() === 0);
	echo json_encode(['ok' => true, 'available' => $available]);
} catch (Throwable $e) {
	http_response_code(500);
	echo json_encode(['ok' => false, 'error' => 'Server error']);
}



