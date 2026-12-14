<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>AUMS Reporting Management System</title>

</head>

<body>
<div class="fbody">
  <main>
    <section id="home"></section>
  </main>

  <header class="header">
    <div class="navbar">
      <div class="logo">
        <a href="/aums/home.php"><img src="/aums/img/umswhitelogo.png" width="180px"></a>
      </div>
      <ul class="links">
        <li><a href="#">Home</a></li>
        <li><a href="information.php">Information</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
      <div class="relog">
      <a href="reporting.php" class="report-btn" style="margin-top:0.4rem;font-size:16px;padding:8px 16px;background:rgb(255,80,80);border-radius:5px;">MAKE REPORT</a>
      <h4>Don't have an account? <a href="/aums/users/registration.php" class="register-btn">Register</a></h4>
      <a href="/aums/users/login.php" class="login-btn">Login</a>
      </div>
      <div class="toggle-btn">
        <i class="fa-solid fa-bars"></i>
      </div>
    </div>
    <div class="dropdown-menu active">
      <li><a href="#home">Home</a></li>
      <li><a href="#service">Information</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="/aums/users/login.php" class="login-btn">Login</a></li>
    </div>
  </header>

  <div class="home">
    <h1>AUMS REPORTING MANAGEMENT SYSTEM</h1>
  </div>
</div>
</body>
<style>
*{
    margin: 0%;
    padding: 0%;
    box-sizing: border-box;
    font-family: 'Open Sans' , sans-serif;
}
body{
    height: 100%;
    width: 100%;
    background-color: rgba(255, 255, 255, 0.8);
}
.fbody{
    height: 100vh;
    width: 100%;
    background-image: url(/aums/img/back.jpg);
    background-size: cover;
    background-position: center;
    background-color: rgba(255, 255, 255, 0.8);
}


/* HEADER */

