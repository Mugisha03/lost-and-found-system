<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MKU Lost and Found</title>
  <style>
    /* General Styles */
    body {
      font-family: 'Roboto', sans-serif;
      margin: 0;
      padding: 0;
      color: #333;
      background-color: #f9f9f9;
    }

    a {
      text-decoration: none;
      color: #007BFF;
    }

    a:hover {
      text-decoration: underline;
    }

    /* Header */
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
      color: #007BFF;
    }

    header nav a {
      margin: 0 15px;
      color: #333;
    }

    header .login-btn {
      padding: 8px 16px;
      background-color: #007BFF;
      color: #fff;
      border-radius: 4px;
    }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 100px 10%;
      background-color: #fff;
    }

    .hero h1 {
      font-size: 36px;
      margin-bottom: 20px;
      color: #007BFF;
    }

    .hero p {
      font-size: 18px;
      margin-bottom: 40px;
      color: #666;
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
      background-color: #007BFF;
      color: #fff;
    }

    .hero .cta-buttons .secondary-btn {
      background-color: #f0f0f0;
      color: #333;
    }

    /* How It Works Section */
    .how-it-works {
      padding: 60px 10%;
      background-color: #f9f9f9;
      text-align: center;
    }

    .how-it-works h2 {
      font-size: 28px;
      margin-bottom: 40px;
      color: #007BFF;
    }

    .how-it-works .steps {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
    }

    .how-it-works .step {
      width: 200px;
      margin: 20px;
    }

    .how-it-works .step img {
      width: 50px;
      margin-bottom: 10px;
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
      text-align: center;
    }

    .categories h2 {
      font-size: 28px;
      margin-bottom: 40px;
      color: #007BFF;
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

    .categories .category img {
      width: 50px;
      margin-bottom: 10px;
    }

    .categories .category h3 {
      font-size: 16px;
      color: #333;
    }

    /* Footer */
    footer {
      padding: 40px 10%;
      background-color: #333;
      color: #fff;
      text-align: center;
    }

    footer .footer-links a {
      color: #fff;
      margin: 0 10px;
    }

    footer .social-icons img {
      width: 24px;
      margin: 10px;
    }

    footer .newsletter input {
      padding: 8px;
      border: none;
      border-radius: 4px;
    }

    footer .newsletter button {
      padding: 8px 16px;
      background-color: #007BFF;
      color: #fff;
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
      <a href="#">Home</a>
      <a href="#">Report Lost Item</a>
      <a href="#">Report Found Item</a>
      <a href="#">Dashboard</a>
      <a href="#">Contact</a>
    </nav>
    <a href="#" class="login-btn">Login</a>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to MKU Lost and Found</h1>
    <p>Helping you reunite with your lost belongings.</p>
    <div class="cta-buttons">
      <button class="primary-btn">Report a Lost Item</button>
      <button class="secondary-btn">Report a Found Item</button>
    </div>
  </section>

  <!-- How It Works Section -->
  <section class="how-it-works">
    <h2>How It Works</h2>
    <div class="steps">
      <div class="step">
        <img src="report-icon.png" alt="Report">
        <h3>Report</h3>
        <p>Fill out a simple form to report a lost or found item.</p>
      </div>
      <div class="step">
        <img src="search-icon.png" alt="Search">
        <h3>Search</h3>
        <p>Use the dashboard to search for matches.</p>
      </div>
      <div class="step">
        <img src="connect-icon.png" alt="Connect">
        <h3>Connect</h3>
        <p>Get in touch with the person who found or lost the item.</p>
      </div>
      <div class="step">
        <img src="reunite-icon.png" alt="Reunite">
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
        <img src="electronics-icon.png" alt="Electronics">
        <h3>Electronics</h3>
      </div>
      <div class="category">
        <img src="jewelry-icon.png" alt="Jewelry">
        <h3>Jewelry</h3>
      </div>
      <div class="category">
        <img src="pets-icon.png" alt="Pets">
        <h3>Pets</h3>
      </div>
      <div class="category">
        <img src="documents-icon.png" alt="Documents">
        <h3>Documents</h3>
      </div>
      <div class="category">
        <img src="clothing-icon.png" alt="Clothing">
        <h3>Clothing</h3>
      </div>
      <div class="category">
        <img src="others-icon.png" alt="Others">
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
      <img src="facebook-icon.png" alt="Facebook">
      <img src="twitter-icon.png" alt="Twitter">
      <img src="instagram-icon.png" alt="Instagram">
    </div>
    <div class="newsletter">
      <input type="email" placeholder="Enter your email">
      <button>Subscribe</button>
    </div>
    <p>© 2023 MKU Lost and Found. All rights reserved.</p>
  </footer>
</body>
</html>