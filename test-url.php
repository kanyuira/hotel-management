<?php
// Simple test to find the correct URL
echo "<h1>URL Test</h1>";
echo "<p>If you can see this, PHP is working!</p>";
echo "<p><strong>Current URL:</strong> " . htmlspecialchars($_SERVER['REQUEST_URI']) . "</p>";
echo "<p><strong>Script Name:</strong> " . htmlspecialchars($_SERVER['SCRIPT_NAME']) . "</p>";
echo "<p><strong>Document Root:</strong> " . htmlspecialchars($_SERVER['DOCUMENT_ROOT']) . "</p>";

// Calculate base URL
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
$baseUrl = rtrim($scriptPath, '/') . '/';
if ($baseUrl === '//') $baseUrl = '/';

echo "<p><strong>Suggested base_url:</strong> <code>" . htmlspecialchars($baseUrl) . "</code></p>";
echo "<p>Copy this value to <code>src/inc/config.php</code> in the 'base_url' field.</p>";

echo "<hr>";
echo "<h2>Try these URLs:</h2>";
echo "<ul>";
echo "<li><a href='public/'>Go to public/index.php</a></li>";
echo "<li><a href='public/check.php'>Run diagnostic check</a></li>";
echo "</ul>";

