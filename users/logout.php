<?php 
session_start();
include __DIR__ . '/../config.php';
$_SESSION['login']=="";
date_default_timezone_set('Asia/Kuching');
$date = date('H:i:s d-m-Y');
$log=mysqli_query($con, "update userlog set logout = '$date' WHERE id = '".$_SESSION['login']."' ORDER BY id DESC LIMIT 1");
session_unset();
session_destroy();

header("Location: /aums/home.php");