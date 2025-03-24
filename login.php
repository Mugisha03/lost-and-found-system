<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Lost & Found</title>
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


		button{
			padding: 10px;
    background-color: #2c6e49;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
		}
		.create-button{
			padding: 10px;
    background-color: red;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
		}

		

	</style>
</head>
<body>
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

	<?php 
   session_start();
require 'database.php'; // Ensure this file connects to your database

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

            // ✅ Redirect to the original page or dashboard
            if (isset($_SESSION['redirect_to'])) {
                $redirect_page = $_SESSION['redirect_to'];
                unset($_SESSION['redirect_to']); // Remove saved redirect
                header("Location: $redirect_page");
            } else {
                header("Location: userdashboard.php");
            }
            exit();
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

</body>
</html>