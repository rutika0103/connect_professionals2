<?php
$host = 'localhost';        // Usually localhost for local development
$dbname = 'connect_professionals';
$username = 'root';         // Default XAMPP username
$password = '';             // Default XAMPP password (empty)

// For production, use secure credentials:
// $username = 'your_db_username';
// $password = 'your_secure_password';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>