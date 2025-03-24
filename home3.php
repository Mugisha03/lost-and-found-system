<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MKU Lost & Found System</title>
    
    <!-- FontAwesome for icons -->
    <script src="https://kit.fontawesome.com/YOUR-FONTAWESOME-KIT.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }
        header {
            background: #004080;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
        }
        nav {
            display: flex;
            justify-content: center;
            background: #0056b3;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            margin: 0 10px;
            font-size: 16px;
            background: #003366;
            border-radius: 5px;
            transition: 0.3s;
        }
        nav a:hover {
            background: #002244;
        }
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: #e3f2fd;
        }
        .hero h1 {
            color: #004080;
            font-size: 36px;
        }
        .hero p {
            font-size: 18px;
            color: #555;
        }
        .how-it-works {
            text-align: center;
            padding: 50px 20px;
            background: white;
        }
        .how-it-works h2 {
            color: #004080;
            font-size: 28px;
            margin-bottom: 20px;
        }
        .steps-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        .step {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            width: 250px;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        .step i {
            font-size: 40px;
            color: #004080;
            margin-bottom: 10px;
        }
        .step h3 {
            font-size: 20px;
            color: #003366;
        }
        .step p {
            font-size: 16px;
            color: #444;
        }
        .login-button {
            display: block;
            width: 200px;
            text-align: center;
            margin: 30px auto;
            padding: 12px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            background: #ff5722;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }
        .login-button:hover {
            background: #e64a19;
        }
        footer {
            text-align: center;
            padding: 15px;
            background: #003366;
            color: white;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <header>
        MKU Lost & Found System
    </header>

    <nav>
        <a href="#">Home</a>
        <a href="#">Report Lost Item</a>
        <a href="#">Report Found Item</a>
        <a href="#">Contact</a>
        <a href="#" class="login-button">Login</a>
    </nav>

    <section class="hero">
        <h1>Welcome to the MKU Lost & Found System</h1>
        <p>Helping students and staff find their lost belongings quickly and securely.</p>
    </section>

    <section class="how-it-works">
        <h2>How It Works</h2>
        <div class="steps-container">
            <div class="step">
                <i class="fas fa-search"></i>
                <h3>Search Items</h3>
                <p>Browse lost and found items to check if your belongings have been reported.</p>
            </div>
            <div class="step">
                <i class="fas fa-upload"></i>
                <h3>Report Lost/Found</h3>
                <p>Submit details about lost or found items for easy tracking.</p>
            </div>
            <div class="step">
                <i class="fas fa-user-check"></i>
                <h3>Claim Your Item</h3>
                <p>Verify ownership and retrieve your lost belongings securely.</p>
            </div>
        </div>
    </section>

    <footer>
        &copy; 2025 MKU Lost & Found | All Rights Reserved
    </footer>

</body>
</html>