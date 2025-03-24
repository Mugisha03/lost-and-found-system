<?php 
session_start();
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MKU Lost and Found</title>
  <!-- Add Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* General Styles */
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      color: #333;
      background-color: #f9f9f9;
    }

    /* header */
a {
      text-decoration: none;
      color: #366388; /* Updated blue color */
    }

    a:hover {
      text-decoration: underline;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 10%;
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

     header .logo {
      font-size: 24px;
      font-weight: bold;
      color: #366388; /* Updated blue color */
    }

    header nav a {
      margin: 0 15px;
      color: #333;
    }

     header .login-btn {
      padding: 8px 16px;
      background-color: #366388; /* Updated blue color */
      color: #fff;
      border-radius: 4px;
    }



    
    /* Hero Section */
    .hero {
      text-align: center;
      padding: 100px 10%;
      background-color: #366388; /* Updated blue background */
      color: #fff; /* White text */
    }

    .hero h1 {
      font-size: 36px;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 18px;
      margin-bottom: 40px;
    }

    .hero .cta-buttons button {
      padding: 12px 24px;
      margin: 0 10px;
      font-size: 16px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .hero .cta-buttons .primary-btn {
      background-color: #fff; /* White button */
      color: #366388; /* Updated blue text */
    }

    .hero .cta-buttons .secondary-btn {
      background-color: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
      color: #fff;
    }

    /* How It Works Section */
    .how-it-works {
      padding: 60px 10%;
      background-color: #fff; /* White background */
      text-align: center;
    }

    .how-it-works h2 {
      font-size: 28px;
      margin-bottom: 40px;
      color: #366388; /* Updated blue color */
    }

    .how-it-works .steps {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
    }

    .how-it-works .step {
      width: 200px;
      margin: 20px;
      background: #e3f2fd;
      border-radius: 8px;
      padding: 10px;
    }

    .how-it-works .step i {
      font-size: 48px;
      color: #366388; /* Updated blue icons */
      margin-bottom: 20px;
    }

    .how-it-works .step h3 {
      font-size: 18px;
      margin-bottom: 10px;
    }

    .how-it-works .step p {
      font-size: 14px;
      color: #666;
    }

    /* Categories Section */
    .categories {
      padding: 60px 10%;
      background-color: #f0f8ff; /* Light blue background */
      text-align: center;
    }

    .categories h2 {
      font-size: 28px;
      margin-bottom: 40px;
      color: #366388; /* Updated blue color */
    }

    .categories .category-list {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
    }

    .categories .category {
      width: 150px;
      margin: 20px;
    }

    .categories .category i {
      font-size: 48px;
      color: #366388; /* Updated blue icons */
      margin-bottom: 10px;
    }

    .categories .category h3 {
      font-size: 16px;
      color: #333;
    }

    /* Footer */
    footer {
      padding: 40px 10%;
      background-color: #366388; /* Updated blue background */
      color: #fff;
      text-align: center;
    }

    footer .footer-links a {
      color: #fff;
      margin: 0 10px;
    }

    footer .social-icons i {
      font-size: 24px;
      margin: 10px;
      color: #fff;
    }

    footer .newsletter input {
      padding: 8px;
      border: none;
      border-radius: 4px;
    }

    footer .newsletter button {
      padding: 8px 16px;
      background-color: #fff; /* White button */
      color: #366388; /* Updated blue text */
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
  </style>
</head>
<body>
	 <!-- Header -->
<header>
        <div class="logo">MKU Lost and Found</div>
        <nav>
            <a href="index.php">Home</a>
           
           <a href="<?php echo isset($_SESSION['user_id']) ? 'userdashboard.php' : 'login.php'; ?>">Dashboard</a>
           <a href="#">Contact</a>
        </nav>
        <a href="login.php" class="login-btn">Login</a>
    </header>
   

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to MKU Lost and Found</h1>
    <p>Helping you reunite with your lost belongings.</p>
    <div class="cta-buttons">
      <a href="lostitems.php"><button class="primary-btn" >Report a Lost Item</button></a>
      <a href="founditems.php"><button class="secondary-btn">Report a Found Item</button></a>
    </div>
  </section>

  <!-- How It Works Section -->
  <section class="how-it-works">
    <h2>How It Works</h2>
    <div class="steps">
      <div class="step">
        <i class="fas fa-edit"></i> <!-- Report Icon -->
        <h3>Report</h3>
        <p>Fill out a simple form to report a lost or found item.</p>
      </div>
      <div class="step">
        <i class="fas fa-search"></i> <!-- Search Icon -->
        <h3>Search</h3>
        <p>Use the dashboard to search for matches.</p>
      </div>
      <div class="step">
        <i class="fas fa-check-circle"></i> <!-- Search Icon -->
        <h3>Claim</h3>
        <p>Claim your item by filling the form.</p>
      </div>
      <div class="step">
        <i class="fas fa-user-shield"></i> <!-- Security Personnel Icon -->
        <h3>Connect</h3>
        <p>Security personnel will connect you with the person who found or lost the item.</p>
      </div>
      <div class="step">
        <i class="fas fa-smile"></i> <!-- Reunite Icon -->
        <h3>Reunite</h3>
        <p>Celebrate the reunion!</p>
      </div>
    </div>
  </section>

  <!-- Categories Section -->
  <section class="categories">
    <h2>What have you lost or found?</h2>
    <div class="category-list">
      <div class="category">
        <i class="fas fa-laptop"></i> <!-- Electronics Icon -->
        <h3>Electronics</h3>
      </div>
      <div class="category">
        <i class="fas fa-gem"></i> <!-- Jewelry Icon -->
        <h3>Jewelry</h3>
      </div>
      <div class="category">
        <i class="fas fa-paw"></i> <!-- Pets Icon -->
        <h3>Pets</h3>
      </div>
      <div class="category">
        <i class="fas fa-file-alt"></i> <!-- Documents Icon -->
        <h3>Documents</h3>
      </div>
      <div class="category">
        <i class="fas fa-tshirt"></i> <!-- Clothing Icon -->
        <h3>Clothing</h3>
      </div>
      <div class="category">
        <i class="fas fa-question-circle"></i> <!-- Others Icon -->
        <h3>Others</h3>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-links">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Service</a>
      <a href="#">FAQ</a>
      <a href="#">Contact Us</a>
    </div>
    <div class="social-icons">
      <i class="fab fa-facebook-f"></i>
      <i class="fab fa-twitter"></i>
      <i class="fab fa-instagram"></i>
    </div>
    <div class="newsletter">
      <input type="email" placeholder="Enter your email">
      <button>Subscribe</button>
    </div>
    <p>© 2023 MKU Lost and Found. All rights reserved.</p>
  </footer>
</body>
</html>