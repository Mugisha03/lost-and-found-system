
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
		body{
			font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    text-align: center;
    margin: 0;
    padding: 0;
		}
		.form-box{
			background: white;
    padding: 20px;
    width: 40%;
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    text-align: left;
    margin: 20px auto;
		}

		.form-box form{
			display: flex;
			flex-direction: column;
		}

		.form-box label{
			font-weight: bold;
			margin: 5px 0;
		}

		.form-box input{
			padding: 8px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
		}

		.form-box button{
			padding: 10px;
    background-color: #2c6e49;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
		}

		small { color: red; };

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
</html>