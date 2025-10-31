<?php
session_start();
include 'config/database.php';

// Sample services data - in a real application, this would come from your database
$services = [
    [
        'id' => 1,
        'name' => 'Deep Cleaning',
        'description' => 'Complete home deep cleaning service including kitchen, bathrooms, and all rooms. Professional equipment and eco-friendly products used.',
        'price' => 2500.00,
        'image' => 'deep-cleaning.jpg',
        'category' => 'Cleaning',
        'rating' => 4.8,
        'duration' => '4-6 hours',
        'bookings' => 1250
    ],
    [
        'id' => 2,
        'name' => 'Carpentry Services',
        'description' => 'Expert carpentry work including furniture repair, custom woodwork, door/window installation, and home improvements.',
        'price' => 1800.00,
        'image' => 'carpentry.jpg',
        'category' => 'Home Repair',
        'rating' => 4.7,
        'duration' => '2-4 hours',
        'bookings' => 890
    ],
    [
        'id' => 3,
        'name' => 'Glow Facial',
        'description' => 'Rejuvenating facial treatment for glowing skin. Includes cleansing, exfoliation, mask, and moisturizing with premium products.',
        'price' => 1200.00,
        'image' => 'glow-facial.jpg',
        'category' => 'Beauty',
        'rating' => 4.9,
        'duration' => '60-90 mins',
        'bookings' => 2100
    ],
    [
        'id' => 4,
        'name' => 'Hair Spa Treatment',
        'description' => 'Complete hair spa with deep conditioning, scalp massage, hair mask, and styling. Suitable for all hair types.',
        'price' => 1500.00,
        'image' => 'hair-spa.jpg',
        'category' => 'Beauty',
        'rating' => 4.6,
        'duration' => '90-120 mins',
        'bookings' => 1680
    ],
    [
        'id' => 5,
        'name' => 'Home Repair Services',
        'description' => 'General home repair services including plumbing fixes, electrical work, wall painting, and appliance maintenance.',
        'price' => 800.00,
        'image' => 'home-repair.jpg',
        'category' => 'Home Repair',
        'rating' => 4.5,
        'duration' => '1-3 hours',
        'bookings' => 950
    ],
    [
        'id' => 6,
        'name' => 'Plumbing Services',
        'description' => 'Professional plumbing services including pipe repairs, fixture installation, drain cleaning, and emergency repairs.',
        'price' => 1000.00,
        'image' => 'plumbing.jpg',
        'category' => 'Home Repair',
        'rating' => 4.4,
        'duration' => '1-2 hours',
        'bookings' => 720
    ]
];

// Get filter category if set
$filter_category = isset($_GET['category']) ? $_GET['category'] : 'All';
$categories = ['All', 'Cleaning', 'Beauty', 'Home Repair'];

// Filter services based on category
if ($filter_category !== 'All') {
    $services = array_filter($services, function($service) use ($filter_category) {
        return $service['category'] === $filter_category;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Connect Professionals</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:linear-gradient(135deg, #ffffe0 0%, #ffeb3b 100%);
            min-height: 100vh;
        }

        .header {
            background:linear-gradient(135deg, #dbeafe 0%, #1e40af 100%);
            color: white;
            padding: 2rem 0;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .header p {
            font-size: 1.1rem;
            color: #e1cbcbff;
            margin-bottom: 1.5rem;
        }

        .nav-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: purple;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            background: #476954ff;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: #d73bf6ff;
            transform: translateY(-2px);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .category-filter {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .category-btn {
            padding: 0.75rem 1.5rem;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 0.5rem;
            text-decoration: none;
            color: #475569;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .category-btn.active,
        .category-btn:hover {
            background: #1e293b;
            color: white;
            border-color: #1e293b;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.1);
        }

        .service-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-image img {
            transform: scale(1.05);
        }

        .category-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: #1e293b;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .no-image-placeholder {
            width: 100%;
            height: 200px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #64748b;
            border: 2px dashed #cbd5e1;
        }

        .no-image-placeholder i {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .service-content {
            padding: 1.5rem;
        }

        .service-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .service-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            color: #fbbf24;
            font-weight: 600;
        }

        .service-description {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .service-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            color: #64748b;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .service-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #059669;
        }

        .book-btn {
            background: #059669;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .book-btn:hover {
            background: #047857;
            transform: translateY(-1px);
        }

        .footer {
            background: #1e293b;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        .footer h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .footer p {
            color: #cbd5e1;
            margin-bottom: 1rem;
        }

        .footer-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .service-footer {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .book-btn {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Our Services</h1>
        <p>Professional services at your doorstep</p>
        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="user/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <!-- Category Filter -->
        <div class="category-filter">
            <?php foreach ($categories as $category): ?>
                <a href="?category=<?php echo urlencode($category); ?>" 
                   class="category-btn <?php echo ($filter_category === $category) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Services Grid -->
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="service-image">
                        <?php
                        $image_path = "images/" . htmlspecialchars($service['image']);
                        $image_exists = !empty($service['image']) && file_exists($image_path);
                        ?>
                        
                        <?php if ($image_exists): ?>
                            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($service['name']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="no-image-placeholder">
                                <i class="fas fa-image"></i>
                                <span>No Image Available</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="category-badge"><?php echo htmlspecialchars($service['category']); ?></div>
                    </div>

                    <div class="service-content">
                        <div class="service-header">
                            <h3 class="service-title"><?php echo htmlspecialchars($service['name']); ?></h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <span><?php echo $service['rating']; ?></span>
                            </div>
                        </div>

                        <p class="service-description"><?php echo htmlspecialchars($service['description']); ?></p>

                        <div class="service-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span><?php echo htmlspecialchars($service['duration']); ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><?php echo number_format($service['bookings']); ?> bookings</span>
                            </div>
                        </div>

                        <div class="service-footer">
                            <div class="price">₹<?php echo number_format($service['price'], 2); ?></div>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="book_service.php?id=<?php echo $service['id']; ?>" class="book-btn">
                                    <i class="fas fa-calendar-check"></i> Book Now
                                </a>
                            <?php else: ?>
                                <button class="book-btn" onclick="alert('Please login to book services'); location.href='login.php'">
                                    <i class="fas fa-calendar-check"></i> Book Now
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($services)): ?>
            <div style="text-align: center; padding: 3rem 0; color: #64748b;">
                <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.1rem;">No services found in this category.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <h3>Connect Professionals</h3>
        <p>Quality services, trusted professionals</p>
        <div class="footer-meta">
            <i class="fas fa-map-marker-alt"></i>
            <span>Serving across major cities in India</span>
        </div>
    </footer>

    <script>
        // Add smooth scrolling and enhanced interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll for category links
            const categoryLinks = document.querySelectorAll('.category-btn');
            categoryLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Add loading effect
                    this.style.opacity = '0.7';
                    setTimeout(() => {
                        this.style.opacity = '1';
                    }, 200);
                });
            });

            // Add hover effects for service cards
            const serviceCards = document.querySelectorAll('.service-card');
            serviceCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>