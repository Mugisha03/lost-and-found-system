<?php 
  session_start();
  require 'database.php';
  if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            // ✅ Set session variables after successful login
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            // Redirect to the original page or dashboard
            if (isset($_SESSION['redirect_to'])) {
                $redirect_page = $_SESSION['redirect_to'];
                unset($_SESSION['redirect_to']); // Remove saved redirect
                header("Location: $redirect_page");
            } else {
                header("Location: userdashboard.php"); // Go to dashboard if no redirect set
            }
            exit(); // Exit after redirect to prevent further code execution
        } else {
            echo "<script>alert('❌ Incorrect password. Please try again!');</script>";
        }
    } else {
        echo "<script>alert('❌ Username not found. Please try again!');</script>";
    }

    $stmt->close();
    $conn->close();
}
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Lost & Found</title>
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
            <a href="register.php" class="login-btn">Create Account</a>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

	<div class="form-box">
		<h2>Login Form</h2>
		<form method="post">
			<label>Username:</label>
			<input type="text" name="username" autocomplete="off">
			<label>Password</label>
			<input type="password" name="password">
			<button type="submit" name="submit">Login</button>
		</form>
		<p>Don't have an account? <a href="register.php">Create one here</a>.</p>
	</div>


     <script type="text/javascript">
          document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
        document.querySelector('.nav-menu').classList.toggle('active');
    });
     </script>

</body>
</html>