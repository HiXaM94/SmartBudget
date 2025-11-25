<?php
require_once 'config/database.php';
require_once 'app/models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$user->email = 'test@smartbudget.com';
$user->password = '123456';
$user->first_name = 'Test';
$user->last_name = 'User';

echo "<h1>Creating Test User</h1>";

if ($user->emailExists()) {
    echo "User already exists. Deleting and recreating...<br>";
    // Delete existing user
    $delete_query = "DELETE FROM users WHERE email = 'test@smartbudget.com'";
    $db->exec($delete_query);
}

if ($user->register()) {
    echo "✓ User created successfully!<br>";
    echo "Email: test@smartbudget.com<br>";
    echo "Password: 123456<br>";
    echo "Name: Test User<br>";
    
    // Test login
    $test_user = new User($db);
    $test_user->email = 'test@smartbudget.com';
    $test_user->password = '123456';
    
    if ($test_user->login()) {
        echo "✓ Login test: SUCCESS!<br>";
    } else {
        echo "✗ Login test: FAILED<br>";
    }
} else {
    echo "✗ Failed to create user<br>";
}
?>