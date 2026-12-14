<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "aums";
$con = mysqli_connect($hostname, $username, $password, $database);

if (!$con) {
	echo "Connection failed!";
}

?>