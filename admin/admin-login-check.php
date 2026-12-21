<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['userid']) && isset($_POST['password'])) {

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}

	$userid = validate($_POST['userid']);
	$pass = validate($_POST['password']);

	if (empty($userid)) {
		header("Location: /aums/admin/admin-login.php?error=ID IS REQUIRED");
	    exit();
	}else if(empty($pass)){
        header("Location: /aums/admin/admin-login.php?error=PASSWORD IS REQUIRED");
	    exit();
	}else{
		// hashing the password
        $pass = md5($pass);

		$sql = "SELECT * FROM admin WHERE userid='$userid' AND password='$pass'";
		$result = mysqli_query($con, $sql);

		if (mysqli_num_rows($result) === 1) {
			$row = mysqli_fetch_assoc($result);
            if ($row['userid'] === $userid && $row['password'] === $pass) {
            	$_SESSION['userid'] = $row['userid'];
            	$_SESSION['name'] = $row['name'];
				$_SESSION['email'] = $row['email'];
				$_SESSION['phoneno'] = $row['phoneno'];
			//	date_default_timezone_set('Asia/Kuching');
			//	$date = date('H:i:s d-m-Y');
            	header("Location: /aums/admin/adminpage.php");
		        exit();
            }else{
				header("Location: /aums/admin/admin-login.php?error=INCORRECT ID OR PASSWORD");
		        exit();
			}
		}else{
			header("Location: /aums/admin/admin-login.php?error=INCORRECT ID OR PASSWORD");
	        exit();
		}
	}
	
}else{
	header("Location: /aums/admin/admin-login.php");
	exit();
}