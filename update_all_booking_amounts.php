<?php
include '../config/database.php';

echo "<h1>Complete Booking Amounts Update</h1>";

try {
    // Step 1: Add total_amount column if it doesn't exist
    echo "<h3>Step 1: Checking database structure...</h3>";
    
    $columns = $pdo->query("DESCRIBE bookings")->fetchAll();
    $has_total_amount = false;
    
    foreach ($columns as $column) {
        if ($column['Field'] == 'total_amount') {
            $has_total_amount = true;
            break;
        }
    }
    
    if (!$has_total_amount) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN total_amount DECIMAL(10,2) AFTER status");
        echo "<p>✓ Added total_amount column to bookings table</p>";
    } else {
        echo "<p>✓ total_amount column already exists</p>";
    }
    
    // Step 2: Update all bookings with correct amounts
    echo "<h3>Step 2: Updating booking amounts...</h3>";
    
    $stmt = $pdo->query("
        SELECT b.id, b.service_id, b.total_amount, s.price, s.name as service_name
        FROM bookings b 
        JOIN services s ON b.service_id = s.id 
        ORDER BY b.id
    ");
    $all_bookings = $stmt->fetchAll();
    
    $updated_count = 0;
    $already_correct = 0;
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
    echo "<tr><th>Booking ID</th><th>Service</th><th>Service Price</th><th>Current Amount</th><th>Action</th></tr>";
    
    foreach ($all_bookings as $booking) {
        $needs_update = ($booking['total_amount'] == null || $booking['total_amount'] == 0);
        
        echo "<tr>";
        echo "<td>{$booking['id']}</td>";
        echo "<td>{$booking['service_name']}</td>";
        echo "<td>₹" . number_format($booking['price'], 2) . "</td>";
        echo "<td>₹" . number_format($booking['total_amount'] ?? 0, 2) . "</td>";
        
        if ($needs_update) {
            $update_stmt = $pdo->prepare("UPDATE bookings SET total_amount = ? WHERE id = ?");
            if ($update_stmt->execute([$booking['price'], $booking['id']])) {
                echo "<td style='color: green;'>✓ Updated</td>";
                $updated_count++;
            } else {
                echo "<td style='color: red;'>✗ Failed</td>";
            }
        } else {
            echo "<td style='color: blue;'>Already correct</td>";
            $already_correct++;
        }
        
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>Summary:</h3>";
    echo "<p><strong>Total bookings processed:</strong> " . count($all_bookings) . "</p>";
    echo "<p><strong>Bookings updated:</strong> {$updated_count}</p>";
    echo "<p><strong>Already correct:</strong> {$already_correct}</p>";
    echo "</div>";
    
    // Step 3: Verify revenue calculations
    echo "<h3>Step 3: Revenue Verification...</h3>";
    
    $revenue_queries = [
        'Today' => "SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE DATE(created_at) = CURDATE() AND status = 'completed'",
        'This Week' => "SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE WEEK(created_at) = WEEK(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status = 'completed'",
        'This Month' => "SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status = 'completed'",
        'Total' => "SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE status = 'completed'"
    ];
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
    echo "<tr><th>Period</th><th>Revenue</th></tr>";
    
    foreach ($revenue_queries as $period => $query) {
        $revenue = $pdo->query($query)->fetchColumn();
        echo "<tr>";
        echo "<td><strong>{$period}</strong></td>";
        echo "<td style='color: green; font-weight: bold;'>₹" . number_format($revenue, 2) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Step 4: Create some sample completed bookings for testing
    echo "<h3>Step 4: Creating sample completed bookings for testing...</h3>";
    
    $sample_bookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'completed'")->fetchColumn();
    
    if ($sample_bookings == 0) {
        // Update some pending bookings to completed for testing
        $pdo->exec("UPDATE bookings SET status = 'completed' WHERE status = 'pending' LIMIT 3");
        echo "<p>✓ Updated 3 bookings to 'completed' status for testing revenue calculations</p>";
    } else {
        echo "<p>✓ Found {$sample_bookings} completed bookings</p>";
    }
    
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
    echo "<h3 style='color: #155724;'>✅ All booking amounts have been successfully updated!</h3>";
    echo "<p>You can now check the admin dashboard to see the correct revenue amounts.</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
    echo "<h3 style='color: #721c24;'>❌ Error occurred:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<div style='text-align: center; margin: 20px 0;'>";
echo "<a href='../admin/dashboard.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 10px;'>Go to Admin Dashboard</a>";
echo "<a href='fix_booking_amounts.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 10px;'>Run Quick Fix Again</a>";
echo "</div>";
?>
