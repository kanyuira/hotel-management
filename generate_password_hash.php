<?php
/**
 * Utility script to generate a password hash for admin authentication.
 * 
 * Usage: php generate_password_hash.php "your-password"
 * Or run interactively: php generate_password_hash.php
 */

if (php_sapi_name() === 'cli') {
	$password = $argv[1] ?? null;
	
	if ($password === null) {
		echo "Enter admin password: ";
		$password = trim(fgets(STDIN));
		if (empty($password)) {
			echo "Error: Password cannot be empty.\n";
			exit(1);
		}
	}
	
	$hash = password_hash($password, PASSWORD_DEFAULT);
	echo "\n";
	echo "Generated password hash:\n";
	echo $hash . "\n\n";
	echo "Copy this hash to your config.php file:\n";
	echo "'admin' => [\n";
	echo "    'password' => '" . $hash . "',\n";
	echo "],\n\n";
} else {
	http_response_code(403);
	echo "This script can only be run from the command line.";
}

