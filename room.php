<?php
require_once __DIR__ . '/../src/inc/db.php';
require_once __DIR__ . '/../src/inc/layout.php';

$pdo = get_db();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT id, name, description, price_per_night, thumbnail_url, image_url FROM rooms WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
	http_response_code(404);
	echo "Room not found";
	exit;
}
?>
<?php render_header($room['name']); ?>
	<main class="container">
		<article class="room-detail">
			<img class="room-detail__img" src="<?php echo htmlspecialchars($room['image_url'] ?: $room['thumbnail_url']); ?>" alt="<?php echo htmlspecialchars($room['name']); ?>">
			<div class="room-detail__body">
				<h1 class="room-detail__title"><?php echo htmlspecialchars($room['name']); ?></h1>
				<p class="room-detail__desc"><?php echo nl2br(htmlspecialchars($room['description'])); ?></p>
				<p class="room-detail__price"><strong>$<?php echo number_format($room['price_per_night'], 2); ?></strong> / night</p>
			</div>
		</article>

		<section class="booking">
			<h2 class="section-title">Book this room</h2>
			<form class="booking__form" action="<?php echo app_url('booking.php'); ?>" method="post" id="booking-form">
				<input type="hidden" name="room_id" value="<?php echo (int)$room['id']; ?>">
				<div class="grid">
					<label class="field">
						<span>Check-in</span>
						<input type="date" name="check_in" required>
					</label>
					<label class="field">
						<span>Check-out</span>
						<input type="date" name="check_out" required>
					</label>
					<label class="field">
						<span>Full name</span>
						<input type="text" name="guest_name" placeholder="John Doe" required>
					</label>
					<label class="field">
						<span>Email</span>
						<input type="email" name="guest_email" placeholder="john@example.com" required>
					</label>
				</div>
				<div class="booking__actions">
					<button type="button" class="btn btn--ghost" id="check-availability" data-room="<?php echo (int)$room['id']; ?>">Check Availability</button>
					<button type="submit" class="btn btn--primary">Confirm Booking</button>
				</div>
				<p class="booking__status" id="availability-status" aria-live="polite"></p>
			</form>
		</section>
	</main>
<?php render_footer(); ?>



