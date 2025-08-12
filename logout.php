<?php 
session_start(); // Start session

// Destroy the session to log the user out
session_unset();
session_destroy();

// Redirect to the home page after logging out
header("Location: index.php");
exit();
 ?>