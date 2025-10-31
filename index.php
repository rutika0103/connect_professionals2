<?php
session_start();

// Simulate database connection and fetching services
// In a real application, 'config/database.php' would handle the PDO connection.
// For this example, we'll hardcode the services.
// include 'config/database.php'; // Uncomment this line in your actual project

// Simulate fetching services from a database
$services = [
    [
        'name' => 'Carpentry!',
        'description' => 'The True Beauty of Wood Lies in Its Imperfections, Perfected by a Craftsman\'s Vision!!',
        'image' => './images/carpentry2.jpg',
        'link' => 'services/carpentry.php'
    ],
    [
        'name' => 'Glow Facial!', // Changed to Beauty Bar
        'description' => 'Great skin doesn\'t happen by chance, it happens by appointment!!',
        'image' => './images/beautybar.jpg',
        'link' => 'services/facial.php'
    ],
    [
        'name' => 'Plumbing!',
        'description' => 'Solving your leaks and clogs with precision and care. Reliable plumbing solutions for every home.',
        'image' => './images/plumbing.jpg',
        'link' => 'services/plumbing.php'
    ]
];

// Simulate user session data for demonstration
// In a real application, $_SESSION['user_id'] and $_SESSION['user_name'] would be set upon successful login.
// $_SESSION['user_id'] = 1;
// $_SESSION['user_name'] = 'Demo User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connect Professionals</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0; padding: 0;
      background-color: #f9f4f8;
      color: #333;
    }
    header {
      background-color: #4c2c50;
      color: white;
      padding: 20px;
      text-align: center;
    }
    header h1 {
      margin: 0;
      font-size: 36px;
    }
    .tagline {
      font-size: 17px;
      font-weight: normal;
      margin-top: 5px;
      margin-bottom: 15px;
      color: #ecf1ee;
    }
    nav ul {
      list-style: none;
      padding: 0;
      text-align: center;
    }
    nav ul li {
      display: inline;
      margin: 0 15px;
    }
    nav ul li a {
      color: rgb(255, 255, 255);
      text-decoration: none;
      font-size: 18px;
    }
    nav ul li a:hover {
      text-decoration: underline;
    }
    #services {
      text-align: center;
      padding: 50px;
      background-color: #ffffff;
    }
    .service-list {
      display: flex;
      flex-wrap: wrap; /* Allows items to wrap to the next line */
      justify-content: center;
      gap: 30px; /* Space between service cards */
      max-width: 1200px; /* Limit width for better layout */
      margin: 0 auto; /* Center the service list */
    }
    .service {
      background-color: #800080; /* Purple */
      color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      width: calc(50% - 30px); /* Two items per row with gap */
      max-width: 400px; /* Max width for individual cards */
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: space-between; /* Push button to bottom */
    }
    /* Specific styling for the third item to center it if it's alone */
    .service:nth-child(3n+3) { /* Targets the 3rd, 6th, 9th etc. item */
        margin-left: auto;
        margin-right: auto;
    }
    /* If there are exactly 3 items, and the 3rd one is alone, center it */
    .service-list:has(.service:nth-child(3):last-child) .service:nth-child(3) {
        width: calc(50% - 30px); /* Maintain width */
        margin-left: auto;
        margin-right: auto;
    }

    .service img {
      width: 100%;
      height: 200px; /* Increased image height */
      border-radius: 5px;
      object-fit: cover;
      margin-bottom: 15px;
    }
    .service h3 {
      font-size: 24px;
      margin-top: 0;
      margin-bottom: 10px;
    }
    .service p {
      font-size: 16px;
      line-height: 1.5;
      flex-grow: 1; /* Allows description to take available space */
      margin-bottom: 15px;
    }
    .service .button {
      background-color: #4927aeff;
      color: white;
      padding: 12px 20px; /* Increased padding for button */
      border: none;
      cursor: pointer;
      border-radius: 5px;
      text-decoration: none; /* For anchor tag styled as button */
      display: inline-block; /* For anchor tag styled as button */
      font-size: 16px;
      transition: background-color 0.3s ease;
    }
    .service .button:hover {
      background-color: #912191ff;
    }
    .user-info {
      background-color: #34dbc8ff;
      color:red;
      padding: 10px;
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }
    footer {
      text-align: center;
      padding: 20px;
      background-color: #2c3e50;
      color: white;
      margin-top: 20px;
    }
    .footer-links a {
      color: white;
      margin: 0 10px;
      text-decoration: none;
    }
    .footer-links a:hover {
      text-decoration: underline;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .service {
        width: calc(100% - 30px); /* One item per row on smaller screens */
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Connect Professionals</h1>
    <h2 class="tagline">Making Your Home Care Hassle-Free</h2>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="user/dashboard.php">Dashboard</a></li>
          <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <?php if (isset($_SESSION['user_id'])): ?>
    <div class="user-info">
      Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
    </div>
  <?php endif; ?>

  <!-- Services Section -->
  <section class="services-section reveal" id="services">
    <h2 class="section-title">Popular Services!</h2>
    <div class="service-list">
      <?php foreach ($services as $service): ?>
        <div class="service">
          <div class="service-image">
            <img src="<?php echo htmlspecialchars($service['image']); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>" />
          </div>
          <div class="service-content">
            <h3><?php echo htmlspecialchars($service['name']); ?></h3>
            <p><?php echo htmlspecialchars($service['description']); ?></p>
            
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <footer>
    <div class="footer-links">
      <a href="privacy.php">Privacy Policy</a>
      <a href="terms.php">Terms of Service</a>
    </div>
    <p>&copy; <?php echo date("Y"); ?> Connect Professionals. All rights reserved.</p>
  </footer>
</body>
</html>
