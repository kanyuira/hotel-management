<?php
require_once __DIR__ . '/../src/inc/db.php';
require_once __DIR__ . '/../src/inc/layout.php';

$pdo = get_db();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
	SELECT b.id, b.guest_name, b.guest_email, b.check_in, b.check_out, b.total_price,
	       r.name AS room_name
	FROM bookings b
	JOIN rooms r ON r.id = b.room_id
	WHERE b.id = ?
");
$stmt->execute([$id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
	http_response_code(404);
	echo "Booking not found";
	exit;
}
?>
<?php render_header('Booking Confirmed'); ?>
	<main class="container">
		<section class="confirmation">
			<h1>Booking Confirmed</h1>
			<p>Thank you, <?php echo htmlspecialchars($booking['guest_name']); ?>. Your reservation is confirmed.</p>
			<ul class="details">
				<li><strong>Booking #</strong> <?php echo (int)$booking['id']; ?></li>
				<li><strong>Room</strong> <?php echo htmlspecialchars($booking['room_name']); ?></li>
				<li><strong>Dates</strong> <?php echo htmlspecialchars($booking['check_in']); ?> → <?php echo htmlspecialchars($booking['check_out']); ?></li>
				<li><strong>Total</strong> $<?php echo number_format((float)$booking['total_price'], 2); ?></li>
				<li><strong>Email</strong> <?php echo htmlspecialchars($booking['guest_email']); ?></li>
			</ul>
			<a class="btn btn--primary" href="<?php echo app_url(); ?>">Back to Home</a>
		</section>
	</main>
<?php render_footer(); ?>



