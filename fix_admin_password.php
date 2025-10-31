<?php
include '../config/database.php';

// Delete existing admin if any
$pdo->exec("DELETE FROM admins WHERE email = 'admin@connectpros.com'");

// Create new admin with properly hashed password
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admins (username, email, password, full_name) VALUES (?, ?, ?, ?)");
$result = $stmt->execute(['admin', 'admin@connectpros.com', $hashed_password, 'System Administrator']);

if ($result) {
    echo "Admin account created successfully!<br>";
    echo "Email: admin@connectpros.com<br>";
    echo "Password: admin123<br>";
    echo "Hashed Password: " . $hashed_password;
} else {
    echo "Failed to create admin account";
}
?>
