<?php 
session_start();
include __DIR__ . '/../config.php';

if (isset($_SESSION['login']) && isset($_SESSION['userid']) && isset($_SESSION['name']) && isset($_SESSION['email']) && isset($_SESSION['phoneno'])) {


}?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Profile
        </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body class="cr03-account">
    <div class="profile-box">
      <div class="header">
        <div class="log-icon">
          <button type="submit"><a href="/aums/users/logout.php">Logout</a></button>
          <div class="icon-close">
            <a href="/aums/frontpage.php"><i class="fa-solid fa-xmark"></i></a>
          </div>
        </div>
      </div>
    <div class="wrapper">
        <div class="left">
        <div class="pro-box">
        <i class="fa-solid fa-user"></i>
        </div>
        <br>
        <p>Welcome<br><?php echo $_SESSION['name']; ?></p>
        <br>
        <div class="li">
            <li class="profile-l"><a href="/aums/users/profile.php">Profile</a></li>
            <li class="report-l"><a href="#">Report</a></li>
        </div>  
        </div>
        <div class="reporting-box">
        <h2>YOUR RECENT REPORT</h2>
            <div class="all-info">
            <div class="pro-info">
                <?php if (isset($_GET['error'])) { ?>
     		        <p class="error"><?php echo $_GET['error']; ?></p>
     	        <?php } ?>

                <?php if (isset($_GET['success'])) { ?>
     		        <p class="success"><?php echo $_GET['success']; ?></p>
     	        <?php } ?>

                <table>
        <thead>
            <tr>
                <th style="width:6rem;">Report ID</th> 
                <th style="width:10rem;">Location</th>
                <th style="width:5rem;">Building</th>
                <th style="width:15rem;">Image</th>
                <th style="width:15rem;">Details</th>
                <th style="width:10rem;">Status</th>
                <th style="width:20rem;"></th>
            </tr>
        </thead>
        <tbody>
        <?php
        $his="SELECT * FROM report WHERE id = '".$_SESSION['login']."' ORDER BY reportid DESC";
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
        ?>          
          <tr>
          <td style="font-weight:600;"><?php echo $reportid; ?></td> 
          <td><?php echo $location; ?></td>
          <td><?php echo $building; ?></td>
          <td><img src="/aums/report/image/<?php echo $image; ?>" style="width:12rem;height:7rem"></td>
          <td><?php echo $details; ?></td>
          <td style="text-decoration:underline;"><?php echo $status; ?></td>
          <td>
          <?php
          if ($status == 'not processed yet') {
            echo '<button class="button"><a href="/aums/users/update-report.php?update='.$reportid.'" style="background:lightskyblue;">Update</a></button>';
            echo '<button class="button"><a href="/aums/users/delete-report.php?delete='.$reportid.'">Delete</a></button>';
          } else {
            echo '<button class="button" disabled><a href="#" style="background:rgba(135,206,250,0.6);">Update</a></button>';
            echo '<button class="button" disabled><a href="#" style="background:rgba(255,80,80,0.6);">Delete</a></button>';
          }
          echo '<button class="button"><a href="/aums/users/status-history.php?reportid='.$reportid.'" style="background:#4caf7d;">History</a></button>';
          ?>
          </td>
          </tr>
        <?php }
}?>
        </tbody>
    </table> 

            </div>
            </div>
        </div>
    </div>
    </div>
</body>
<script>
const button = document.getElementById('button');
const status = document.getElementById('$status');

status.addEventListener("click")
</script>
<style>
*{
  padding: 0;
  margin: 0;
  box-sizing: border-box;
}  
body{
  width: 100%;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}
