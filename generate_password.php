<?php
$password = '123456';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br>";

// Test verification
echo "Verify test: " . (password_verify($password, $hash) ? 'SUCCESS' : 'FAILED') . "<br>";

// SQL to update database:
echo "<br>SQL to update database:<br>";
echo "UPDATE users SET password = '" . $hash . "' WHERE email = 'demo@example.com';";
?>