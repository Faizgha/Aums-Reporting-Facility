<?php 
session_start();
include __DIR__ . '/../config.php';

if (isset($_SESSION['login']) && isset($_SESSION['name']) && isset($_SESSION['email']) && isset($_SESSION['phoneno']) && isset($_SESSION['userimage'])) {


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
        <li class="profile-l"><a href="#">Profile</a></li>
        <li class="report-l"><a href="/aums/users/recent-report.php">Report</a></li>
      </div>  
    </div>
    <div class="reporting-box">
        <h2>USER INFORMATION</h2>
        <div class="all-info">
          <div class="pro-info">
            <?php if (isset($_GET['error'])) { ?>
     		    <p class="error"><?php echo $_GET['error']; ?></p>
     	    <?php } ?>

            <?php if (isset($_GET['success'])) { ?>
     		    <p class="success"><?php echo $_GET['success']; ?></p>
     	    <?php } ?>

            <div class="profile">
              <i class="fa-solid fa-user"></i>
            </div>

            <div class="input">
            <div class="input-box">
            <?php if (isset($_SESSION['userid'])) { ?>
                <input disabled type="text" name="userid" value="<?php echo $_SESSION['userid']; ?>">
                <?php } ?>
                <label>User ID</label>
            </div>

            <div class="input-box">
            <?php if (isset($_SESSION['name'])) { ?>
                <input disabled type="text" name="name" value="<?php echo $_SESSION['name']; ?>">
                <?php } ?>
              <label>Name</label>
            </div>

            <div class="input-box">
            <?php if (isset($_SESSION['email'])) { ?>
                <input disabled type="text" name="email" value="<?php echo $_SESSION['email']; ?>">
                <?php } ?>
                <label>Email</label>
            </div>

            <div class="input-box">
            <?php if (isset($_SESSION['phoneno'])) { ?>
                <input disabled type="text" name="phoneno" value="<?php echo $_SESSION['phoneno']; ?>">
                <?php } ?>
                <label>Phone Number</label>
            </div>
            </div>
            <div class="btn">
              <a href="/aums/users/change-password.php">Change Password</a>
              <a href="/aums/users/profile-update.php">Update Profile</a>
            </div>
          </div>
          <div class="side">
            <div class="prev-rep">
              <div style="align-items:center;display:flex;justify-content:space-between;height:3.5rem;width:100%;">
                <h3 style="margin-left:1.5rem;font-size:1.5rem;">Your Recent Reporting</h3>
                <a href="/aums/users/recent-report.php" style="text-decoration:none;color:white;border-radius:3px;margin-right:1.8rem;padding:6px 10px;background:rgb(255,80,80);">Recent Report</a>
              </div>
              <?php
              $img="SELECT * FROM report WHERE id='".$_SESSION['login']."' ORDER BY reportid DESC LIMIT 1";
              $res=mysqli_query($con,$img);
              if(mysqli_num_rows($res)){
                while($images=mysqli_fetch_assoc($res)){ 
              ?>
              <div class="box">
                <div class="image-url">
                  <img src="/aums/report/image/<?=$images['imagereport']?>">
                </div>
                <?php }}?>
                <?php
                $report="SELECT * FROM report WHERE id = '".$_SESSION['login']."' ORDER BY reportid DESC LIMIT 1";
                $report_run=mysqli_query($con,$report);
                if($ror=mysqli_fetch_assoc($report_run)){
                  $reportid=$ror['reportid'];
                  $location=$ror['location'];
                  $building=$ror['building'];
                  $details=$ror['details'];
                  $status=$ror['status'];
                ?>
                <div>
                  <div class="kotak">
                    <div class="inputbox">
                      <label>Report ID</label>
                      <input disabled type="text" value="<?php echo $reportid; ?>" style="margin-right:0.5rem;">
                    </div>
                    <div style="display:flex;">
                      <div class="inputbox">
                        <label>Location</label>
                        <input disabled type="text" value="<?php echo $location; ?>" style="width:8rem;">
                      </div>
                      <div class="inputbox">
                        <label style="margin-left:0.2rem;">Building</label>
                        <input disabled type="text" value="<?php echo $building; ?>" style="width:4rem;">
                      </div>
                    </div>
                    <div class="inputbox">
                      <label>Details</label>
                      <input disabled type="text" value="<?php echo $details; ?>">
                    </div>
                    <div class="inputbox">
                      <label>Status</label>
                      <input disabled type="text" value="<?php echo $status; ?>" style="text-align:center;background:rgb(255,80,80);color:white;">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php }?>
            <div class="status">
              <li></li>
              <li></li>
              <li></li>
            </div>
          </div>
          </div>
          </div>
        </div>
    </div>
    </body>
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
.header{
  width: 100rem;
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
  padding-l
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
.left .report-l{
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
  width: 42rem;
  height: 36rem;
  margin-left: 2rem;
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
  width: 43rem;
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
  overflow:hidden
}
.box{
  width:100%;
  height:12.5rem;
  display:flex;
  justify-content:center;
}
.image-url{
  width:18rem;
  height: 10rem;
}
.image-url img{
  width: 100%;
  height: 100%;
  border: 3px solid lightskyblue;
  border-top-left-radius:5px;
  border-bottom-left-radius:5px;
}
.kotak{
  width:22rem;
  height: 10rem;
  background:aliceblue;
  border-top-right-radius:5px;
  border-bottom-right-radius:5px;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-direction:column;
}
.inputbox{
  margin-top:0.5rem;
  margin-bottom:0.5rem;
}
.inputbox input{
  border:2px solid black;
  padding-left:0.5rem;
  width:15rem;
  height:1.4rem;
  border-radius:2px;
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