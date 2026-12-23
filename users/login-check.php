<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['email']) && isset($_POST['password'])) {

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}

	$email = validate($_POST['email']);
	$pass = validate($_POST['password']);

	if (empty($email)) {
		header("Location: /aums/users/login.php?error=EMAIL IS REQUIRED");
	    exit();
	}else if(empty($pass)){
        header("Location: /aums/users/login.php?error=PASSWORD IS REQUIRED");
	    exit();
	}else{
		// hashing the password
        $pass = md5($pass);

		$sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
		$result = mysqli_query($con, $sql);

		if (mysqli_num_rows($result) === 1) {
			$row = mysqli_fetch_assoc($result);
            if ($row['email'] === $email && $row['password'] === $pass) {
				$_SESSION['userid'] = $row['userid'];
            	$_SESSION['name'] = $row['name'];
				$_SESSION['email'] = $row['email'];
				$_SESSION['phoneno'] = $row['phoneno'];
				$_SESSION['userimage'] = $row['userimage'];
				$_SESSION['login'] = $row['id'];
				date_default_timezone_set('Asia/Kuching');
				$date = date('H:i:s d-m-Y');
				$log = mysqli_query($con, "insert into userlog(name,logintime) values('".$_SESSION['name']."','$date')");
            	header("Location: /aums/frontpage.php");
		        exit();
            }else{
				header("Location: /aums/users/login.php?error=INCORECT USER ID OR PASSWORD");
		        exit();
			}
		}else{
			header("Location: /aums/users/login.php?error=INCORECT USER ID OR PASSWORD");
	        exit();
		}
	}
	
}else{
	header("Location: /aums/users/login.php");
	exit();
}