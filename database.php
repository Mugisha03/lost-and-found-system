<?php 
 //$conn = mysqli_connect("localhost","root","","lost_found");
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "lost_found";
$conn = "";

try {
	$conn = mysqli_connect($db_server,$db_user,$db_pass,$db_name);
} 

catch (mysqli_sql_exception) {
	echo "Could not connect";
}
 


 ?>