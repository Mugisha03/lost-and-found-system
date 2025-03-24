<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    // Save the page the user was trying to access
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI']; 
    header("Location: login.php");
    exit();
}
 ?>