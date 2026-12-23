<?php 
include __DIR__ . '/../config.php';

date_default_timezone_set('Asia/Kuching');
$date = date('Y-m-d H:i:s');
$log=mysqli_query($con, "UPDATE report SET successdate = '$date' WHERE status = 'fixed' AND successdate = ''  ORDER BY reportid DESC LIMIT 1");

$status=mysqli_query($con, "UPDATE report SET status = 'not processed yet' WHERE status = ''");

$A=mysqli_query($con, "UPDATE status SET totals = (SELECT COUNT(status) FROM report WHERE status = 'not processed yet') WHERE id = '1'");
$B=mysqli_query($con, "UPDATE status SET totals = (SELECT COUNT(status) FROM report WHERE status = 'being processed') WHERE id = '2'");
$C=mysqli_query($con, "UPDATE status SET totals = (SELECT COUNT(status) FROM report WHERE status = 'fixed') WHERE id = '3'");
$D=mysqli_query($con, "UPDATE status SET totals = (SELECT COUNT(status) FROM report WHERE status = 'cancelled') WHERE id = '4'");

?>