<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['email']) && isset($_POST['newpassword']) && isset($_POST['confirmpassword'])) {

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}

	$email = validate($_POST['email']);
	$pass = validate($_POST['newpassword']);
    $confirmpass = validate($_POST['confirmpassword']);

	if (empty($email)) {
		header("Location: /aums/users/forget-password.php?error=EMAIL IS REQUIRED");
	    exit();
	}else if(empty($pass)){
        header("Location: /aums/users/forget-password.php?error=PASSWORD IS REQUIRED");
	    exit();
    }else if(empty($confirmpass)){
        header("Location: /aums/users/forget-password.php?error=CONFIRM PASSWORD IS REQUIRED");
	    exit();
    }else if($pass !== $confirmpass){
            header("Location: /aums/users/forget-password.php?error=THE CONFIRMATION PASSWORD DOESN'T MATCH&$user_data");
            exit();
	}else{
        $pass = md5($pass);

		$sql = "SELECT * FROM users WHERE email='$email'";
		$result = mysqli_query($con, $sql);

		if (mysqli_num_rows($result) === 1) {
			$row = mysqli_fetch_assoc($result);
            if ($row['email'] === $email) {
				$_SESSION['email'] = $row['email'];
				date_default_timezone_set('Asia/Kuching');
				$date = date('H:i:s d-m-Y');
				$log = mysqli_query($con, "update users set password = '$pass' WHERE email = '".$_SESSION['email']."'");
            	header("Location: /aums/users/login.php?success=PASSWORD UPDATED");
		        exit();
            }else{
				header("Location: /aums/users/forget-password.php?error=INCORRECT EMAIL");
		        exit();
			}
		}else{
			header("Location: /aums/users/forget-password.php?error=INCORRECT EMAIL");
	        exit();
		}
	}
	
}else{
	header("Location: /aums/users/forget-password.php");
	exit();
}