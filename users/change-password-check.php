<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['newpassword']) && isset($_POST['confirmpassword']) && isset($_SESSION['login'])) {

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}
    
	$pass = validate($_POST['newpassword']);
    $confirmpass = validate($_POST['confirmpassword']);

	if(empty($pass)){
        header("Location: /aums/users/change-password.php?error=Password is required");
	    exit();
    }else if(empty($confirmpass)){
        header("Location: /aums/users/change-password.php?error=Confirm Password is required");
	    exit();
    }else if($pass !== $confirmpass){
            header("Location: /aums/users/change-password.php?error=The confirmation password  does not match&$user_data");
            exit();
	}else{
        $pass = md5($pass);

		$log = mysqli_query($con, "update users set password = '$pass' WHERE userid = '".$_SESSION['login']."'");
        header("Location: /aums/users/profile.php?success=Password Updated");
		exit();
        		
	}
	
}else{
	header("Location: /aums/users/change-password.php");
	exit();
}