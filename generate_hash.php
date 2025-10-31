<?php
echo "<h2>Password Hash Generator</h2>";

if ($_POST) {
    $password = $_POST['password'];
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>Generated Hash:</h3>";
    echo "<p><strong>Password:</strong> " . htmlspecialchars($password) . "</p>";
    echo "<p><strong>Hash:</strong> " . $hash . "</p>";
    
    // Test the hash immediately
    $verify = password_verify($password, $hash);
    echo "<p><strong>Verification Test:</strong> " . ($verify ? "✓ PASSED" : "✗ FAILED") . "</p>";
    echo "</div>";
    
    echo "<h3>SQL Command to Update Admin:</h3>";
    echo "<textarea style='width: 100%; height: 100px;'>";
    echo "UPDATE admins SET password = '" . $hash . "' WHERE email = 'admin@connectpros.com';";
    echo "</textarea>";
}
?>

<form method="POST">
    <h3>Generate New Password Hash:</h3>
    <p>
        <label>Password:</label><br>
        <input type="text" name="password" value="admin123" style="width: 300px; padding: 8px;">
    </p>
    <p>
        <button type="submit" style="background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 5px;">Generate Hash</button>
    </p>
</form>

<hr>
<p><a href="../login.php">← Go to Login Page</a></p>
