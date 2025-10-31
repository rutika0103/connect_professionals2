<?php
include '../config/database.php';

echo "<h2>Admin Account Check</h2>";

// Check if admin table exists
try {
    $stmt = $pdo->query("DESCRIBE admins");
    echo "<h3>✓ Admins table exists</h3>";
    
    // Show table structure
    echo "<h4>Table Structure:</h4>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $stmt->fetch()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<h3>✗ Admins table does not exist</h3>";
    echo "Error: " . $e->getMessage();
}

// Check admin records
try {
    $stmt = $pdo->query("SELECT * FROM admins");
    $admins = $stmt->fetchAll();
    
    echo "<h3>Admin Records (" . count($admins) . " found):</h3>";
    
    if (count($admins) > 0) {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Password Hash</th><th>Created</th></tr>";
        foreach ($admins as $admin) {
            echo "<tr>";
            echo "<td>" . $admin['id'] . "</td>";
            echo "<td>" . $admin['username'] . "</td>";
            echo "<td>" . $admin['email'] . "</td>";
            echo "<td>" . substr($admin['password'], 0, 20) . "...</td>";
            echo "<td>" . $admin['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test password verification
        echo "<h3>Password Verification Test:</h3>";
        $test_password = 'admin123';
        foreach ($admins as $admin) {
            $is_valid = password_verify($test_password, $admin['password']);
            echo "Admin: " . $admin['email'] . " - Password 'admin123' verification: " . ($is_valid ? "✓ VALID" : "✗ INVALID") . "<br>";
        }
        
    } else {
        echo "<p>No admin records found.</p>";
    }
    
} catch (Exception $e) {
    echo "<h3>Error checking admin records:</h3>";
    echo "Error: " . $e->getMessage();
}

// Test database connection
echo "<h3>Database Connection Test:</h3>";
try {
    $stmt = $pdo->query("SELECT 1");
    echo "✓ Database connection successful";
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage();
}
?>
