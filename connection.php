<?php
$server = "localhost";
$user = "root";
$password = "";
$database_name = "db_name_patara_it_elect_02";

$conn = mysqli_connect($server , $user , $password, $database_name);
if($conn != true ){
	echo "Database not Connected!";
}
?>