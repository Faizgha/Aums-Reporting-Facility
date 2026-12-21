<?php
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['submit'])) {

    $userid = $_POST['userid'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phoneno = $_POST['phoneno'];

	$sql = "update admin set userid='$userid',name='$name',email='$email',phoneno='$phoneno' WHERE userid = '".$_SESSION['id']."'";
	$result = mysqli_query($con, $sql);

		if ($result) {
            header("Location: /aums/admin/admin-profile.php?success=UPDATE SUCCESSFUL");
            exit();
        }else{
	        header("Location: /aums/admin/admin-profile-update.php?error=UNKNOWN ERROR");
	        exit();
        }
    }
?>