<?php 
session_start();
include __DIR__ . '/../config.php';

if (isset($_POST['submit']) && isset($_SESSION['reportid'])) {

    $status = $_POST['status'];

	$sql = "update report set status='$status' WHERE reportid = '".$_SESSION['reportid']."'";
	$result = mysqli_query($con, $sql);

		if ($result) {
            header("Location: /aums/admin/manage-report.php");
            exit();
        }else{
	    header("Location: /aums/admin/manage-report.php?error=unknown error");
	    exit();
        }
    }
?>