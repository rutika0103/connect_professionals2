<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../config/database.php';

$message = '';

// Handle support ticket submission
if ($_POST && isset($_POST['submit_ticket'])) {
    $subject = trim($_POST['subject']);
    $category = $_POST['category'];
    $priority = $_POST['priority'];
    $description = trim($_POST['description']);
    
    // Create support tickets table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS support_tickets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        subject VARCHAR(255) NOT NULL,
        category VARCHAR(100) NOT NULL,
        priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
        description TEXT NOT NULL,
        status ENUM('open', 'in_progress', 'resolved', 'closed') DEFAULT 'open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");
    
    $stmt = $pdo->prepare("INSERT INTO support_tickets (user_id, subject, category, priority, description) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$_SESSION['user_id'], $subject, $category, $priority, $description])) {
        $message = "Support ticket submitted successfully! We'll get back to you soon.";
    } else {
        $message = "Failed to submit ticket. Please try again.";
    }
}

// Get user's support tickets
$stmt = $pdo->prepare("SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$tickets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support & Help - Connect Professionals</title>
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
            max-width: 1200px;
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
            text-align: center;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .breadcrumb {
            color: #7f8c8d;
            font-size: 16px;
        }
        
        .breadcrumb a {
            color: #3498db;
            text-decoration: none;
        }
        
        .support-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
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
            align-items: center;
            gap: 15px;
        }
        
        .card-header h3 {
            font-size: 20px;
            font-weight: 600;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .faq-section {
            margin-bottom: 30px;
        }
        
        .faq-item {
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .faq-question {
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: #2c3e50;
            background: #f8f9fa;
            transition: background 0.3s ease;
        }
        
        .faq-question:hover {
            background: #e9ecef;
        }
        
        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
        }
        
        .faq-answer.active {
            padding: 20px;
            max-height: 200px;
        }
        
        .contact-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .contact-card {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .contact-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        
        .contact-card i {
            font-size: 32px;
            margin-bottom: 15px;
            display: block;
        }
        
        .contact-card h4 {
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .contact-card p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-group textarea {
            height: 120px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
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
        
        .btn-secondary {
            background: linear-gradient(45deg, #95a5a6, #7f8c8d);
            color: white;
            box-shadow: 0 4px 15px rgba(149, 165, 166, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        
        .message {
            background: linear-gradient(45deg, #d4edda, #a8e6cf);
            color: #155724;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #27ae60;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .ticket-item {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        
        .ticket-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .ticket-item.open {
            border-left-color: #f39c12;
        }
        
        .ticket-item.in_progress {
            border-left-color: #3498db;
        }
        
        .ticket-item.resolved {
            border-left-color: #27ae60;
        }
        
        .ticket-item.closed {
            border-left-color: #95a5a6;
        }
        
        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        
        .ticket-title {
            font-weight: 600;
            color: #2c3e50;
            font-size: 16px;
        }
        
        .ticket-status {
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .ticket-status.open {
            background: #fff3cd;
            color: #856404;
        }
        
        .ticket-status.in_progress {
            background: #cce5ff;
            color: #004085;
        }
        
        .ticket-status.resolved {
            background: #d4edda;
            color: #155724;
        }
        
        .ticket-status.closed {
            background: #e2e3e5;
            color: #6c757d;
        }
        
        .ticket-meta {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .ticket-description {
            color: #555;
            line-height: 1.6;
        }
        
        @media (max-width: 768px) {
            .support-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .contact-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-headset"></i> Support & Help</h1>
            <div class="breadcrumb">
                <a href="dashboard.php">Dashboard</a> / Support
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="message">
                <i class="fas fa-check-circle"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="contact-options">
            <a href="tel:+919876543210" class="contact-card">
                <i class="fas fa-phone"></i>
                <h4>Call Us</h4>
                <p>+91 98765 43210</p>
            </a>
            <a href="mailto:support@connectpros.com" class="contact-card">
                <i class="fas fa-envelope"></i>
                <h4>Email Us</h4>
                <p>support@connectpros.com</p>
            </a>
            <a href="#" class="contact-card">
                <i class="fas fa-comments"></i>
                <h4>Live Chat</h4>
                <p>Available 24/7</p>
            </a>
            <a href="#" class="contact-card">
                <i class="fas fa-question-circle"></i>
                <h4>FAQ</h4>
                <p>Find quick answers</p>
            </a>
        </div>
        
        <div class="support-grid">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-ticket-alt"></i>
                    <h3>Submit Support Ticket</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required placeholder="Brief description of your issue">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="booking">Booking Issues</option>
                                    <option value="payment">Payment Problems</option>
                                    <option value="service">Service Quality</option>
                                    <option value="account">Account Issues</option>
                                    <option value="technical">Technical Problems</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="priority">Priority</label>
                                <select id="priority" name="priority" required>
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" required placeholder="Please provide detailed information about your issue..."></textarea>
                        </div>
                        
                        <button type="submit" name="submit_ticket" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Ticket
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-question-circle"></i>
                    <h3>Frequently Asked Questions</h3>
                </div>
                <div class="card-body">
                    <div class="faq-section">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                How do I book a service?
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>You can book a service by browsing our services page, selecting the service you need, choosing your preferred date and time, and confirming your booking.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                Can I cancel my booking?
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, you can cancel your booking from your dashboard if it's still pending or confirmed. Cancelled bookings may be subject to cancellation fees depending on the timing.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                How do I make payments?
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>We accept various payment methods including credit/debit cards, UPI, net banking, and cash on delivery for selected services.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                What if I'm not satisfied with the service?
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>We have a satisfaction guarantee. If you're not happy with the service, please contact our support team within 24 hours and we'll make it right.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (count($tickets) > 0): ?>
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history"></i>
                    <h3>Your Support Tickets</h3>
                </div>
                <div class="card-body">
                    <?php foreach ($tickets as $ticket): ?>
                        <div class="ticket-item <?php echo $ticket['status']; ?>">
                            <div class="ticket-header">
                                <div class="ticket-title"><?php echo htmlspecialchars($ticket['subject']); ?></div>
                                <span class="ticket-status <?php echo $ticket['status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?>
                                </span>
                            </div>
                            <div class="ticket-meta">
                                <i class="fas fa-tag"></i> <?php echo ucfirst($ticket['category']); ?> • 
                                <i class="fas fa-exclamation-circle"></i> <?php echo ucfirst($ticket['priority']); ?> Priority • 
                                <i class="fas fa-calendar"></i> <?php echo date('M d, Y h:i A', strtotime($ticket['created_at'])); ?>
                            </div>
                            <div class="ticket-description">
                                <?php echo nl2br(htmlspecialchars($ticket['description'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
    
    <script>
        function toggleFaq(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('i');
            
            // Close all other FAQ items
            document.querySelectorAll('.faq-answer').forEach(item => {
                if (item !== answer) {
                    item.classList.remove('active');
                }
            });
            
            document.querySelectorAll('.faq-question i').forEach(item => {
                if (item !== icon) {
                    item.classList.remove('fa-chevron-up');
                    item.classList.add('fa-chevron-down');
                }
            });
            
            // Toggle current FAQ item
            answer.classList.toggle('active');
            
            if (answer.classList.contains('active')) {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }
    </script>
</body>
</html>
