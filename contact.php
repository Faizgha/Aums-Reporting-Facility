<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>AUMS Reporting Management System</title>
</head>

<body>

<header class="header">
    <div class="navbar">
      <div class="logo">
        <a href="/aums/home.php"><img src="/aums/img/umswhitelogo.png" width="180px"></a>
      </div>
      <ul class="links">
        <li><a href="home.php">Home</a></li>
        <li><a href="information.php">Information</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
      <div class="relog">
      <a href="reporting.php" class="report-btn" style="margin-top:0.4rem;font-size:16px;padding:8px 16px;background:rgb(255,80,80);border-radius:5px;">MAKE REPORT</a>
      <h4>Don't have an account? <a href="/aums/users/registration.php" class="register-btn">Register</a></h4>
      <a href="/aums/users/login.php" class="login-btn">Login</a>
      </div>
</header>
<div class="i">
    <h1>CONTACT</h1>
    <div class="i1"></div>
</div>
<div class="a">
  <h2>CONTACT US</h2>
  <p>Questions, Bug reports, Feedback? -- we're here for it all.</p>
</div>
<div class="b">
  <div class="b1">
    <div class="b2">
      <div class="b3-4"><i class="fa-solid fa-location-dot"></i></div>
      <div class="b3-5"><i class="fa-solid fa-envelope"></i></div>
      <div class="b3-6"><i class="fa-solid fa-phone"></i></div>
    </div>
    <div class="b4 active">
      <div class="b4-1">
        <h2>Our Address :</h2>
        <h4>Preparatory Centre for Science & Technology,<br> Jalan UMS, Universiti Malaysia Sabah 88400,<br> Kota Kinabalu, Sabah, Malaysia</h4>
      </div>
      <p><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3967.72944082555!2d116.11634511037741!3d6.031821526114486!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x323b6b76ac3d4a1b%3A0x19714ee1aaa30ce0!2sPusat%20Persediaan%20Sains%20dan%20Teknologi%2C%20Universiti%20Malaysia%20Sabah.!5e0!3m2!1sms!2smy!4v1685107061842!5m2!1sms!2smy" width="600" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></p>
    </div>
    <div class="b5">
      <div class="b5-1">
        <h2>Email Us :</h2>
        <h4>We want to hear from you. Feel free to email<br> <a href="mailto:pejppst@ums.edu.my">pejppst@ums.edu.my</a> or just speak your mind on the form.</h4>
      </div>
      <form method="post">
      <div class="b5-2">
        <div class="b5-3">
          <label>NAME :</label>
          <input type="text" name="name" placeholder="your name" required>
        </div>
        <div class="b5-3">
          <label>EMAIL :</label>
          <input type="email" name="email" placeholder="your email" required>
        </div>
        <div class="b5-3" style="padding-right:2.4rem;">
          <label style="margin-bottom:5.6rem;">MESSAGE :</label>
          <textarea name="message" rows="5" required></textarea>
        </div>
        <div class="b5-3">
          <button type="submit" name="submit">SUBMIT</button>
        </div>
      </div>
      </form>
    </div>
    <div class="b6">
      <h2>Call Us :</h2>
      <p>+6088-320000 ext 5049/5044/5067<p>
      <h1>or</h1>
      <p>+6088-320049<p>
    </div>
  </div>
</div>
</body>
<script>
const AddressBtn = document.querySelector('.b3-4');
const Address = document.querySelector('.b4');
const EmailBtn = document.querySelector('.b3-5');
const Email = document.querySelector('.b5');
const CallBtn = document.querySelector('.b3-6');
const Call = document.querySelector('.b6');

AddressBtn.addEventListener('click', ()=> {
    Address.classList.add('active');
    Email.classList.remove('active');
    Call.classList.remove('active');
});

EmailBtn.addEventListener('click', ()=> {
    Email.classList.add('active');
    Call.classList.remove('active');
    Address.classList.remove('active');
});

