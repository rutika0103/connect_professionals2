<?php
include '../config/database.php';

echo "<h2>Password Testing Tool</h2>";

// Test different password combinations
$test_passwords = ['admin123', 'password', 'admin', '123456'];
$test_email = 'admin@connectpros.com';

// Get the current admin record
$stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
$stmt->execute([$test_email]);
$admin = $stmt->fetch();

if ($admin) {
    echo "<h3>Current Admin Record:</h3>";
    echo "<p><strong>ID:</strong> " . $admin['id'] . "</p>";
    echo "<p><strong>Username:</strong> " . $admin['username'] . "</p>";
    echo "<p><strong>Email:</strong> " . $admin['email'] . "</p>";
    echo "<p><strong>Password Hash:</strong> " . $admin['password'] . "</p>";
    echo "<p><strong>Created:</strong> " . $admin['created_at'] . "</p>";
    
    echo "<h3>Password Testing:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Test Password</th><th>Result</th></tr>";
    
    foreach ($test_passwords as $test_password) {
        $is_valid = password_verify($test_password, $admin['password']);
        $result_color = $is_valid ? 'green' : 'red';
        $result_text = $is_valid ? '✓ VALID' : '✗ INVALID';
        
        echo "<tr>";
        echo "<td>" . $test_password . "</td>";
        echo "<td style='color: " . $result_color . ";'><strong>" . $result_text . "</strong></td>";
        echo "</tr>";
    }
    echo "</table>";
    
} else {
    echo "<p style='color: red;'><strong>No admin found with email: " . $test_email . "</strong></p>";
    echo "<p>Run the reset_admin.php script first.</p>";
}

echo "<hr>";
echo "<h3>Quick Actions:</h3>";
echo "<p><a href='reset_admin.php'>Reset Admin Account</a></p>";
echo "<p><a href='../login.php'>Go to Login Page</a></p>";
?>
