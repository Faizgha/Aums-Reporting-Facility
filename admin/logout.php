<?php 
session_start();
include __DIR__ . '/../config.php';
$_SESSION['login']=="";
session_unset();
session_destroy();

header("Location: /aums/home.php");