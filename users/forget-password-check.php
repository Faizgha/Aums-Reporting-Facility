<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['email']) && isset($_POST['newpassword']) && isset($_POST['confirmpassword'])) {

	require_once __DIR__ . '/../lib/validation.php';

	$form = '/aums/users/forget-password.php';
	$email = post_text('email');
	$pass = post_text('newpassword');
	$confirmpass = post_text('confirmpassword');

	$error = check_email($email) ?? check_password($pass, $confirmpass);
	if ($error !== null) {
		back_with_error($form, $error);
	}

	$stmt = mysqli_prepare($con, "SELECT id FROM users WHERE email = ?");
	mysqli_stmt_bind_param($stmt, 's', $email);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_store_result($stmt);
	if (mysqli_stmt_num_rows($stmt) !== 1) {
		back_with_error($form, 'INCORRECT EMAIL');
	}

	// must match how login-check.php prepares the password before md5()
	$hash = md5(htmlspecialchars(stripslashes($pass)));
	$stmt = mysqli_prepare($con, "UPDATE users SET password = ? WHERE email = ?");
	mysqli_stmt_bind_param($stmt, 'ss', $hash, $email);
	mysqli_stmt_execute($stmt);
	header("Location: /aums/users/login.php?success=PASSWORD UPDATED");
	exit();

}else{
	header("Location: /aums/users/forget-password.php");
	exit();
}
