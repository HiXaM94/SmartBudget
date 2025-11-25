<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "<h1>Debug Entry Point</h1>";
echo "<p>PHP is working.</p>";
session_start();
echo "<p>Session started.</p>";
$files = [
    'app/utils/SimpleLang.php',
    'config/database.php',
    'app/controllers/AuthController.php'
];
foreach ($files as $f) {
    echo "<p>Checking $f: " . (file_exists(__DIR__ . '/' . $f) ? 'EXISTS' : 'MISSING') . "</p>";
}
?>
