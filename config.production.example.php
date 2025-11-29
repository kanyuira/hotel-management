<?php
/**
 * Production Configuration Example
 * 
 * Copy this to src/inc/config.php and fill in your production values
 * NEVER commit the actual config.php with real credentials to version control
 */
return [
	'db' => [
		'host' => 'localhost', // Usually 'localhost' on shared hosting, or your DB server IP
		'port' => 3306,
		'database' => 'your_production_database_name',
		'username' => 'your_database_username',
		'password' => 'your_strong_database_password', // Use a strong password!
		'charset' => 'utf8mb4',
	],
	'app' => [
		// Set to '/' if your domain points directly to the public folder
		// Set to '/subfolder/' if installed in a subdirectory
		'base_url' => '/', // Update based on your hosting setup
	],
	'admin' => [
		// IMPORTANT: Use a hashed password in production!
		// Generate hash using: php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
		// Example hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
		'password' => '$2y$10$YOUR_HASHED_PASSWORD_HERE',
	],
];

