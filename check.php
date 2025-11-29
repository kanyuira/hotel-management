<?php
// Diagnostic script to check what's wrong
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Hotel Management - Diagnostic Check</h1>";

echo "<h2>1. PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";

echo "<h2>2. Configuration</h2>";
try {
	require_once __DIR__ . '/../src/inc/db.php';
	$config = get_config();
	echo "✓ Config loaded<br>";
	echo "Base URL: " . htmlspecialchars($config['app']['base_url']) . "<br>";
	echo "Database: " . htmlspecialchars($config['db']['database']) . "<br>";
	echo "Database Host: " . htmlspecialchars($config['db']['host']) . "<br>";
	echo "Database User: " . htmlspecialchars($config['db']['username']) . "<br>";
} catch (Exception $e) {
	echo "✗ Config error: " . htmlspecialchars($e->getMessage()) . "<br>";
}

echo "<h2>3. Database Connection</h2>";
try {
	// db.php already required above
	$pdo = get_db();
	echo "✓ Database connected<br>";
	
	// Check if tables exist
	$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
	echo "Tables found: " . count($tables) . "<br>";
	if (count($tables) > 0) {
		echo "Tables: " . implode(", ", $tables) . "<br>";
		
		// Check rooms
		$roomCount = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
		echo "Rooms in database: " . $roomCount . "<br>";
	} else {
		echo "⚠ No tables found - you need to import database/schema.sql<br>";
	}
} catch (PDOException $e) {
	echo "✗ Database error: " . htmlspecialchars($e->getMessage()) . "<br>";
	echo "Make sure:<br>";
	echo "- MySQL is running<br>";
	echo "- Database 'hotel_management' exists<br>";
	echo "- Credentials in config.php are correct<br>";
} catch (Exception $e) {
	echo "✗ Error: " . htmlspecialchars($e->getMessage()) . "<br>";
}

echo "<h2>4. File Structure</h2>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Config file exists: " . (file_exists(__DIR__ . '/../src/inc/config.php') ? '✓' : '✗') . "<br>";
echo "Database schema exists: " . (file_exists(__DIR__ . '/../database/schema.sql') ? '✓' : '✗') . "<br>";

echo "<h2>5. URL Information</h2>";
echo "Current URL: " . htmlspecialchars($_SERVER['REQUEST_URI']) . "<br>";
echo "Server name: " . htmlspecialchars($_SERVER['SERVER_NAME']) . "<br>";
echo "Document root: " . htmlspecialchars($_SERVER['DOCUMENT_ROOT']) . "<br>";