CallBtn.addEventListener('click', ()=> {
    Call.classList.add('active');
    Address.classList.remove('active');
    Email.classList.remove('active');
});
</script>
<?php
include 'config.php';
if(isset($_POST['submit'])){
  $name=$_POST['name'];
  $email=$_POST['email'];
  $message=$_POST['message'];

  $sql="SELECT * FROM contact";
  $result=mysqli_query($con,$sql);
  if($result){
    $contact=mysqli_query($con,"INSERT INTO contact(name,email,message)values('$name','$email','$message')");
  }
}
?>
<style>
*{
  margin: 0%;
  padding: 0%;
  box-sizing: border-box;
  font-family: 'Open Sans' , sans-serif;
}
body{
  height: 100vh;
  width: 100%;
  background-color: aliceblue;
  display:flex;
  flex-direction:column;
}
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
.i{
  margin-top:6.4rem;
  background:white;
  height:5rem;
  width:100%;
  display:flex;
  align-items:center;
}
.i h1{
  font-size:2.5rem;
  margin-left:2rem;
}
.i1{
	border-bottom: 84px solid dodgerblue;
	border-left: 50px solid transparent;
	border-right: 0px solid transparent;
  width:120rem;
}
.a{
  width:100%;
  height:20rem;
  border-top:4px solid dodgerblue;
  background: white;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
}
.a h2{
  font-size:5rem;
}
.a p{
  font-size:2rem;
}
.b{
  width:100%;
  height:33.5rem;
  display:flex;
  align-items:center;
  justify-content:center;
  background:aliceblue;
}
.b1{
  background:white;
  width:110rem;
  height:30rem;
  box-shadow: 0px 0px 20px lightskyblue;
  margin-bottom:10rem;
  display:flex;
  flex-direction:column;
  align-items:center;
}
.b2{
  display:flex;
  width:100%;
  height:60px;
  justify-content:center;
}
.b3-4,.b3-5,.b3-6{
  background:lightskyblue;
  width:60px;
  height:60px;
  display:flex;
  justify-content:center;
  margin-left:0.4rem;
  margin-right:0.4rem;
  align-items:center;
  cursor:pointer;
}
.b3-4 i,.b3-5 i,.b3-6 i{
  font-size:2.2rem;
}
.b4{
  display:none;
  text-align:center;
  margin-top:2rem;
  display:none;
  justify-content:center;
  width:100%;
  height:0rem;
  align-items:center;
  animation-name: fade;
  animation-duration: 1s;  
  animation-fill-mode: both;
}
@keyframes fade {
  from {opacity:0%;}
  to {opacity:100%}
}
.b4.active{
  height:20rem;
  display:flex;
}
.b4 h2{
  font-size:2rem;
}
.b4 h4{
  font-size:1.5rem;
  margin-top:2rem;
}
.b4 p{
  margin-left:5rem;
}
.b4-1{
  margin-right:5rem;
}
.b5{
  text-align:center;
  margin-top:2rem;
  justify-content:center;
  width:100%;
  height:0rem;
  align-items:center;
  display:none;
  animation-name: fade;
  animation-duration: 1s;  
  animation-fill-mode: both;
}
.b5.active{
  height:20rem;
  display:flex;
}
.b5 h2{
  font-size:2rem;
}
.b5 h4{
  font-size:1.5rem;
  margin-top:2rem;
}
.b5 a{
  color:black;
}
.b5-1{
  margin-right:5rem;
  margin-bottom:2rem;
}
.b5-2{
  margin-left:5rem;
  margin-top:2rem;
  height:20rem;
  width:42rem;
  display:flex;
  flex-direction:column;
}
.b5-3{
  height:100%;
  width:100%;
  display:flex;
  align-items:center;
  justify-content:center;
}
.b5-3 label{
  font-weight:600;
  font-size:1.3rem;
}
.b5-3 input{
  padding-left:0.5rem;
  width:30rem;
  height:2rem;
  font-size:1.2rem;
  font-weight:600;
  margin-left:0.5rem;
}
.b5-3 textarea{
  padding-left:0.5rem;
  padding-top:0.2rem;
  width:30rem;
  font-size:1.2rem;
  font-weight:600;
  margin-left:0.5rem;
}
.b5 button{
  background:lightskyblue;
  border-radius:10px;
  font-size:1.2rem;
  font-weight:600;
  color:white;
  padding: 6px 24px;
  margin-top:1rem;
  margin-left:5rem;
  border: 2px solid transparent;
  transition: transform .3s;
  cursor:pointer;
}
.b5 button:hover{
  transform: scale(1.1);
}
.b6{
  text-align:center;
  margin-top:2rem;
  display:none;
  flex-direction:column;
  justify-content:center;
  width:100%;
  height:0rem;
  align-items:center;
  animation-name: fade;
  animation-duration: 1s;  
  animation-fill-mode: both;
}
.b6.active{
  height:20rem;
  display:flex;
}
.b6 h2{
  font-size:2.5rem;
}
.b6 p{
  font-size:1.5rem;
  margin-top:0.5rem;
  margin-bottom:0.5rem;
}
</style>
</html>