<?php 
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Store the current page URL in the session for redirection after login
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];

    // Redirect to the login page
    header("Location: login.php");
    exit();
}
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>UserDashboard</title>
	<style type="text/css">
		body{
			font-family: 'Roboto', sans-serif;
      margin: 0;
      padding: 0;
      color: #333;
      background-color: #f9f9f9
		}

		.dashboard{
            background-color: #366388; 
            color: white;
           padding: 70px 10%;
            margin: 30px;
            text-align: center;
		}
		.search-bar{
			width: 100%;
            padding: 10px;
            font-size: 16px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
		}
	</style>
</head>
<body>
	<div class="dashboard">
		<h2>Welcome To MKU Dashboard</h2>
		<input type="text" class="search-bar" placeholder="🔎 Search for lost or found items...">
		
	</div>

</body>
</html>