table{
    margin-top: 3rem;
    margin-bottom:3rem;
    height:12rem;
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
.button{
    border:none;
}
.button a{
    text-decoration:none;
    background: rgb(255,80,80);
    color: white;
    font-size:1.2rem;
    border-radius:5px;
    padding:5px 15px;
}
.header{
  width: 100%;
  height: 3rem;
  background: white;
  border-top-left-radius: 20px;
  border-top-right-radius: 20px;
  display: flex;
  border: 2px solid lightskyblue;
}
.header .logo{
  display: flex;
  align-items: center;
  padding-left: 2.9rem;
  padding-right: 38rem;
  width: 100%;
  height: 100%;
}
.header .logo h2 span{
  color: red;
}
.header .ums{
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  height: 100%;
}
.header .log-icon a{
  color: white;
  text-decoration:none;
}
.header .log-icon button{
  border: none;
  border-radius: 20px;
  background: rgba(255, 80, 80);
  padding: 8px 20px;
  cursor: pointer;
  font-weight: 600;
  color: white;
}
.header .log-icon{
  display: flex;
  align-items: center;
  padding-left: 87.6rem;
  gap: 2rem;
  width: 100%;
  height: 100%;
}
.image{
  width: 100%;
  height: 100%;
  border-radius: 100px;
}
.img{
  width: 100%;
  height: 100%;
  border-radius: 100px;
  border:1px solid white;
}
.header .log-icon .icon-close a{
  font-size: 35px;
  height: 3rem;
  width: 5rem;
  border: 2px solid lightskyblue;
  border-top-right-radius: 20px;
  border-bottom-left-radius: 20px;
  color: gray;
  background: white;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  text-decoration: none;
}
.header .log-icon .icon-close a:hover{
  background: rgb(255, 80 ,80);
  border: none;
  color: white;
  border-top-right-radius: 20px;
  border-bottom-left-radius: 20px;
}
.profile-box{
  width: 100rem;
  height: 45rem;
  background: aliceblue;
  display: flex;
  flex-direction: column;
  border-radius: 20px;
}
.left{
  display: flex;
  align-items: center;
  flex-direction: column;
  height: 42rem;
  width: 10rem;
  background: white;
  border: 2px solid lightskyblue;
  border-top:none;
  border-bottom-left-radius: 20px;
}
.left p{
  font-size: 1.2rem;
  text-align: center;
}
.pro-box{
  height: 50px;
  width: 70px;
  margin-top: 40px;
  display: flex;
  justify-content: center;
  background: white;
  border-top-right-radius: 5px;
  border-top-left-radius: 5px;
  box-shadow: 0px 0px 2px 2px;
}
.pro-box i{
  font-size: 3.5rem;
  transform: translateY(-15px);
  color: black;
  background: white;
  animation-name: fade;
  animation-duration: 4s;
  animation-iteration-count: infinite;
}
@keyframes fade{
  0% {transform: translateY(-15px);}
  50% {  transform: translateY(-25px);}
  100% {  transform: translateY(-15px);}
}
.left .li{
  display: flex;
  text-align: center;
  align-items: center;
  flex-direction: column;
}
.left li{
  width: 10.5rem;
  height: 3rem;
  background: aliceblue;
  border-left: 2px solid dodgerblue;
  border-top: 2px solid dodgerblue;
  border-bottom: 2px solid dodgerblue;
  list-style: none;
  display: flex;
  align-items: center;
  justify-content: center;
}
.left .profile-l{
  border: 2px solid transparent;
  background: transparent;
}
.left li a{
  padding: 4px 50px;
  text-decoration: none;
  font-size: 1.2rem;
  color: black;
  font-weight: 400;
}

.wrapper{
  display: flex;
  justify-content: center;
  align-items: center;
}
.reporting-box{
  width: 90rem;
  height: 42rem;
  background: aliceblue;
  display: flex;
  flex-direction: column;
  border-bottom-right-radius: 20px;
  border-bottom: 2px solid lightskyblue;
  border-right: 2px solid lightskyblue;
}
.all-info{
  display: flex;
  justify-content: space-between;
}
.reporting-box h2{
  width: 100%;
  height: 4rem;
  align-items: center;
  margin-left: 3rem;
  display: flex;
}
.pro-info{
  background: white;
  width: 85rem;
  height: 36rem;
  margin-left: 2rem;
  overflow:auto;
  display: flex;
  align-items: center;
  flex-direction: column;
  border-bottom: 3px solid dodgerblue;
  border-radius: 10px;
}
.profile{
  width: 140px;
  height: 100px;
  background: white;
  display: flex;
  border-top-right-radius: 10px;
  border-top-left-radius: 10px;
  box-shadow: 0px 0px 2px 2px;
  justify-content: center;
  margin-top: 5rem;
}
.profile i{
  font-size: 8rem;
  transform: translateY(-40px);
  background: white;
}
.input-box{
  margin-top: 2rem;
}
.input-box input{
  width: 25rem;
  height: 2.2rem;
  margin-left: 12rem;
  border: 2px solid;
  font-size: 1rem;
  font-weight: 600;
  padding-left: 1rem;
}
.input-box label{
  font-size: 1.2rem;
  position: absolute;
  transform: translateX(-570px)
}
.btn{
  margin-top: 4rem;
  margin-left: 18rem;
}
.btn a{
  text-decoration: none;
  color: white;
  background: lightskyblue;
  padding: 10px 20px;
  border-radius: 5px;
}

.side{
  width: 42rem;
  height: 36rem;
  margin-right: 2rem;
  display: flex;
  flex-direction: column;
}
.prev-rep{
  background: white;
  width: 100%;
  height: 16rem;
  border-bottom: 3px solid dodgerblue;
  border-radius: 10px;
}
.status{
  display: flex;
  justify-content: space-between;
}
.side li{
  background: transparent;
  height: 12rem;
  width: 12rem;
  display: flex;
  gap: 1rem;
  margin-top: 2rem;
  border-bottom: 3px solid transparent;
  border-radius: 10px;
}

</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
</html>