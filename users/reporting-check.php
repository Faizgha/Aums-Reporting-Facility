<?php
session_start();
error_reporting(0);
<<<<<<< HEAD
include __DIR__ . '/../config.php';
=======
include "config.php";
require_once __DIR__ . "/../lib/status-history.php";
>>>>>>> origin/main

if(isset($_POST['submit'])) {
    $id=$_SESSION['login'];
    $userid=$_SESSION['userid'];
    $name=$_SESSION['name'];
    $email=$_SESSION['email'];
    $phoneno=$_POST['phoneno'];
    $location=$_POST['location'];
    $building=$_POST['building'];
    $details=$_POST['details'];
    $imagereport=$_FILES["imagereport"]["name"];

    date_default_timezone_set('Asia/Kuching');
    $date = date('Y-m-d H:i:s');

    if(empty($imagereport)) {
        $newImageName = "nodata.png";
        $query=mysqli_query($con, "insert into report(id,userid,name,email,phoneno,location,building,details,imagereport,regdate)values('$id','$userid','$name','$email','$phoneno','$location','$building','$details','$newImageName','$date')");
        if ($query) {
            log_status_change($con, mysqli_insert_id($con), null, 'not processed yet', $userid);
        }
        $sql=mysqli_query($con, "select reportid from report  order by reportid desc limit 1");
        while($row=mysqli_fetch_array($sql))
        {
        $cmpn=$row['reportid'];
        }
        $complainno=$cmpn;
    header("Location: /aums/users/success-reporting.php?success=YOUR REPORTING HAS BEEN SUCCESSFULLY FILLED AND YOUR REPORT ID IS <div style='text-decoration:underline;font-size:2rem;font-weight:600;'>$complainno</div>");
    exit();
    }else{

    $validImageExtension = ['jpg', 'jpeg', 'png'];
    $imageExtension = explode('.', $imagereport);
    $imageExtension = strtolower(end($imageExtension));
    $newImageName = $name. " " . date("d.m.Y") . " - " . date("h.i A").'.' . $imageExtension;
    
    move_uploaded_file($_FILES["imagereport"]["tmp_name"],"/xampp/htdocs/aums/report/image/".$newImageName);
    $query=mysqli_query($con, "insert into report(id,userid,name,email,phoneno,location,building,details,imagereport,regdate)values('$id','$userid','$name','$email','$phoneno','$location','$building','$details','$newImageName','$date')");
    if ($query) {
        log_status_change($con, mysqli_insert_id($con), null, 'not processed yet', $userid);
    }

    $sql=mysqli_query($con, "select reportid from report  order by reportid desc limit 1");
    while($row=mysqli_fetch_array($sql))
    {
    $cmpn=$row['reportid'];
    }
    $complainno=$cmpn;
        header("Location: /aums/users/success-reporting.php?success=YOUR REPORTING HAS BEEN SUCCESSFULLY FILLED AND YOUR REPORT ID IS <div style='text-decoration:underline;font-size:2rem;font-weight:600;'>$complainno</div>");
        exit();
}
}
?>