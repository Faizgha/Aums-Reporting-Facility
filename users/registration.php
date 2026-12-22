<?php
session_start();
require_once __DIR__ . '/../lib/validation.php';
$old = take_old_input();
?>
<!DOCTYPE html>
<html>
  <head>
    <title>
      UMS | User Registration
    </title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="register.css">
    </head>

    <body class="cr03-form">  
    <div class="top">
        <div class="logo">
          <a href="/aums/home.php"><img src="/aums/img/ums.png" width="60px"></a>
          <h1 style="margin-left:1rem;"><span style="color:rgb(255,80,80);">A</span>UMS REPORTING MANAGEMENT SYSTEM</h1>
        </div>
        <span class="icon-close">
          <a href="/aums/home.php"><i class="fa-solid fa-xmark"></i></a>
        </span>
      </div>

      <div class="wrapper">
      <div class="register-box">
        <h2>REGISTRATION</h2>
          <form action="/aums/users/registration-check.php" method="post">
            <?php if (isset($_GET['error'])) { ?>
     		      <p class="error" style="text-align:center;color:rgb(255,80,80);font-weight:600;"><?php echo htmlspecialchars($_GET['error']); ?></p>
     	      <?php } ?>

            <div class="input-box">
              <label>FULL NAME</label>
              <input type="text" name="name" required minlength="2" maxlength="100"
                      value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>">
              <span class="icon">
                <i class="fa-solid fa-user"></i>
              </span>
            </div>

            <div class="input-box">
            <label>EMAIL</label>
            <input type="email" name="email" required maxlength="100"
                      value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
              <span class="icon">
                <i class="fa-solid fa-envelope"></i>
              </span> 
            </div>

            <div class="input-box">
            <label>PHONE NUMBER</label>
            <input type="tel" name="phoneno" required maxlength="15" pattern="\+?[0-9][0-9 \-]{7,13}[0-9]" title="9 to 12 digits, for example 012-345 6789"
                      value="<?php echo htmlspecialchars($old['phoneno'] ?? ''); ?>">
              <span class="icon">
                <i class="fa-solid fa-phone"></i>
              </span>
            </div>

            <div class="input-box">
            <label>PASSWORD</label>
            <input type="password" name="password" required minlength="8" maxlength="64" data-password autocomplete="new-password" pattern="(?=.*[A-Za-z])(?=.*[0-9]).*" title="8 to 64 characters with letters and numbers">
              <span class="icon">
                <i class="fa-solid fa-lock"></i>
              </span>
            </div>

            <div class="input-box">
            <label>CONFIRM PASSWORD</label>
            <input type="password" name="confirmpassword" required minlength="8" maxlength="64" data-confirm autocomplete="new-password">
              <span class="icon">
                <i class="fa-solid fa-lock"></i>
              </span>
            </div>
            <div class="register-btn">
              <button type="submit" class="btn">REGISTER</button>
            </div>
            <div class="register">
              <p>Already have an account? <a href="/aums/users/login.php" class="register-link">Login</a></p>
            </div>
          </form>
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
  height: 100vh;
  width: 100%;
  background: white;
  padding-top: 2rem;
  background: aliceblue;
  background-size: cover;
}
body .top{
  display: flex;
  justify-content: space-between;
  align-items: center;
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
  color: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  text-decoration: none;
}
.icon-close a:active{
  scale: 0.9;
}

.wrapper{
  width: 100%;
  height: 58rem;
  display: flex;
  justify-content: center;
  align-items: center;
}
.wrapper .register-box{
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background: white;
  backdrop-filter: blur(5px);
  border-top: 2px solid lightskyblue;
  border-right: 2px solid lightskyblue;
  border-left: 2px solid lightskyblue;
  border-bottom: 5px solid lightskyblue;
  border-radius: 20px;
  width: 450px;
  height: 700px;
}
.wrapper .register-box.active{
  display: none;
}
.register-box h2{
  margin-bottom: 1.5rem;
  font-size: 1.8rem;
}
.register-box .input-box{
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 15px 0;
  width: 350px;
}
.register-box .input-box label{
  font-size: 1.1rem;
  font-weight: bold;
}
.register-box .input-box input{
  border: 2px solid lightskyblue;
  border-radius: 5px;
  background: rgba(255, 255, 255, 0.5);
  height: 40px;
  font-size: 1.1rem;
  font-weight: 600;
  padding-left:0.5rem;
}
.register-box .input-box .icon{
  position: absolute;
  transform: translatex(315px);
  display: flex;
  padding-top: 23px;
  align-items: center;
  font-size: 1.5rem;
}
.register-btn{
  padding-top: 1.5rem;
}
.register-box .btn{
  width: 100%;
  height: 3rem;
  border-radius: 10px;
  border: 2px solid black;
  font-size: 1.2rem;
  font-weight: bold;
  font-family: tahoma;
  letter-spacing: 2px;
  transition: transform .4s;
}
.register-box .btn:hover{
  background: lightskyblue;
  border: 2px solid transparent;
  color:white;
}
.register-box .btn:active{
  transform: scale(0.95);
}
.register{
  display: flex;
  justify-content: center;
  margin-top: 1.5rem;
}
.register-link{
  color:black;
}
</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
<script src="/aums/js/form-validation.js"></script>
</html>