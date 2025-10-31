<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us | Connect Professionals</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    header {
      background-color: #2b2d42;
      color: white;
      padding: 20px 0;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      flex-direction: column;
    }

    .home-button {
      position: absolute;
      left: 20px;
      top: 20px;
      background-color: #edf2f4;
      color: #2b2d42;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .home-button:hover {
      background-color: #d9e4f5;
    }

    .container {
      max-width: 1100px;
      margin: auto;
      padding: 20px;
    }

    h2 {
      color: #2b2d42;
    }

    .contact-info, .contact-form, .map {
      margin-bottom: 30px;
    }

    .contact-info p {
      margin: 10px 0;
    }

    .socials a {
      margin-right: 15px;
      color: #2b2d42;
      text-decoration: none;
      font-size: 20px;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    form input, form textarea {
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }

    form button {
      background-color: #2b2d42;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    form button:hover {
      background-color: #1e2030;
    }

    iframe {
      width: 100%;
      height: 350px;
      border: none;
    }

    footer {
      background-color: #2b2d42;
      color: white;
      text-align: center;
      padding: 15px;
    }
  </style>
</head>
<body>

<header>
  <a href="index.php" class="home-button">Home</a>
  <div>
    <h1>Contact Us</h1>
    <p>We'd love to hear from you. Get in touch with our team!</p>
  </div>
</header>

<div class="container">
  <div class="contact-info">
    <h2>Our Office</h2>
    <p><strong>Connect Professionals</strong></p>
    <p>123 Service Street, Sector 10, Mumbai, India - 400001</p>
    <p>Email: <a href="mailto:support@connectpros.com">support@connectpros.com</a></p>
    <p>Phone: +91 98765 43210</p>
    <div class="socials">
      <a href="https://facebook.com" target="_blank">Facebook</a>
      <a href="https://instagram.com" target="_blank">Instagram</a>
      <a href="https://linkedin.com" target="_blank">LinkedIn</a>
    </div>
  </div>

  <div class="contact-form">
    <h2>Send a Message</h2>
    <form action="mailto:support@connectpros.com" method="POST" enctype="text/plain">
      <input type="text" name="name" placeholder="Your Name" required />
      <input type="email" name="email" placeholder="Your Email" required />
      <input type="text" name="subject" placeholder="Subject" required />
      <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>

  <div class="map">
    <h2>Find Us Here</h2>
    <iframe src="https://www.google.com/maps?q=mumbai,+india&output=embed"></iframe>
  </div>
</div>

<footer>
  <p>&copy; 2025 Connect Professionals. All rights reserved.</p>
</footer>

</body>
</html>
