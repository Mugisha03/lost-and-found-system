<?php 
session_start();  // Start the session

// If the user is not logged in, redirect them to the login page
if (!isset($_SESSION['user_id'])) {
    // Save the page they were trying to visit
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI']; 
    header("Location: login.php"); // Redirect to login page
    exit(); // Ensure no further code is executed after the redirect
}
 ?>