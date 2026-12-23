<?php
include __DIR__ . '/../config.php';
if(isset($_GET['delete'])){
    $reportid=$_GET['delete'];

    $sql="DELETE FROM report WHERE reportid = $reportid";
    $result=mysqli_query($con,$sql);
    if($result){
        header("Location: /aums/users/recent-report.php");
    }
}else{
    header("Location: /aums/users/recent-report.php");
}?>