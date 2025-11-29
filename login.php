<?php
require_once __DIR__ . '/../../src/inc/admin_auth.php';
require_once __DIR__ . '/../../src/inc/layout.php';

if (admin_is_logged_in()) {
	header('Location: ' . app_url('admin/bookings.php'));
	exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$password = $_POST['password'] ?? '';
	if (admin_login($password)) {
		header('Location: ' . app_url('admin/bookings.php'));
		exit;
	}
	$error = 'Invalid password.';
}
?>
<?php render_header('Admin Login'); ?>
	<main class="container">
		<section class="booking" style="max-width:420px;margin:40px auto;">
			<h1 class="section-title">Admin Login</h1>
			<form method="post" class="booking__form">
				<label class="field">
					<span>Password</span>
					<input type="password" name="password" required>
				</label>
				<div class="booking__actions">
					<button type="submit" class="btn btn--primary">Sign in</button>
				</div>
				<?php if ($error): ?>
				<p class="booking__status" style="color:#fca5a5;"><?php echo htmlspecialchars($error); ?></p>
				<?php endif; ?>
			</form>
		</section>
	</main>
<?php render_footer(); ?>



