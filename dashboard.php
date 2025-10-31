<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../config/database.php';

// Get user information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get user's bookings with service details
$stmt = $pdo->prepare("
    SELECT b.*, s.name as service_name, s.price, s.image, s.category, s.duration 
    FROM bookings b 
    JOIN services s ON b.service_id = s.id 
    WHERE b.user_id = ? 
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

// Get booking statistics
$total_bookings = count($bookings);
$completed_bookings = count(array_filter($bookings, function($b) { return $b['status'] == 'completed'; }));
$pending_bookings = count(array_filter($bookings, function($b) { return $b['status'] == 'pending'; }));
$total_spent = array_sum(array_map(function($b) { return $b['total_amount'] ?? $b['price']; }, array_filter($bookings, function($b) { return $b['status'] == 'completed'; })));

// Get favorite services (most booked)
$stmt = $pdo->prepare("
    SELECT s.*, COUNT(b.id) as booking_count 
    FROM services s 
    JOIN bookings b ON s.id = b.service_id 
    WHERE b.user_id = ? 
    GROUP BY s.id 
    ORDER BY booking_count DESC 
    LIMIT 3
");
$stmt->execute([$_SESSION['user_id']]);
$favorite_services = $stmt->fetchAll();

// Get upcoming bookings
$upcoming_bookings = array_filter($bookings, function($b) {
    return $b['booking_date'] >= date('Y-m-d') && in_array($b['status'], ['pending', 'confirmed']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Connect Professionals</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(45deg, #3498db, #2ecc71);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .user-details h1 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 28px;
        }
        
        .user-details p {
            color: #7f8c8d;
            font-size: 16px;
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-success {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
        }
        
        .btn-warning {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #3498db, #2ecc71);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }
        
        .stat-icon.bookings {
            background: linear-gradient(45deg, #3498db, #2980b9);
        }
        
        .stat-icon.completed {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
        }
        
        .stat-icon.pending {
            background: linear-gradient(45deg, #f39c12, #e67e22);
        }
        
        .stat-icon.spent {
            background: linear-gradient(45deg, #9b59b6, #8e44ad);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(45deg, #2c3e50, #34495e);
            color: white;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header h3 {
            font-size: 20px;
            font-weight: 600;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .booking-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .booking-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .booking-item.pending {
            border-left-color: #f39c12;
        }
        
        .booking-item.confirmed {
            border-left-color: #27ae60;
        }
        
        .booking-item.completed {
            border-left-color: #3498db;
        }
        
        .booking-item.cancelled {
            border-left-color: #e74c3c;
        }
        
        .booking-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            background: #ddd;
        }
        
        .booking-details {
            flex: 1;
        }
        
        .booking-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .booking-meta {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .booking-status {
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .booking-status.pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .booking-status.confirmed {
            background: #d4edda;
            color: #155724;
        }
        
        .booking-status.completed {
            background: #cce5ff;
            color: #004085;
        }
        
        .booking-status.cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .booking-price {
            font-weight: bold;
            color: #27ae60;
            font-size: 16px;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .action-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        
        .action-card i {
            font-size: 32px;
            margin-bottom: 15px;
            display: block;
        }
        
        .action-card h4 {
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .action-card p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .favorite-service {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 10px;
            background: #f8f9fa;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        
        .favorite-service:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .favorite-service img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .favorite-details {
            flex: 1;
        }
        
        .favorite-name {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .favorite-count {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .user-info {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h1>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                </div>
            </div>
            <div class="header-actions">
                <a href="../services.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> Browse Services
                </a>
                <a href="profile.php" class="btn btn-warning">
                    <i class="fas fa-user-edit"></i> Edit Profile
                </a>
                <a href="../logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bookings">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number"><?php echo $total_bookings; ?></div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon completed">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?php echo $completed_bookings; ?></div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number"><?php echo $pending_bookings; ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon spent">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-number">₹<?php echo number_format($total_spent, 0); ?></div>
                <div class="stat-label">Total Spent</div>
            </div>
        </div>
        
        <div class="main-grid">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-history"></i> Recent Bookings</h3>
                    <a href="bookings.php" class="btn btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (count($bookings) > 0): ?>
                        <?php foreach (array_slice($bookings, 0, 5) as $booking): ?>
                            <div class="booking-item <?php echo $booking['status']; ?>">
                                <img src="../images/<?php echo htmlspecialchars($booking['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($booking['service_name']); ?>" 
                                     class="booking-image">
                                <div class="booking-details">
                                    <div class="booking-title"><?php echo htmlspecialchars($booking['service_name']); ?></div>
                                    <div class="booking-meta">
                                        <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?>
                                        <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($booking['booking_time'])); ?>
                                    </div>
                                    <span class="booking-status <?php echo $booking['status']; ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </div>
                                <div class="booking-price">
                                    ₹<?php echo number_format($booking['total_amount'] ?? $booking['price'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <h3>No bookings yet</h3>
                            <p>Start by browsing our services and make your first booking!</p>
                            <a href="../services.php" class="btn btn-primary">Browse Services</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div>
                <div class="card" style="margin-bottom: 20px;">
                    <div class="card-header">
                        <h3><i class="fas fa-heart"></i> Favorite Services</h3>
                    </div>
                    <div class="card-body">
                        <?php if (count($favorite_services) > 0): ?>
                            <?php foreach ($favorite_services as $service): ?>
                                <div class="favorite-service">
                                    <img src="../images/<?php echo htmlspecialchars($service['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($service['name']); ?>">
                                    <div class="favorite-details">
                                        <div class="favorite-name"><?php echo htmlspecialchars($service['name']); ?></div>
                                        <div class="favorite-count">Booked <?php echo $service['booking_count']; ?> times</div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-heart"></i>
                                <p>No favorite services yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <div class="quick-actions">
                            <a href="../services.php" class="action-card">
                                <i class="fas fa-plus-circle"></i>
                                <h4>Book Service</h4>
                                <p>Find and book a new service</p>
                            </a>
                            <a href="bookings.php" class="action-card">
                                <i class="fas fa-list"></i>
                                <h4>My Bookings</h4>
                                <p>View all your bookings</p>
                            </a>
                            <a href="profile.php" class="action-card">
                                <i class="fas fa-user-cog"></i>
                                <h4>Profile</h4>
                                <p>Update your information</p>
                            </a>
                            <a href="support.php" class="action-card">
                                <i class="fas fa-headset"></i>
                                <h4>Support</h4>
                                <p>Get help and support</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (count($upcoming_bookings) > 0): ?>
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-alt"></i> Upcoming Bookings</h3>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                        <?php foreach ($upcoming_bookings as $booking): ?>
                            <div class="booking-item <?php echo $booking['status']; ?>">
                                <img src="../images/<?php echo htmlspecialchars($booking['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($booking['service_name']); ?>" 
                                     class="booking-image">
                                <div class="booking-details">
                                    <div class="booking-title"><?php echo htmlspecialchars($booking['service_name']); ?></div>
                                    <div class="booking-meta">
                                        <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?>
                                        <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($booking['booking_time'])); ?>
                                    </div>
                                    <span class="booking-status <?php echo $booking['status']; ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </div>
                                <div class="booking-price">
                                    ₹<?php echo number_format($booking['total_amount'] ?? $booking['price'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
