<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['name']) && isset($_POST['email'])
    && isset($_POST['phoneno']) && isset($_POST['password']) && isset($_POST['confirmpassword'])) {

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}

	$name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phoneno = validate($_POST['phoneno']);
	$pass = validate($_POST['password']);
	$confirmpass = validate($_POST['confirmpassword']);

	$user_data = 'name='. $name. '&email='. $email. '&phoneno='. $phoneno '&password='. $pass '&confirmpassword='. $confirmpass;


	if (empty($userid)) {
		header("Location: /aums/users/registration.php?error=USER ID IS REQUIRED&$user_data");
	    exit();
    }else if(empty($name)){
        header("Location: /aums/users/registration.php?error=NAME IS REQUIRED&$user_data");
	    exit();
    }else if(empty($email)){
        header("Location: /aums/users/registration.php?error=EMAIL IS REQUIRED&$user_data");
	    exit();
    }else if(empty($phoneno)){
        header("Location: /aums/users/registration.php?error=PHONE NUMBER IS REQUIRED&$user_data");
	    exit();
	}else if(empty($pass)){
        header("Location: /aums/users/registration.php?error=PASSWORD IS REQUIRED&$user_data");
	    exit();
	}
	else if(empty($confirmpass)){
        header("Location: /aums/users/registration.php?error=CONFIRM PASSWORD IS REQUIRED&$user_data");
	    exit();
	}

	else if($pass !== $confirmpass){
        header("Location: /aums/users/registration.php?error=THE CONFIRMATION PASSWORD DOESN'T MATCH&$user_data");
	    exit();
	}

	else{

        $pass = md5($pass);

	    $sql = "SELECT * FROM users WHERE email='$email' ";
		$result = mysqli_query($con, $sql);

		if (mysqli_num_rows($result) > 0) {
			header("Location: /aums/users/registration.php?error=THIS EMAIL ALREADY EXIST&$user_data");
	        exit();
		}else {
			date_default_timezone_set('Asia/Kuching');
			$date = date('H:i:s d-m-Y');
           	$sql2 = "INSERT INTO users(name,email,phoneno,password,regdate) VALUES('$name', '$email', '$phoneno', '$pass', '$date')";
           	$result2 = mysqli_query($con, $sql2);
           	if ($result2) {
           	 	header("Location: /aums/users/success-registration.php?success=YOUR ACCOUNT HAS BEEN CREATED");
	         	exit();
           	}else {
	           	header("Location: /aums/users/registration.php?error=UNKNOWN ERROR OCCURRED&$user_data");
		        exit();
           	}
		}
	}
	
}else{
	header("Location: /aums/users/registration.php");
	exit();
}