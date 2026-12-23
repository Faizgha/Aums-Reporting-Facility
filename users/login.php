<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | User Login
        </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body class="cr03-form">
      <div class="top">
        <div class="logo">
          <a href="/aums/home.php"><img src="/aums/img/ums.png" width="60px"></a>
          <h1 style="margin-left:1rem;"><span style="color:rgb(255,80,80);">A</span>UMS REPORTING MANAGEMENT SYSTEM</h1>
        </div>
        <div class="icon-close">
          <a href="/aums/home.php"><i class="fa-solid fa-xmark"></i></a>
        </div>
      </div>
      <div class="wrap">
        <div class="wrapper">
          <div class="login-box">
            <h2>LOGIN</h2>
            <div class="choice">
              <button class="student">STUDENT</button>
              <button class="admin">ADMIN</button>
            </div>
              <form action="/aums/users/login-check.php" method="post">
                <?php if (isset($_GET['error'])) { ?>
     		          <p class="error" style="text-align:center;color:rgb(255,80,80);font-weight:600;"><?php echo $_GET['error']; ?></p>
     	          <?php } ?>
                 <?php if (isset($_GET['success'])) { ?>
     		          <p class="success" style="text-align:center;color:dodgerblue;font-weight:600;"><?php echo $_GET['success']; ?></p>
     	          <?php } ?>

                <div class="input-box">
                  <label>EMAIL</label><br>
                  <input type="email" name="email">
                  <span class="icon">
                    <i class="fa-solid fa-address-card"></i>
                  </span> 
                </div>
                <div class="input-box">
                  <label>PASSWORD</label><br>
                  <input type="password" name="password">
                  <span class="icon">
                    <i class="fa-solid fa-lock"></i>
                  </span>
                </div>
                <div class="remember-forget">
                  <label></label>
                  <a href="/aums/users/forget-password.php">Forget Password?</a>
                </div>
                <button type="submit" name="submit" class="btn">LOGIN</button>
                <div class="login-register">
                  <p>Don't have an account? <a href="/aums/users/registration.php" class="register-link">Register</a></p>
                </div>
              </form>
          </div>

          <div class="admin-box">
            <h2>LOGIN</h2>
            <div class="choice">
              <button class="student">STUDENT</button>
              <button class="admin">ADMIN</button>
            </div>
              <form action="/aums/admin/admin-login-check.php" method="post">
                <?php if (isset($_GET['error'])) { ?>
     		          <p class="error" style="text-align:center;color:rgb(255,80,80);font-weight:600;"><?php echo $_GET['error']; ?></p>
     	          <?php } ?>

                <div class="input-box">
                  <label>ID</label><br>
                  <input type="text" name="userid">
                  <span class="icon">
                    <i class="fa-solid fa-address-card"></i>
                  </span> 
                </div>
                <div class="input-box">
                  <label>PASSWORD</label><br>
                  <input type="password" name="password">
                  <span class="icon">
                    <i class="fa-solid fa-lock"></i>
                  </span>
                </div>
                <div class="remember-forget">
                  <label></label>
                </div>
                <button type="submit" name="admin" class="btn">LOGIN</button>
              </form>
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
.logo{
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

.wrapper{
  width: 100%;
  height: 50rem;
  display: flex;
  justify-content: center;
  align-items: center;
}
.wrapper .login-box{
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background: white;
  border-radius: 20px;
  border-top: 2px solid lightskyblue;
  border-right: 2px solid lightskyblue;
  border-left: 2px solid lightskyblue;
  border-bottom: 5px solid lightskyblue;
  width: 450px;
  height: 600px;
}
.wrapper .login-box.active{
  display: none;
}
.login-box h2{
  margin-bottom: 3rem;
  font-size: 2rem;
}
.login-box .choice{
  display: flex;
  width: 13rem;
  align-items: center;
  justify-content: space-around;
  margin-bottom: 3rem;
  font-size: 1.2rem;
  font-weight: 600;
  background: aliceblue;
  height: 35px;
  border-radius: 10px;
}
.login-box .choice .student{
  width: 110px;
  font-size: 1rem;
  font-weight: 600;
  height: 40px;
  border-radius: 10px;
  background: white;
  border-left: 2px solid dodgerblue;
  border-right: 1px solid dodgerblue;
  border-top: 1px solid dodgerblue;
  border-bottom:3px solid dodgerblue;
  cursor: pointer;
}
.login-box .choice .admin{
  background: transparent;
  border: none;
  font-size: 1rem;
  font-weight: 600;
  width: 110px;
  height: 38px;
  cursor: pointer;
}
.login-box .input-box{
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 10px 0;
  width: 350px;
}
.login-box .input-box label{
  font-size: 1.1rem;
  font-weight: bold;
}
.login-box .input-box input{
  border: 2px solid lightskyblue;
  border-radius: 5px;
  background: rgba(255, 255, 255, 0.5);
  height: 40px;
  font-size: 1.1rem;
  font-weight: 600;
  padding-left:0.5rem;
}
.login-box .input-box .icon{
  position: absolute;
  transform: translatex(315px);
  display: flex;
  padding-top: 42px;
  align-items: center;
  font-size: 1.5rem;
}
.remember-forget{
  display: flex;
  padding-bottom: 2rem;
  justify-content: space-between;
}
.remember-forget a{
  color:black;
}
.login-box .btn{
  width: 100%;
  height: 3rem;
  border-radius: 10px;
  border: 2px solid black;
  font-size: 1.2rem;
  font-weight: bold;
  letter-spacing: 2px;
  transition: transform .4s;
}
.login-box .btn:hover{
  background: rgb(255, 80, 80);
  color:white;
  border: 2px solid transparent;
}
.login-box .btn:active{
  transform: scale(0.95);
}
.login-register{
  display: flex;
  justify-content: center;
  margin-top: 1.5rem;
}
.login-register a{
  color: black;
}


.wrapper .admin-box.active{
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background: white;
  border-top: 2px solid lightskyblue;
  border-right: 2px solid lightskyblue;
  border-left: 2px solid lightskyblue;
  border-bottom: 5px solid lightskyblue;
  border-radius: 20px;
  width: 450px;
  height: 550px;
}
.wrapper .admin-box{
  display: none;
}
.admin-box h2{
  margin-bottom: 3rem;
  font-size: 2rem;
}
.admin-box .choice{
  display: flex;
  width: 13rem;
  align-items: center;
  justify-content: space-around;
  margin-bottom: 3rem;
  font-size: 1.2rem;
  font-weight: 600;
  background: aliceblue;
  height: 35px;
  border-radius: 10px;
}
.admin-box .choice .student{
  background: transparent;
  border: none;
  font-size: 1rem;
  font-weight: 600;
  width: 110px;
  cursor: pointer;
}
.admin-box .choice .admin{
  width: 110px;
  font-size: 1rem;
  font-weight: 600;
  height: 40px;
  border-radius: 10px;
  background: white;
  border-left: 1px solid dodgerblue;
  border-right: 2px solid dodgerblue;
  border-top: 1px solid dodgerblue;
  border-bottom:3px solid dodgerblue;
  cursor: pointer;
}
.admin-box .input-box{
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 10px 0;
  width: 350px;
}
.admin-box .input-box label{
  font-size: 1.1rem;
  font-weight: bold;
}
.admin-box .input-box input{
  border: 2px solid lightskyblue;
  border-radius: 5px;
  background: rgba(255, 255, 255, 0.5);
  height: 40px;
  font-size: 1.1rem;
  font-weight: 600;
  padding-left:0.5rem;
}
.admin-box .input-box .icon{
  position: absolute;
  transform: translatex(315px);
  display: flex;
  padding-top: 42px;
  align-items: center;
  font-size: 1.5rem;
}
.remember-forget{
  display: flex;
  padding-bottom: 2rem;
  justify-content: space-between;
}
.admin-box .btn{
  width: 100%;
  height: 3rem;
  border-radius: 10px;
  border: 2px solid black;
  font-size: 1.2rem;
  font-weight: bold;
  letter-spacing: 2px;
  transition: transform .4s;
}
.admin-box .btn:hover{
  background: rgb(255, 80, 80);
  color:white;
  border: 2px solid transparent;
}
.admin-box .btn:active{
  transform: scale(0.95);
}
</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
<script>
const studentBox = document.querySelector('.wrapper .login-box');
const adminBox = document.querySelector('.wrapper .admin-box');
const admin = document.querySelector('.login-box .choice .admin');
const student2 = document.querySelector('.admin-box .choice .student');

student2.addEventListener('click', ()=> {
    studentBox.classList.remove('active');
    adminBox.classList.remove('active');
});

admin.addEventListener('click', ()=> {
    adminBox.classList.add('active');
    studentBox.classList.add('active');
});

</script>
</html>