<?php
include '../config/database.php';

echo "<h2>Fix Booking Amounts</h2>";

try {
    // Get all bookings that have null or 0 total_amount
    $stmt = $pdo->query("
        SELECT b.id, b.service_id, s.price 
        FROM bookings b 
        JOIN services s ON b.service_id = s.id 
        WHERE b.total_amount IS NULL OR b.total_amount = 0
    ");
    $bookings_to_fix = $stmt->fetchAll();
    
    echo "<p>Found " . count($bookings_to_fix) . " bookings to fix.</p>";
    
    if (count($bookings_to_fix) > 0) {
        $fixed_count = 0;
        
        foreach ($bookings_to_fix as $booking) {
            $update_stmt = $pdo->prepare("UPDATE bookings SET total_amount = ? WHERE id = ?");
            if ($update_stmt->execute([$booking['price'], $booking['id']])) {
                $fixed_count++;
                echo "<p>✓ Fixed booking ID {$booking['id']} - Amount: ₹{$booking['price']}</p>";
            } else {
                echo "<p>✗ Failed to fix booking ID {$booking['id']}</p>";
            }
        }
        
        echo "<h3 style='color: green;'>Successfully fixed {$fixed_count} bookings!</h3>";
        
        // Verify the fix
        echo "<h3>Verification:</h3>";
        $verify_stmt = $pdo->query("
            SELECT b.id, b.total_amount, s.name as service_name, s.price 
            FROM bookings b 
            JOIN services s ON b.service_id = s.id 
            ORDER BY b.id DESC 
            LIMIT 10
        ");
        $recent_bookings = $verify_stmt->fetchAll();
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Booking ID</th><th>Service</th><th>Service Price</th><th>Total Amount</th><th>Status</th></tr>";
        
        foreach ($recent_bookings as $booking) {
            $status = ($booking['total_amount'] > 0) ? "✓ Fixed" : "✗ Still 0";
            $color = ($booking['total_amount'] > 0) ? "green" : "red";
            
            echo "<tr>";
            echo "<td>{$booking['id']}</td>";
            echo "<td>{$booking['service_name']}</td>";
            echo "<td>₹" . number_format($booking['price'], 2) . "</td>";
            echo "<td>₹" . number_format($booking['total_amount'], 2) . "</td>";
            echo "<td style='color: {$color};'>{$status}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } else {
        echo "<p style='color: green;'>All bookings already have correct amounts!</p>";
    }
    
    // Show revenue statistics after fix
    echo "<h3>Updated Revenue Statistics:</h3>";
    
    $today_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE DATE(created_at) = CURDATE() AND status = 'completed'")->fetchColumn();
    $month_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status = 'completed'")->fetchColumn();
    $total_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE status = 'completed'")->fetchColumn();
    
    echo "<p><strong>Today's Revenue:</strong> ₹" . number_format($today_revenue, 2) . "</p>";
    echo "<p><strong>This Month's Revenue:</strong> ₹" . number_format($month_revenue, 2) . "</p>";
    echo "<p><strong>Total Revenue:</strong> ₹" . number_format($total_revenue, 2) . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='../admin/dashboard.php'>← Go to Admin Dashboard</a></p>";
?>
