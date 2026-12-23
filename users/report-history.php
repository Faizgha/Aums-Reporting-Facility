<?php
session_start();
include __DIR__ . '/../config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>
        AUMS | Report History
    </title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="cr03-history">
    <div class="top">
        <div class="logo">
          <a href="/aums/frontpage.php"><img src="/aums/img/ums.png" width="60px"></a>
          <h1 style="margin-left:1rem;"><span style="color:rgb(255,80,80);">A</span>UMS REPORTING MANAGEMENT SYSTEM</h1>
        </div>
        <span class="icon-close">
          <a href="/aums/users/information.php"><i class="fa-solid fa-xmark"></i></a>
        </span>
    </div>
    <div class="bo">
    <div class="box">
        <?php if (isset($_GET['success'])) { ?>
            <p class="success"><?php echo $_GET['success']; ?></p>
        <?php } ?>   
        <?php if (isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>          
        
    <table>
        <thead>
            <tr>
                <th style="width:6rem;">Report ID</th> 
                <th style="width:10rem;">Name</th>
                <th style="width:10rem;">Location</th>
                <th style="width:5rem;">Building</th>
                <th style="width:15rem;">Image</th>
                <th style="width:15rem;">Details</th>
                <th style="width:10rem;">Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
$his="SELECT * FROM report ORDER BY reportid DESC";
$his_run=mysqli_query($con,$his);
if($his_run){ 
    while($row=mysqli_fetch_assoc($his_run)){
        $reportid=$row['reportid'];
        $name=$row['name'];
        $location=$row['location'];
        $building=$row['building'];
        $image=$row['imagereport'];
        $details=$row['details'];
        $status=$row['status'];
        echo '            
        <tr>
        <td style="font-weight:600;">'.$reportid.'</td> 
        <td>'.$name.'</td>
        <td>'.$location.'</td>
        <td>'.$building.'</td>
        <td><img src="/aums/report/image/'.$image.'" style="width:12rem;height:7rem"></td>
        <td>'.$details.'</td>
        <td style="text-decoration:underline;">'.$status.'</td>
        </tr>';
    }
}
?>
        </tbody>
    </table> 
</div>
</div>
</body>
<style>
*{
  padding:0;
  margin:0;
}
body{
    background:aliceblue;
    width:100%;
    height:100vh;
    overflow:hidden;
}
.top{
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top:2rem;
}
.top .logo{
  margin-left: 4rem;
  display:flex;
  align-items:center;
}
.icon-close{
  margin-right: 3rem;
}
.icon-close a{
  margin-right: 4rem;
  font-size: 50px;
  color: rgba(0,0,0,0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  text-decoration: none;
}
.icon-close a:active{
  scale: 0.9;
}
.bo{
    width:100%;
    height:50rem;
    margin-top:2.5rem;
    display:flex;
    justify-content:center;
}
.box{
    width:80rem;
    border:2px solid lightskyblue;
    background:white;
    border-top-right-radius:10px;
    border-top-left-radius:10px;
    display:flex;
    justify-content:center;
    overflow: auto;
}
table{
    margin-top: 3rem;
    margin-bottom:3rem;
    height:15rem;
    font-family: Arial, Helvetica, sans-serif;
}
table, tr, th, td{
    border: 2px solid black;
    border-collapse: collapse;
    padding: 10px 0px;
}
th, td{
    text-align: center;
    vertical-align: center;
}
th{
    font-size:1.1rem;
}
button{
    border:none;
}
button a{
    text-decoration:none;
    background: rgb(255,80,80);
    color: white;
    font-size:1.2rem;
    border-radius:5px;
    padding:5px 15px;
}
</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
</html>