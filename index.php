<?php
require_once __DIR__ . '/../src/inc/db.php';
require_once __DIR__ . '/../src/inc/layout.php';

$pdo = get_db();

$stmt = $pdo->query("SELECT id, name, description, price_per_night, thumbnail_url FROM rooms ORDER BY price_per_night ASC");
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php render_header('Home'); ?>
	<main class="container">
		<section class="hero">
			<div class="hero__content">
				<h1 class="hero__title">Discover Your Perfect Stay</h1>
				<p class="hero__subtitle">Book modern, cozy rooms with seamless online reservations.</p>
				<a class="btn btn--primary" href="#rooms">Browse Rooms</a>
			</div>
		</section>

		<section id="rooms" class="rooms">
			<h2 class="section-title">Available Rooms</h2>
			<div class="rooms__grid">
				<?php foreach ($rooms as $room): ?>
					<article class="room-card">
						<img class="room-card__img" src="<?php echo htmlspecialchars($room['thumbnail_url']); ?>" alt="<?php echo htmlspecialchars($room['name']); ?>">
						<div class="room-card__body">
							<h3 class="room-card__title"><?php echo htmlspecialchars($room['name']); ?></h3>
							<p class="room-card__desc"><?php echo htmlspecialchars(mb_strimwidth($room['description'], 0, 120, '…')); ?></p>
							<div class="room-card__footer">
								<span class="room-card__price">$<?php echo number_format($room['price_per_night'], 2); ?>/night</span>
								<a class="btn btn--outline" href="<?php echo app_url('room.php?id=' . (int)$room['id']); ?>">View</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	</main>
<?php render_footer(); ?>



