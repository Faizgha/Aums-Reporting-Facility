<?php 
session_start(); 
include __DIR__ . '/../config.php';

if (isset($_SESSION['userid'])) {

    $sql="SELECT * FROM admin WHERE userid='".$_SESSION['userid']."'";
    $result=mysqli_query($con,$sql);
    if ($row=mysqli_fetch_assoc($result)){
        $_SESSION['id']=$row['userid'];
        $_SESSION['name']=$row['name'];
        $_SESSION['email']=$row['email'];
        $_SESSION['phoneno']=$row['phoneno'];

?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Profile Update
        </title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
<body>
    <div class="left">
        <a href="/aums/admin/admin-profile.php"><i class="fa-solid fa-arrow-left" style="color:gray;font-size:3rem;margin-top:5rem;margin-bottom:8rem;"></i></a>
        <li style="background:aliceblue;border-bottom:3px solid lightskyblue;border-left:3px solid lightskyblue;border-top:3px solid lightskyblue;border-right:3px solid transparent;"><a href="#">Profile</a></li>
    </div>
    <div class="dashboard">
        <div class="info">
            <div class="profile">
              <i class="fa-solid fa-user"></i>
            </div>
            <?php if (isset($_GET['error'])) { ?>
     		    <p class="error" style="text-align:center;"><?php echo $_GET['error']; ?></p>
     	    <?php } ?>
            <div class=inputbox>
                <form method="post" action="/aums/admin/admin-profile-update-check.php">
                <div class="input-box">
                    <input type="text" name="userid" value="<?php echo $_SESSION['id']; ?>">
                    <label>ID</label>
                </div>
                <div class="input-box">
                    <input type="text" name="name" value="<?php echo $_SESSION['name']; ?>">
                    <label>Name</label>
                </div>
                <div class="input-box">
                    <input type="email" name="email" value="<?php echo $_SESSION['email']; ?>">
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <input type="text" name="phoneno" value="<?php echo $_SESSION['phoneno']; ?>">
                    <label>Phone Number</label>
                </div>
            </div>
            <div class="add"><button type="submit" name="submit">Update</button></div>
            </form>
        </div>
    </div>
</body>
<style>
*{
    padding:0;
    margin:0;
}
body{
    display:flex;
}
.left{
    width:25rem;
    height:100vh;
    display:flex;
    flex-direction:column;
    align-items:center;
}
.left h2{
    margin-top:5rem;
    margin-bottom:4rem;
    font-size:2.5rem;
}
.left li{
    width:24rem;
    height:4rem;
    border:3px solid tranparent;
    list-style:none;
}
.left li a{
    font-size:1.5rem;
    padding-left:2rem;
    color: black;
    text-decoration:none;
    display:flex;
    align-items:center;
    height:100%;
    width:100%;
}
.dashboard{
    width:100%;
    height:100vh;
    background:aliceblue;
    display:flex;
    align-items:center;
}
.logout a{
    background:rgb(255,80,80);
    text-decoration:none;
    border-radius:20px;
}
.info{
    width: 35rem;
    height: 50rem;
    background:white;
    border-bottom:5px solid lightskyblue;
    border-radius:10px;
    display:flex;
    flex-direction:column;
    align-items:center;
    margin-left:2.8rem;
}
.profile{
    margin-top:5rem;
    margin-bottom:3rem;
    border:10px;
    width:12rem;
    height:8rem;
    border:5px solid black;
    border-radius:20px;
    text-align:center;
}
.profile i{
    font-size:8rem;
    width:10rem;
    height:100%;
    transform: translateY(-30px);
    background:white;
    animation-name: fade;
    animation-duration: 4s;
    animation-iteration-count: infinite;
}
@keyframes fade{
    0% {transform: translateY(-30px);}
    50% {  transform: translateY(-40px);}
    100% {  transform: translateY(-30px);}
}
.input-box{
  margin-top: 2rem;
}
.input-box input{
    padding-left:0.5rem;
    width: 20rem;
    height: 2rem;
    border:2px solid black;
    margin-left: 9rem;
}
.input-box label{
    font-size: 1.2rem;
    position: absolute;
    transform: translateX(-470px);
}
.add{
    margin-top:12rem;
}
.add button{
    background:lightskyblue;
    color:white;
    text-decoration:none;
    padding:10px 20px;
    border-radius:5px;
    border:none;
    font-size:1.1rem;
}
</style>
</html>
<?php }}?>