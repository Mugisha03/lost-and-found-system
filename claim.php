<?php 
session_start();
require 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get item ID from URL
$item_id = isset($_GET['item_id']) ? intval($_GET['item_id']) : 0;

// Fetch item details from the database
$stmt = $conn->prepare("SELECT * FROM found_items WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ Item not found.";
    exit();
}

$item = $result->fetch_assoc();

 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	 <title>Claim Item - MKU Lost & Found</title>
    <style>
    	:root {
    --primary-color: #366388;
    --secondary-color: #2c3e50;
    --text-color: #333;
    --light-bg: #f9f9f9;
    --white: #fff;
    --error-color: #e74c3c;
    --success-color: #27ae60;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: var(--light-bg);
    line-height: 1.6;
    color: var(--text-color);
}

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
    border: none;
    font-size: 1rem;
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

/* Form Container */
.form-container {
    max-width: 480px;
    margin: 110px auto 40px;
    padding: 0 20px;
}

.form-box {
    background: var(--white);
    padding: 2.5rem 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(54, 99, 136, 0.10);
    transition: box-shadow 0.3s;
}

.form-box h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    text-align: center;
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: 1px;
}

.form-box img { 
    width: 100%;
    max-width: 320px;
    height: 180px;
    object-fit: contain;
    border-bottom: 1px solid #f0f0f0;
    display: block;
    background-color: #f8f8f8;
    margin: 0 auto 1rem auto;
    border-radius: 8px;
}

.form-box form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    color: var(--secondary-color);
    font-weight: 600;
    font-size: 1rem;
}

.form-group input[type="text"],
.form-group input[type="password"],
.form-group input[type="file"],
.form-group textarea {
    padding: 0.75rem 1rem;
    border: 1px solid #dbeafe;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8fafc;
    transition: border-color 0.2s, box-shadow 0.2s;
    resize: vertical;
}

.form-group input[type="file"] {
    padding: 0.5rem 0.2rem;
    background: none;
    border: none;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 0 2px #cfe2f3;
}

.form-group textarea {
    min-height: 60px;
    max-height: 200px;
}

.form-group input[type="checkbox"] {
    margin-right: 8px;
    accent-color: var(--primary-color);
}

.submit-btn {
    background-color: var(--primary-color);
    color: var(--white);
    padding: 0.9rem 0;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 0.5rem;
    transition: background 0.2s, transform 0.2s;
}

.submit-btn:hover {
    background-color: var(--secondary-color);
    transform: translateY(-2px) scale(1.01);
}

hr {
    border: none;
    border-top: 1px solid #eee;
    margin: 1.2rem 0;
}

@media (max-width: 600px) {
    .form-container {
        padding: 0 2vw;
        margin-top: 80px;
        max-width: 98vw;
    }
    header {
        flex-direction: column;
        align-items: flex-start;
        padding: 0.7rem 3%;
    }
    .nav-menu {
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        display: none;
        background: var(--white);
        position: absolute;
        top: 60px;
        left: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        padding: 1rem 0;
    }
    .nav-menu.active {
        display: flex;
    }
    .mobile-menu-btn {
        display: block;
        margin-left: auto;
    }
    .header-buttons {
        width: 100%;
        justify-content: flex-end;
    }
}
    </style>
</head>
<body>

	<!-- Header -->
    <header>
        <div class="logo">MKU Lost and Found</div>
        <nav class="nav-menu">
            <a href="index.php" class="active">Home</a>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'userdashboard.php' : 'login.php'; ?>">Dashboard</a>
            <a href="#">Contact</a>
        </nav>
        <div class="header-buttons">
            <a href="logout.php" class="login-btn">Log Out</a>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

<!-- Form Container -->
    <div class="form-container">
        <div class="form-box">
            <h2>Claim This Item</h2>
            <p><strong>Item Name:</strong> <?= htmlspecialchars($item['item_name']) ?></p>
    <img src="<?= htmlspecialchars($item['photo']) ?>" alt="Found Item Photo">

            <form action="claim_item.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                </div>

                <div class="form-group">
                    <label for="claim_message">Why do you believe this is your item? *</label>
                    <textarea name="claim_message" id="claim_message" required></textarea>
                </div>

                <div class="form-group">
                    <label for="place_lost">Where did you lose the item? *</label>
                    <input type="text" name="place_lost" id="place_lost" required>
                </div>

                <div class="form-group">
                     <label for="student_id_number">Your Student ID Number *</label>
                    <input type="text" name="student_id_number" id="student_id_number" required>
                </div>

                <div class="form-group">
                    <label for="proof_photo">Upload Proof Photo (Optional)</label>
                   <input type="file" name="proof_photo" id="proof_photo" accept="image/*">
                </div>

                                    <hr>
                    <h4>Optional Witness Information (if no proof photo)</h4>

                    <div class="form-group">
                        <label for="witness_name">Witness Name</label>
                        <input type="text" name="witness_name" id="witness_name" placeholder="Full Name of the witness">
                    </div>

                    <div class="form-group">
                        <label for="witness_contact">Witness Contact</label>
                        <input type="text" name="witness_contact" id="witness_contact" placeholder="Phone or Email">
                    </div>

                    <div class="form-group">
                        <label for="witness_message">Witness Comment</label>
                        <textarea name="witness_message" id="witness_message" placeholder="Optional comment from the witness"></textarea>
                    </div>

                <div class="form-group">
                        <label>
                            <input type="checkbox" name="share_info_consent" value="1" required>
                            I agree that my contact info may be shared in case of a dispute or appeal.
                        </label>
                 </div>

               <button type="submit" name="submit" class="submit-btn">Claim This Item</button>
            </form>
        </div>
    </div>


</body>
 
 </body>
 </html>