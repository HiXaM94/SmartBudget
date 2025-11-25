<?php
session_start();
echo "<h1>Language Debug</h1>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";

echo "<h3>GET Parameters:</h3>";
echo "<pre>";
var_dump($_GET);
echo "</pre>";

echo "<h3>Current Language should be:</h3>";
if (isset($_GET['lang'])) {
    echo "From GET: " . $_GET['lang'] . "<br>";
}
if (isset($_SESSION['lang'])) {
    echo "From SESSION: " . $_SESSION['lang'] . "<br>";
}

// Test language files
$lang_files = ['en', 'fr', 'ar'];
foreach ($lang_files as $lang) {
    $file = "lang/$lang.php";
    echo "File $file exists: " . (file_exists($file) ? 'YES' : 'NO') . "<br>";
}
?>