<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_POST['submit'])) {

    $userid = $_POST['userid'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phoneno = $_POST['phoneno'];

	$sql = "update users set userid='$userid',name='$name',email='$email',phoneno='$phoneno' WHERE id = '".$_SESSION['login']."'";
	$result = mysqli_query($con, $sql);
    
		if ($result) {
            $sql5 = "SELECT * FROM users WHERE id='".$_SESSION['login']."'";
            $result5 = mysqli_query($con, $sql5);
    
            if (mysqli_num_rows($result5) === 1) {
                $row = mysqli_fetch_assoc($result5);
                if ($row['email'] === $email) {
                    $_SESSION['id'] = $row['id'];
                    $_SESSION['userid'] = $row['userid'];
                    $_SESSION['name'] = $row['name'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['phoneno'] = $row['phoneno'];
                    date_default_timezone_set('Asia/Kuching');
                    $date = date('H:i:s d-m-Y');
                    $wew=mysqli_query($con, "update report set userid='$userid' where id= '".$_SESSION['login']."'");
                    $up = "update users set lastprofileupdate='$date' where userid = '".$_SESSION['userid']."' ORDER BY userid DESC LIMIT 1";
                    $result6 = mysqli_query($con, $up);
                    header("Location: /aums/users/profile.php?success=Update Successfull");
                    exit();

		        }else{
                header("Location: /aums/users/profile.php?error=unknown error");
                exit();
                }
            }else{
	        header("Location: /aums/users/profile.php?error=unknown error");
	        exit();
            }
        }else{
	    header("Location: /aums/users/profile.php?error=unknown error");
	    exit();
        }
    }
?>

