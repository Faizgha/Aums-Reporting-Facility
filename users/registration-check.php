<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['name']) && isset($_POST['email'])
    && isset($_POST['phoneno']) && isset($_POST['password']) && isset($_POST['confirmpassword'])) {

	require_once __DIR__ . '/../lib/validation.php';

	$form = '/aums/users/registration.php';
	$name = post_text('name');
	$email = post_text('email');
	$phoneno = post_text('phoneno');
	$pass = post_text('password');
	$confirmpass = post_text('confirmpassword');

	// shown again if the form is rejected (the passwords are never kept)
	$old = ['name' => $name, 'email' => $email, 'phoneno' => $phoneno];

	$error = check_name($name)
		?? check_email($email)
		?? check_phone($phoneno)
		?? check_password($pass, $confirmpass);
	if ($error !== null) {
		back_with_error($form, $error, $old);
	}

	$stmt = mysqli_prepare($con, "SELECT id FROM users WHERE email = ?");
	mysqli_stmt_bind_param($stmt, 's', $email);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_store_result($stmt);
	if (mysqli_stmt_num_rows($stmt) > 0) {
		back_with_error($form, 'THIS EMAIL ALREADY EXISTS', $old);
	}

	// must match how login-check.php prepares the password before md5()
	$hash = md5(htmlspecialchars(stripslashes($pass)));
	$name = clean_text($name);
	date_default_timezone_set('Asia/Kuching');
	$date = date('H:i:s d-m-Y');

	// the form has no user ID; students add it later in "Update Profile"
	$stmt = mysqli_prepare($con, "INSERT INTO users(userid,name,email,phoneno,password,userimage,regdate,lastprofileupdate) VALUES('', ?, ?, ?, ?, 'profile.jpg', ?, '')");
	mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $phoneno, $hash, $date);
	if (mysqli_stmt_execute($stmt)) {
		header("Location: /aums/users/success-registration.php?success=YOUR ACCOUNT HAS BEEN CREATED");
		exit();
	}
	back_with_error($form, 'UNKNOWN ERROR OCCURRED', $old);

}else{
	header("Location: /aums/users/registration.php");
	exit();
}
