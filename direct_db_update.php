<?php
include '../config/database.php';

echo "<h2>Direct Database Update</h2>";

// Generate a fresh hash
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<p><strong>New Password:</strong> " . $password . "</p>";
echo "<p><strong>New Hash:</strong> " . $hash . "</p>";

// Test the hash before updating
$test = password_verify($password, $hash);
echo "<p><strong>Hash Test:</strong> " . ($test ? "✓ VALID" : "✗ INVALID") . "</p>";

if ($test) {
    try {
        // Update the admin password directly
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = 'admin@connectpros.com'");
        $result = $stmt->execute([$hash]);
        
        if ($result) {
            echo "<p style='color: green;'><strong>✓ Database updated successfully!</strong></p>";
            
            // Verify the update
            $stmt = $pdo->prepare("SELECT password FROM admins WHERE email = 'admin@connectpros.com'");
            $stmt->execute();
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password'])) {
                echo "<p style='color: green;'><strong>✓ Verification successful! You can now login.</strong></p>";
                
                echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
                echo "<h3>Login Credentials:</h3>";
                echo "<p><strong>Email:</strong> admin@connectpros.com</p>";
                echo "<p><strong>Password:</strong> admin123</p>";
                echo "</div>";
                
            } else {
                echo "<p style='color: red;'><strong>✗ Verification failed after update!</strong></p>";
            }
        } else {
            echo "<p style='color: red;'><strong>✗ Database update failed!</strong></p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'><strong>Hash generation failed!</strong></p>";
}

echo "<hr>";
echo "<p><a href='../login.php'>← Go to Login Page</a></p>";
?>
