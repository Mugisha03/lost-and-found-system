<?php 
session_start();
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MKU Lost and Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<style>
    /* Reset and Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary-color: #366388;
    --secondary-color: #2c3e50;
    --text-color: #333;
    --light-bg: #f9f9f9;
    --white: #fff;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    line-height: 1.6;
    color: var(--text-color);
    background-color: var(--light-bg);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Header Styles */
header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background-color: var(--white);
    padding: 1rem 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

.logo {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
}

.nav-menu {
    display: flex;
    gap: 2rem;
}

.nav-menu a {
    color: black;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.nav-menu a:hover,
.nav-menu a.active {
    color: var(--primary-color);
    font-weight: bold;
}

.header-buttons {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.login-btn {
    padding: 0.5rem 1rem;
    background-color: var(--primary-color);
    color: var(--white);
    border-radius: 4px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.login-btn:hover {
    background-color: var(--secondary-color);
    text-decoration: none;
}

.mobile-menu-btn {
    display: none;
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--primary-color);
    cursor: pointer;
}

/* Hero Section */
.hero {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    padding: 8rem 5% 4rem;
    text-align: center;
}

.hero-content {
    max-width: 800px;
    margin: 0 auto;
}

.hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.primary-btn,
.secondary-btn {
    padding: 0.8rem 1.5rem;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 500;
    transition: transform 0.3s ease;
}

.primary-btn {
    background-color: var(--white);
    color: var(--primary-color);
}

.secondary-btn {
    background-color: rgba(255, 255, 255, 0.2);
    color: var(--white);
    border: 1px solid var(--white);
}

.primary-btn:hover,
.secondary-btn:hover {
    transform: translateY(-2px);
    text-decoration: none;
}

/* How It Works Section */
.how-it-works {
    padding: 4rem 5%;
    background-color: var(--white);
}

.how-it-works h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 3rem;
}

.steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.step {
    text-align: center;
    padding: 2rem;
    background: #e3f2fd;
    border-radius: 8px;
    transition: transform 0.3s ease;
}

.step:hover {
    transform: translateY(-5px);
}

.step i {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.step h3 {
    margin-bottom: 0.5rem;
    color: var(--secondary-color);
}

/* Categories Section */
.categories {
    padding: 4rem 5%;
    background-color: #f0f8ff;
}

.categories h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 3rem;
}

.category-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.category {
    text-align: center;
    padding: 1.5rem;
    background: var(--white);
    border-radius: 8px;
    transition: transform 0.3s ease;
}

.category:hover {
    transform: translateY(-5px);
}

.category i {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}


/* Footer */
footer {
    background-color: var(--primary-color);
    color: var(--white);
    padding: 2rem 5%;
}

.footer-content {
    display: flex;
    justify-content: center;
    margin-bottom: 1rem;
}

.footer-links {
    display: flex;
    gap: 2rem;
}

.footer-links a {
    color: var(--white);
    text-decoration: none;
    transition: opacity 0.3s ease;
}

.footer-links a:hover {
    opacity: 0.8;
}

.footer-bottom {
    text-align: center;
    padding-top: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}


</style>
<body>
    <!-- Header -->
    <header>
        <div class="logo">MKU Lost and Found</div>
        <nav class="nav-menu">
            <a href="index.php" class="active">Home</a>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'userdashboard.php' : 'login.php'; ?>">Dashboard</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div class="header-buttons">
            <a href="login.php" class="login-btn">Log In</a>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to MKU Lost and Found</h1>
            <p>Helping you reunite with your lost belongings.</p>
            <div class="cta-buttons">
                <a href="lostitems.php" class="primary-btn">Report a Lost Item</a>
                <a href="founditems.php" class="secondary-btn">Report a Found Item</a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <h2>How It Works</h2>
            <div class="steps">
                <div class="step">
                    <i class="fas fa-edit"></i>
                    <h3>Report</h3>
                    <p>Fill out a simple form to report a lost or found item.</p>
                </div>
                <div class="step">
                    <i class="fas fa-search"></i>
                    <h3>Search</h3>
                    <p>Use the dashboard to search for matches.</p>
                </div>
                <div class="step">
                    <i class="fas fa-check-circle"></i>
                    <h3>Claim</h3>
                    <p>Claim your item by filling the form.</p>
                </div>
                <div class="step">
                    <i class="fas fa-user-shield"></i>
                    <h3>Connect</h3>
                    <p>Security personnel will connect you with the person who found or lost the item.</p>
                </div>
                <div class="step">
                    <i class="fas fa-smile"></i>
                    <h3>Reunite</h3>
                    <p>Celebrate the reunion!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories">
        <div class="container">
            <h2>What have you lost or found?</h2>
            <div class="category-list">
                <div class="category">
                    <i class="fas fa-laptop"></i>
                    <h3>Electronics</h3>
                </div>
                <div class="category">
                    <i class="fas fa-book"></i>
                    <h3>Book</h3>
                </div>
                <div class="category">
                    <i class="fas fa-id-card"></i>
                    <h3>Student Id</h3>
                </div>
                <div class="category">
                    <i class="fas fa-file-alt"></i>
                    <h3>Documents</h3>
                </div>
                <div class="category">
                    <i class="fas fa-question-circle"></i>
                    <h3>Others</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="contact.php">Contact Us</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 MKU Lost and Found. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>
</html>