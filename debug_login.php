<?php
session_start();
require_once 'config/database.php';
require_once 'app/models/User.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Password Debug Information</h1>";

// Check what's in the database
$query = "SELECT id, email, password, first_name, last_name FROM users WHERE email = 'demo@example.com'";
$stmt = $db->prepare($query);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "<h3>User found in database:</h3>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "First Name: " . $user['first_name'] . "<br>";
    echo "Last Name: " . $user['last_name'] . "<br>";
    echo "Password Hash: " . $user['password'] . "<br>";
    echo "Hash Length: " . strlen($user['password']) . " characters<br>";
    
    // Test password verification
    $test_password = '123456';
    echo "<h3>Password Verification Test:</h3>";
    echo "Testing password: '123456'<br>";
    echo "password_verify result: " . (password_verify($test_password, $user['password']) ? 'SUCCESS' : 'FAILED') . "<br>";
    
    // Generate a new hash for testing
    echo "<h3>Generate New Hash:</h3>";
    $new_hash = password_hash('123456', PASSWORD_BCRYPT);
    echo "New hash for '123456': " . $new_hash . "<br>";
    echo "Verify new hash: " . (password_verify('123456', $new_hash) ? 'SUCCESS' : 'FAILED') . "<br>";
    
    // SQL to fix the password
    echo "<h3>SQL to Fix Password:</h3>";
    echo "UPDATE users SET password = '" . $new_hash . "' WHERE email = 'demo@example.com';";
} else {
    echo "<p>No user found with email: demo@example.com</p>";
}
?>