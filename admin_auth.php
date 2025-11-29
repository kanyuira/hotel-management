<?php
require_once __DIR__ . '/db.php';

function admin_session_start(): void {
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
}

function admin_is_logged_in(): bool {
	admin_session_start();
	return !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

function admin_require_login(): void {
	if (!admin_is_logged_in()) {
		$loginUrl = app_url('admin/login.php');
		header('Location: ' . $loginUrl);
		exit;
	}
}

function admin_login(string $password): bool {
	admin_session_start();
	$config = get_config();
	$storedPassword = $config['admin']['password'] ?? '';
	
	// Check if stored password is a hash (starts with $2y$ for bcrypt)
	// If it's a hash, use password_verify; otherwise, use hash_equals for backward compatibility
	if (strpos($storedPassword, '$2y$') === 0) {
		$valid = password_verify($password, $storedPassword);
	} else {
		// Backward compatibility: plain text comparison (INSECURE - should be migrated)
		$valid = hash_equals($storedPassword, $password);
	}
	
	if ($valid) {
		$_SESSION['is_admin'] = true;
	}
	return $valid;
}

function admin_logout(): void {
	admin_session_start();
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	session_destroy();
}



