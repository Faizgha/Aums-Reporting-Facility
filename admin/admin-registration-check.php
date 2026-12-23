<?php 
include __DIR__ . '/../config.php';

if (isset($_POST['submit'])) {

$userid = $_POST['userid'];
$name = $_POST['name'];
$pass = $_POST['password'];
$email = $_POST['email'];
$phoneno = $_POST['phoneno'];

$pass=md5($pass);

$sql = "SELECT * FROM admin WHERE userid='$userid' ";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    header("Location: /aums/admin/admin-registration.php?error=ID already exist");
    exit();
}else{
    $sql = mysqli_query($con,"INSERT INTO admin(userid,name,password,email,phoneno)VALUES('$userid','$name','$pass','$email','$phoneno')");
    header("Location: /aums/admin/admin-profile.php?success=ADDED AN ADMIN");
    exit();
}
}
?>
