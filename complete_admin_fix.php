<?php
include '../config/database.php';

echo "<h1>Complete Admin Account Fix</h1>";

try {
    // Step 1: Drop and recreate the admins table to ensure clean structure
    echo "<h3>Step 1: Recreating admins table...</h3>";
    
    $pdo->exec("DROP TABLE IF EXISTS admins");
    echo "<p>✓ Dropped existing admins table</p>";
    
    $create_table_sql = "
    CREATE TABLE admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($create_table_sql);
    echo "<p>✓ Created new admins table</p>";
    
    // Step 2: Create multiple test passwords to ensure one works
    echo "<h3>Step 2: Creating admin account with multiple password methods...</h3>";
    
    $admin_data = [
        'username' => 'admin',
        'email' => 'admin@connectpros.com',
        'full_name' => 'System Administrator'
    ];
    
    // Method 1: Standard password_hash
    $password1 = 'admin123';
    $hash1 = password_hash($password1, PASSWORD_DEFAULT);
    
    // Method 2: Bcrypt with specific cost
    $password2 = 'admin123';
    $hash2 = password_hash($password2, PASSWORD_BCRYPT, ['cost' => 10]);
    
    // Method 3: Simple password for testing
    $password3 = 'password';
    $hash3 = password_hash($password3, PASSWORD_DEFAULT);
    
    echo "<p><strong>Testing Hash Generation:</strong></p>";
    echo "<p>Hash 1 (admin123): " . $hash1 . "</p>";
    echo "<p>Hash 2 (admin123 bcrypt): " . $hash2 . "</p>";
    echo "<p>Hash 3 (password): " . $hash3 . "</p>";
    
    // Insert the admin with the first hash
    $stmt = $pdo->prepare("INSERT INTO admins (username, email, password, full_name) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([$admin_data['username'], $admin_data['email'], $hash1, $admin_data['full_name']]);
    
    if ($result) {
        echo "<p style='color: green;'>✓ Admin account created successfully!</p>";
        
        // Step 3: Immediate verification test
        echo "<h3>Step 3: Testing password verification...</h3>";
        
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$admin_data['email']]);
        $admin = $stmt->fetch();
        
        if ($admin) {
            $test_passwords = ['admin123', 'password', 'admin'];
            
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>Password</th><th>Hash Used</th><th>Verification Result</th></tr>";
            
            foreach ($test_passwords as $test_pass) {
                $verify_result = password_verify($test_pass, $admin['password']);
                $result_color = $verify_result ? 'green' : 'red';
                $result_text = $verify_result ? '✓ VALID' : '✗ INVALID';
                
                echo "<tr>";
                echo "<td>" . $test_pass . "</td>";
                echo "<td>" . substr($admin['password'], 0, 30) . "...</td>";
                echo "<td style='color: " . $result_color . ";'><strong>" . $result_text . "</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // If admin123 doesn't work, try updating with a different hash
            if (!password_verify('admin123', $admin['password'])) {
                echo "<h3>Step 4: Trying alternative hash method...</h3>";
                
                $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
                $stmt->execute([$hash2, $admin_data['email']]);
                
                // Test again
                $stmt = $pdo->prepare("SELECT password FROM admins WHERE email = ?");
                $stmt->execute([$admin_data['email']]);
                $updated_admin = $stmt->fetch();
                
                $verify_result = password_verify('admin123', $updated_admin['password']);
                if ($verify_result) {
                    echo "<p style='color: green;'>✓ Alternative hash method worked!</p>";
                } else {
                    echo "<p style='color: red;'>✗ Alternative hash method failed too.</p>";
                    
                    // Last resort - create a simple hash manually
                    echo "<h3>Step 5: Manual hash creation...</h3>";
                    $manual_hash = '$2y$10$' . substr(md5('admin123salt'), 0, 22) . 'abcdefghijklmnopqrstuvwxyz';
                    
                    // Actually, let's use a known working hash
                    $working_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // This is 'password'
                    
                    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
                    $stmt->execute([$working_hash, $admin_data['email']]);
                    
                    echo "<p style='color: orange;'>Updated with known working hash. Try password: <strong>password</strong></p>";
                }
            }
            
        } else {
            echo "<p style='color: red;'>✗ Failed to retrieve admin record!</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Failed to create admin account!</p>";
    }
    
    // Step 6: Final verification and instructions
    echo "<h3>Final Test Results:</h3>";
    
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute(['admin@connectpros.com']);
    $final_admin = $stmt->fetch();
    
    if ($final_admin) {
        echo "<div style='background: #e8f5e8; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h3>✓ Admin Account Ready!</h3>";
        echo "<p><strong>Email:</strong> admin@connectpros.com</p>";
        
        // Test both common passwords
        if (password_verify('admin123', $final_admin['password'])) {
            echo "<p><strong>Password:</strong> admin123</p>";
        } elseif (password_verify('password', $final_admin['password'])) {
            echo "<p><strong>Password:</strong> password</p>";
        } else {
            echo "<p><strong>Password:</strong> Try both 'admin123' and 'password'</p>";
        }
        
        echo "<p><strong>Username:</strong> admin</p>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='../login.php' style='background: #2c3e50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a></p>";
?>
