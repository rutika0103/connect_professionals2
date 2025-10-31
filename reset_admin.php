<?php
include '../config/database.php';

echo "<h2>Complete Admin Reset</h2>";

try {
    // First, delete any existing admin accounts
    $pdo->exec("DELETE FROM admins");
    echo "<p>✓ Cleared existing admin accounts</p>";
    
    // Create new admin with fresh password hash
    $username = 'admin';
    $email = 'admin@connectpros.com';
    $password = 'admin123';
    $full_name = 'System Administrator';
    
    // Generate fresh hash
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new admin
    $stmt = $pdo->prepare("INSERT INTO admins (username, email, password, full_name) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([$username, $email, $hashed_password, $full_name]);
    
    if ($result) {
        echo "<p style='color: green;'><strong>✓ New admin account created successfully!</strong></p>";
        
        // Test the password immediately
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            echo "<p style='color: green;'><strong>✓ Password verification test PASSED!</strong></p>";
            
            echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
            echo "<h3>Admin Login Credentials:</h3>";
            echo "<p><strong>Email:</strong> admin@connectpros.com</p>";
            echo "<p><strong>Password:</strong> admin123</p>";
            echo "<p><strong>Username:</strong> admin</p>";
            echo "</div>";
            
        } else {
            echo "<p style='color: red;'><strong>✗ Password verification test FAILED!</strong></p>";
        }
        
    } else {
        echo "<p style='color: red;'><strong>✗ Failed to create admin account!</strong></p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='../login.php'>← Go to Login Page</a></p>";
?>