header{
    border-bottom: 3px solid rgba(255, 255, 255, 0.2);
    background-color: rgba(0, 0, 0, 0.2);
    padding: 10px;
    position: fixed;
    width: 100%;
}
.sticky{
    padding: 0px;
    background-color: rgba(0, 0, 0, 0.5);
    border-bottom: none;
}
.navbar{
    width: 100%;
    height: 80px;
    max-width: 1600px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.navbar .links{
    display: flex;
    gap: 2rem;
    list-style: none;
}
.navbar .links a{
    font-size: 25px;
    font-weight: bold;
    text-decoration: none;
    color: white;
}
.report-btn{
    margin-top:0.4rem;
    font-size:16px;
    padding:8px 16px;
    background:rgb(255,80,80);
    border-radius:5px;
    border:2px solid transparent;
    text-decoration:none;
    color:white;
    font-weight:600;
    transition: transform .3s;
}
.report-btn:hover{
    border:2px solid white;
    transform: scale(1.05);
}
.navbar .links a:hover{
    color: black;
}
.report-btn:hover{
    color:white;
    border:2px solid white;
}
.navbar .links li:active{
    transform:scale(0.9);
    transition: transform .1s;
}
.navbar .relog{
    display: flex;
    gap: 1rem;
    align-items: center;
}
.relog h4{
    color: white;
    display: flex;
    gap: 5px;
    padding-top: 10px;
}
.profile{
    color: white;
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 12px;
}
.logout a{
    border-bottom: 2px solid white;
    transition: transform .4s;
    color: white;
    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
}
h4{
    font-size: 15px;
}
.navbar .relog .register-btn{
    transition: transform .4s;
    background: transparent;
    color: white;
    border: transparent;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}
.navbar .relog .register-btn:hover{
    transform: scale(1.05);
    color: white;
    text-decoration: underline;
}
.navbar .relog .login-btn{
    background-color: lightgray;
    color:white;
    border: 2px solid white;
    font-weight: bold;
    font-size: 25px;
    text-decoration: none;
    padding: 10px 25px;
    border-radius: 30px;
    transition: transform .4s;
    cursor: pointer;
}
.navbar .relog .login-btn:hover{
    transform: scale(1.1);
    background-color: rgb(255, 80, 80);
    color: white;
}
.navbar .relog .login-btn:active{
    transform: scale(1);
    transition: transform .1s;
}
.toggle-btn{
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    display: none;
}

/* HOME */
.home{
    position: relative;
    top: 6rem;
    height: 90%;
    width: 100%;
    display: flex;
    flex-direction: column;
    text-align: center;
    color: white;
}
.home h1{
    font-size: 3.5rem;
    margin-top: 2rem;
    position: static;
    letter-spacing: 2px;
}
.homebox{
    padding-top: 15rem;
    padding-left: 45rem;
}
.homebox img{
    width: 50%;
}
.home-report{
    border-radius: 20px;
    padding: 10px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.home-report .h3{
    font-size: 2rem;
    padding-bottom: 2rem;
}
.home-report .h3 h3{
    font-family: tahoma;
}
.home-report a{
    font-size: 1.5rem;
    font-weight: bold;
    background: rgba(255, 80, 80);
    padding: 10px 25px;
    text-decoration: none;
    border-radius: 5px;
    color: white;
    border: 2px solid transparent;
    transition: transform .1s;
    font-family: tahoma;
}
.home-report a:hover{
    border: 2px solid white;
}
.home-report a:active{
    transform: scale(0.95);
}

/* DROPDOWN-MENU */

.dropdown-menu{
    display: none;
    position: absolute;
    right: 2rem;
    top: 100px;
    height: 0;
    width: 300px;
    background: rgb(170, 170, 170, 0.2);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    overflow: hidden;
    transition: height 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.dropdown-menu.active{
    top: 80px;
    transition: .3s;
} 
.dropdown-menu.open{
    height: 320px;
    border: 2px solid white;
}
.dropdown-menu li{
    padding: 10px;
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: center;
}
.dropdown-menu li a{
    color: white;
    text-decoration: none;
    font-size: 20px;
    font-weight: bold;
    border: 0px solid transparent;
    background-color: transparent;
    border-radius: 20px;
    width: 100%;
    display: flex;
    justify-content: center;
    padding: 10px 25px;
}
.dropdown-menu li a:hover{
    color: black;
    border: 0px solid transparent;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}
.dropdown-menu .login-btn{
    width: 100%;
    display: flex;
    justify-content: center;
    background-color: lightgray;
    color:white;
    border: 2px solid transparent;
    font-weight: bold;
    font-size: 20px;
    text-decoration: none;
    padding: 10px 25px;
    border-radius: 20px;
    transition: transform .4s;
}
.dropdown-menu .login-btn:hover{
    background-color: rgb(255, 80, 80);
    border: 2px solid white;
    color: white;
}
.dropdown-menu .login-btn:active{
    transform: scale(0.95);
    transition: transform .1s;
}
.dropdown-menu .profile-btn{
    width: 100%;
    display: flex;
    justify-content: center;
    background-color: lightgray;
    color:white;
    border: 2px solid transparent;
    font-weight: bold;
    font-size: 20px;
    text-decoration: none;
    padding: 10px 25px;
    border-radius: 20px;
    transition: transform .4s;
}
.dropdown-menu .profile-btn:hover{
    background-color: rgb(255, 80, 80);
    border: 2px solid white;
    color: white;
}
.dropdown-menu .profile-btn:active{
    transform: scale(0.95);
    transition: transform .1s;
}
.dropdown-menu .logout-btn:hover{
    text-decoration: underline;
    background: transparent;
    color: white;
}

/* CONTACT SECTION */

.lbody{
    height: 10rem;
    width: 100%;
    background: lightskyblue;
}
.contact-top{
    color: white;
    width: 100%;
    height: 10rem;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}
.contact-top li a{
    color:white;
    padding:10px 20px;
    font-size:1.5rem;
}

/* RESPONSIVE DESIGN */

@media(max-width: 1200px){
    .navbar .relog h4{
        display: none;
    }
    .profile h2,
    .profile p{
        display: none;
    }
    
}

@media(max-width: 890px){
    .navbar .links,
    .navbar .relog{
        display: none;
    }

    .navbar .toggle-btn{
        display: block;
    }
    .dropdown-menu{
        display: block;
    }
    .home h1{
        font-size: 2.2rem;
        margin-bottom: 1.5rem;
    }
    .profile{
        display: none;
    }
}

@media(max-width:600px){
    .navbar .logo{
        margin: auto;
    }
    .dropdown-menu{
        left: 0;
        right: 0;
        border-radius: 0;
        width: unset;
    }
    .dropdown-menu.open{
        border: 2px solid transparent;
        border-top: 3px solid white;
    }
    .home h1{
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
    }
}
</style>
</html>