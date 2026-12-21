<?php 
include __DIR__ . '/../config.php';

$bj=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '1') WHERE id = '1'");
$b1=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '1') WHERE id = '1'");

$bf=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '2') WHERE id = '2'");
$b2=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '2') WHERE id = '2'");

$bm=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '3') WHERE id = '3'");
$b3=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '3') WHERE id = '3'");

$ba=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '4') WHERE id = '4'");
$b4=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '4') WHERE id = '4'");

$bmy=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '5') WHERE id = '5'");
$b5=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '5') WHERE id = '5'");

$bj=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '6') WHERE id = '6'");
$b6=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '6') WHERE id = '6'");

$bjy=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '7') WHERE id = '7'");
$b7=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '7') WHERE id = '7'");

$bau=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '8') WHERE id = '8'");
$b8=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '8') WHERE id = '8'");

$bs=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '9') WHERE id = '9'");
$b9=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '9') WHERE id = '9'");

$bo=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '10') WHERE id = '10'");
$b10=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '10') WHERE id = '10'");

$bn=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '11') WHERE id = '11'");
$b11=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '11') WHERE id = '11'");

$bd=mysqli_query($con, "UPDATE linechart SET report = (SELECT COUNT(MONTH(regdate)) FROM report WHERE MONTH(regdate) = '12') WHERE id = '12'");
$b12=mysqli_query($con, "UPDATE linechart SET fixed = (SELECT COUNT(MONTH(successdate)) FROM report WHERE MONTH(successdate) = '12') WHERE id = '12'");
?>