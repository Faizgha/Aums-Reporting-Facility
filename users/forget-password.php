<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Forget Password
        </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" type="text/css" href="/aums/users/login.css">
    </head>

    <body class="cr03-form">
      <div class="top">
        <div class="logo">
          <a href="/aums/users/login.php"><i class="fa-solid fa-arrow-left" style="font-size:50px;color:rgba(0,0,0,0.6);"></i></a>
        </div>
      </div>
      <div class="wrap">
        <div class="wrapper">
          <div class="login-box">
            <h2>Forget Password</h2>
              <form action="/aums/users/forget-password-check.php" method="post">

                <?php if (isset($_GET['error'])) { ?>
     		          <p class="error" style="color:rgb(255,80,80);text-align:center;font-weight:600;"><?php echo htmlspecialchars($_GET['error']); ?></p>
     	          <?php } ?>

                <div class="input-box">
                  <label>EMAIL</label><br>
                  <input type="email" name="email" required maxlength="100"> 
                </div>

                <div class="input-box">
                  <label>NEW PASSWORD</label><br>
                  <input type="password" name="newpassword" required minlength="8" maxlength="64" data-password autocomplete="new-password" pattern="(?=.*[A-Za-z])(?=.*[0-9]).*" title="8 to 64 characters with letters and numbers">
                </div>

                <div class="input-box">
                  <label>CONFIRM PASSWORD</label><br>
                  <input type="password" name="confirmpassword" required minlength="8" maxlength="64" data-confirm autocomplete="new-password">
                </div>

                <button type="submit" class="btn">SUBMIT</button>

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
.top .logo{
  margin-left: 4.5rem;
  margin-top: 0.5rem;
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
  height: 500px;
}
.wrapper .login-box.active{
  display: none;
}
.login-box h2{
  margin-bottom: 2rem;
  font-size: 2rem;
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
.login-box .btn{
  width: 100%;
  height: 3rem;
  margin-top:1rem;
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
</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
<script src="/aums/js/form-validation.js"></script>
</html>