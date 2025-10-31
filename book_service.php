<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include 'config/database.php';

$service_id = $_GET['id'] ?? 0;
$message = '';

// Get service details
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

if (!$service) {
    header('Location: services.php');
    exit;
}

if ($_POST) {
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    
    // Get the service price for total_amount
    $total_amount = $service['price'];
    
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, service_id, booking_date, booking_time, total_amount) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$_SESSION['user_id'], $service_id, $booking_date, $booking_time, $total_amount])) {
        $message = 'Booking successful! We will contact you soon.';
    } else {
        $message = 'Booking failed. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service - Connect Professionals</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .service-info {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        button:hover {
            background: #219150;
        }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="service-info">
            <h2><?php echo htmlspecialchars($service['name']); ?></h2>
            <p><?php echo htmlspecialchars($service['description']); ?></p>
            <h3>₹<?php echo number_format($service['price'], 2); ?></h3>
        </div>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Preferred Date:</label>
                <input type="date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="form-group">
                <label>Preferred Time:</label>
                <input type="time" name="booking_time" required>
            </div>
            
            <button type="submit">Book Service</button>
        </form>
        
        <div class="back-link">
            <a href="services.php">← Back to Services</a>
        </div>
    </div>
</body>
</html>
