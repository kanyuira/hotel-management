<?php
require_once __DIR__ . '/../src/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo "Method Not Allowed";
	exit;
}

$pdo = get_db();

$roomId = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
$checkIn = trim($_POST['check_in'] ?? '');
$checkOut = trim($_POST['check_out'] ?? '');
$guestName = trim($_POST['guest_name'] ?? '');
$guestEmail = trim($_POST['guest_email'] ?? '');

if (!$roomId || !$checkIn || !$checkOut || !$guestName || !$guestEmail) {
	http_response_code(400);
	echo "Missing required fields.";
	exit;
}

$in = DateTime::createFromFormat('Y-m-d', $checkIn);
$out = DateTime::createFromFormat('Y-m-d', $checkOut);
if (!$in || !$out || $out <= $in) {
	http_response_code(400);
	echo "Invalid date range.";
	exit;
}

$pdo->beginTransaction();
try {
	// Validate room exists
	$room = $pdo->prepare("SELECT id, price_per_night FROM rooms WHERE id = ?");
	$room->execute([$roomId]);
	$roomRow = $room->fetch(PDO::FETCH_ASSOC);
	if (!$roomRow) {
		throw new RuntimeException("Room not found");
	}

	// Check availability (no overlap)
	$overlap = $pdo->prepare("
		SELECT COUNT(*) FROM bookings
		WHERE room_id = ?
		  AND NOT (check_out <= ? OR check_in >= ?)
	");
	$overlap->execute([$roomId, $checkIn, $checkOut]);
	if ((int)$overlap->fetchColumn() > 0) {
		throw new RuntimeException("Selected dates are not available.");
	}

	$nights = (int)$in->diff($out)->days;
	$total = $nights * (float)$roomRow['price_per_night'];

	$ins = $pdo->prepare("
		INSERT INTO bookings (room_id, guest_name, guest_email, check_in, check_out, total_price, created_at)
		VALUES (?, ?, ?, ?, ?, ?, NOW())
	");
	$ins->execute([$roomId, $guestName, $guestEmail, $checkIn, $checkOut, $total]);
	$bookingId = (int)$pdo->lastInsertId();

	$pdo->commit();
} catch (Throwable $e) {
	$pdo->rollBack();
	http_response_code(400);
	echo htmlspecialchars($e->getMessage());
	exit;
}

$base = app_url();
header("Location: " . $base . "success.php?id=" . $bookingId);
exit;



