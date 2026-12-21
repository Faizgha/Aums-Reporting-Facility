<?php 
session_start();
include __DIR__ . '/../config.php';

if (isset($_SESSION['login']) && isset($_SESSION['userid']) && isset($_SESSION['name']) && isset($_SESSION['email']) && isset($_SESSION['phoneno'])) {


}?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Profile Update
        </title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body>
    <div class="profile-box">
      <div class="header">
        <div class="logo">
          <a href="/aums/users/profile.php"><i class="fa-solid fa-arrow-left"></i></a>
        </div>
        <div class="log-icon">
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
        <h2>UPDATE INFOMATION</h2>
        <div class="all-info">
          <form action="/aums/users/profile-update-check.php" method="post">
          <div class="pro-info">  

            <?php if (isset($_GET['error'])) { ?>
     		      <p class="error"><?php echo $_GET['error']; ?></p>
     	      <?php } ?>

            <div class="profile">
              <i class="fa-solid fa-user"></i>
            </div>

            <div class="input">
            <div class="input-box">
            <?php if (isset($_SESSION['userid'])) { ?>
                <input type="text" 
                      name="userid" 
                      value="<?php echo $_SESSION['userid']; ?>" required>
              <?php } ?>
              <label>User ID</label>
            </div>

            <div class="input-box">
            <?php if (isset($_SESSION['name'])) { ?>
                <input type="text" 
                      name="name" 
                      value="<?php echo $_SESSION['name']; ?>" required>
              <?php }else{ ?>
                <input type="text" 
                      name="name" 
                      required>
              <?php }?>
              <label>Name</label>
            </div>

            <div class="input-box">
            <?php if (isset($_SESSION['email'])) { ?>
                <input type="text" 
                      name="email" 
                      value="<?php echo $_SESSION['email']; ?>" required>
              <?php }else{ ?>
                <input type="text" 
                      name="email" 
                      required>
              <?php }?>
              <label>Email</label>
            </div>

            <div class="input-box">
            <?php if (isset($_SESSION['phoneno'])) { ?>
                <input type="text" 
                      name="phoneno" 
                      value="<?php echo $_SESSION['phoneno']; ?>" required>
              <?php }else{ ?>
                <input type="text" 
                      name="phoneno" 
                      required>
              <?php }?>
              <label>Phone Number</label>
            </div>
            </div>
            <div class="btn">
              <button type="submit" name="submit">Update</button>
            </div>
            </div>
            </form>
            <div class="side">
            <div class="prev-rep">
            </div>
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
  padding-left: 4rem;
  padding-right: 38rem;
  width: 100%;
  height: 100%;
}
.logo i{
  font-size: 30px;
  color: gray;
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
  padding-left: 48rem;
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
  display: none;
  font-size: 1.2rem;
  text-align: center;
}
.pro-box{
  height: 50px;
  width: 70px;
  margin-top: 40px;
  display: none;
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
  margin-top: 8.5rem;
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
  display: none;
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
  margin-top: 3.5rem;
  margin-left: 30rem;
}
.btn button{
  text-decoration: none;
  color: white;
  background: lightskyblue;
  padding: 10px 20px;
  border-radius: 5px;
  border: none;
  font-size: 1rem;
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
</html>