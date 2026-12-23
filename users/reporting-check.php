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
    require_once __DIR__ . '/../lib/validation.php';
    if (!isset($_SESSION['login'])) {
        header("Location: /aums/users/login.php?error=PLEASE LOGIN FIRST");
        exit();
    }
    $id=$_SESSION['login'];
    $userid=$_SESSION['userid'];
    $name=$_SESSION['name'];
    $email=$_SESSION['email'];
    $phoneno=post_text('phoneno');
    $location=post_text('location');
    $building=post_text('building');
    $details=post_text('details');
    $image=$_FILES['imagereport'] ?? null;

    // CR-03: stop here if any value or the photo is not valid
    $error = check_phone($phoneno)
        ?? check_report_fields($location, $building, $details)
        ?? check_image($image);
    if ($error !== null) {
        back_with_error('/aums/users/reporting.php', $error,
            ['phoneno' => $phoneno, 'location' => $location, 'building' => $building, 'details' => $details]);
    }
    $imagereport = $image['name'];

    // CR-03: make the text safe for the pages (HTML) and for the query (SQL)
    $name = mysqli_real_escape_string($con, $name);
    $email = mysqli_real_escape_string($con, $email);
    $location = mysqli_real_escape_string($con, clean_text($location));
    $details = mysqli_real_escape_string($con, clean_text($details));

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

    $newImageName = save_image($image);
    if ($newImageName === null) {
        back_with_error('/aums/users/reporting.php', 'THE IMAGE COULD NOT BE SAVED, PLEASE TRY AGAIN',
            ['phoneno' => $phoneno, 'location' => post_text('location'), 'building' => $building, 'details' => post_text('details')]);
    }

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

// CR-03: PHP drops the whole form when the upload is larger than post_max_size
header("Location: /aums/users/reporting.php?error=THE FORM WAS EMPTY OR THE IMAGE WAS TOO LARGE");
exit();
?>