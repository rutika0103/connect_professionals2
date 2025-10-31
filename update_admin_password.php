<?php
include '../config/database.php';

echo "<h2>Admin Password Update</h2>";

// The password we want to set
$new_password = 'admin123';

// Generate a proper hash
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

echo "<p><strong>New password:</strong> " . $new_password . "</p>";
echo "<p><strong>New hash:</strong> " . $hashed_password . "</p>";

// Update the admin password
try {
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = 'admin@connectpros.com'");
    $result = $stmt->execute([$hashed_password]);
    
    if ($result) {
        echo "<p style='color: green;'><strong>✓ Password updated successfully!</strong></p>";
        
        // Verify the update worked
        $stmt = $pdo->prepare("SELECT password FROM admins WHERE email = 'admin@connectpros.com'");
        $stmt->execute();
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($new_password, $admin['password'])) {
            echo "<p style='color: green;'><strong>✓ Password verification test PASSED!</strong></p>";
            echo "<p>You can now login with:</p>";
            echo "<ul>";
            echo "<li><strong>Email:</strong> admin@connectpros.com</li>";
            echo "<li><strong>Password:</strong> admin123</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'><strong>✗ Password verification test FAILED!</strong></p>";
        }
    } else {
        echo "<p style='color: red;'><strong>✗ Failed to update password!</strong></p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='../login.php'>← Go to Login Page</a></p>";
?>
