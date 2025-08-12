
<?php 
include 'database.php';
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<style type="text/css">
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
    --error-color: #e74c3c;
    --success-color: #27ae60;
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

/* Form-box */
.form-box {
    background: var(--white);
    padding: 2.5rem 2rem;
    width: 100%;
    max-width: 420px;
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(54, 99, 136, 0.10);
    text-align: left;
    margin: 110px auto 2rem;
    transition: box-shadow 0.3s;
}

.form-box h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: 1px;
}

.form-box form {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-box label {
    font-weight: 600;
    margin: 8px 0 4px 0;
    color: var(--secondary-color);
    font-size: 1rem;
}

.form-box input {
    padding: 0.75rem 1rem;
    margin-bottom: 0.5rem;
    border: 1px solid #dbeafe;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8fafc;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-box input:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 0 2px #cfe2f3;
}

.form-box button {
    padding: 0.9rem 0;
    background-color: var(--primary-color);
    color: var(--white);
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: 600;
    margin-top: 0.5rem;
    transition: background 0.2s, transform 0.2s;
}

.form-box button:hover {
    background-color: var(--secondary-color);
    transform: translateY(-2px) scale(1.01);
}

small, .form-box small {
    color: var(--error-color);
    font-size: 0.95rem;
    margin-bottom: 0.5rem;
    display: block;
}

.form-box p {
    text-align: center;
    margin-top: 1.2rem;
    font-size: 1rem;
}

.form-box p a {
    color: var(--primary-color);
    text-decoration: underline;
    transition: color 0.2s;
}

.form-box p a:hover {
    color: var(--secondary-color);
}

/* Terms Checkbox */
.terms-checkbox {
    margin-top: 10px;
    display: flex;
    align-items: center;
    font-size: 0.98rem;
    color: #333;
    line-height: 1.5;
}

.terms-checkbox input[type="checkbox"] {
    margin-right: 10px;
    accent-color: var(--primary-color);
    transform: scale(1.15);
    cursor: pointer;
}

.terms-checkbox a {
    color: var(--primary-color);
    text-decoration: underline;
    transition: color 0.2s;
}

.terms-checkbox a:hover {
    color: var(--secondary-color);
}

/* Success and Error Messages */
p[style*='color: green'] {
    background: #eafaf1;
    color: var(--success-color) !important;
    border-left: 4px solid var(--success-color);
    padding: 0.7rem 1rem;
    border-radius: 5px;
    margin: 1rem 0;
    font-weight: 500;
}

p[style*='color: red'] {
    background: #fff0f0;
    color: var(--error-color) !important;
    border-left: 4px solid var(--error-color);
    padding: 0.7rem 1rem;
    border-radius: 5px;
    margin: 1rem 0;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 600px) {
    .form-box {
        padding: 1.5rem 0.7rem;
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

/* Show nav on mobile when toggled */
@media (max-width: 900px) {
    .form-box {
        width: 90%;
        max-width: 98vw;
    }
}

	</style>
	<script>
        function validatePassword() {
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirm_password").value;
            if (password !== confirmPassword) {
                alert("Passwords do not match!");
                return false;
            }
            return true;
        }
    </script>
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
            <a href="login.php" class="login-btn">Log In</a>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

	<div class="form-box">
		<h2>Create User Account</h2>
		<form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
		<label for="username">Username</label>
		<input type="text" name="username" id="username" autocomplete="off">

		<label for="email">Email</label>
		<input type="email" id="email" name="email" placeholder="example@email.com" required autocomplete="off">
		<small id="email-error" style="color: red;"></small>

		<label for="phone">Phone Number</label>
		<input type="tel" id="phone" name="phone" placeholder="07XXXXXXXX or +2547XXXXXXXX" required autocomplete="off">
		<small id="phone-error" style="color: red;"></small>

		<label for="password">Password</label>
		<input type="password" name="password" id="password">

		<label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

       <div class="form-group terms-checkbox">
    <label>
        <input type="checkbox" name="terms" required>
        <span class="custom-check"></span>
        I agree to the <a href="terms.php" target="_blank">Terms & Conditions</a> and 
        <a href="privacy.php" target="_blank">Privacy Policy</a>.
    </label>
</div>

		<button name="submit" type="submit">Register</button>

		</form>

        <p>If you have an account? <a href="login.php">Login here</a>.</p>
	</div>




<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $errors = [];

    // Validate Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "❌ Invalid email format.";
    }

    // Validate and Auto-correct Kenyan Phone Number
    if (preg_match('/^07\d{8}$/', $phone)) {
        $phone = preg_replace('/^07/', '+2547', $phone); // Convert to +254 format
    }

    if (!preg_match('/^\+2547\d{8}$/', $phone)) {
        $errors[] = "❌ Invalid Kenyan phone number. Use +2547XXXXXXXX format.";
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        $errors[] = "❌ Passwords do not match.";
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email or phone already exists
    $stmt = $conn->prepare("SELECT id FROM user WHERE email = ? OR phone = ?");
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $errors[] = "❌ Email or phone number already exists.";
    }
    $stmt->close();

     // validate terms
    if (!isset($_POST['terms'])) {
    echo "❌ You must agree to the Terms and Conditions before registering.";
    exit();
}

    // If no errors, insert user into the database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO user (username, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $phone, $hashed_password);

        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ Registration successful!</p>";
        } else {
            echo "<p style='color: red;'>❌ Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    }
}
$conn->close();
 ?>

</body>
<script type="text/javascript">
    document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
        document.querySelector('.nav-menu').classList.toggle('active');
    });
</script>
</html>