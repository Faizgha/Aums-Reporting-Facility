<?php
session_start();
include __DIR__ . '/../config.php';
if(isset($_GET['update'])){
$reportid=$_GET['update'];
$sql="SELECT * FROM report WHERE reportid=$reportid";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);
$_SESSION['reportid'] = $row['reportid'];
$_SESSION['imagereport'] = $row['imagereport'];
$name=$row['name'];
$email=$row['email'];
$phoneno=$row['phoneno'];
$location=$row['location'];
$building=$row['building'];
$details=$row['details'];

}else if(isset($_POST['submit']) && isset($_SESSION['reportid'])) {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phoneno=$_POST['phoneno'];
    $location=$_POST['location'];
    $building=$_POST['building'];
    $details=$_POST['details'];
    $imagereport=$_FILES["imagereport"]["name"];

    date_default_timezone_set('Asia/Kuching');
    $date = date('Y-m-d H:i:s');

    if(empty($imagereport)) {
      $query=mysqli_query($con, "UPDATE report SET name = '$name',email = '$email',phoneno = '$phoneno',location = '$location',building = '$building',details = '$details',lastupdate = '$date' WHERE reportid='".$_SESSION['reportid']."'");
      header("Location: /aums/users/success-update-report.php?success=SUCCESSFUL UPDATED");
      exit();
    }else{

    $validImageExtension = ['jpg', 'jpeg', 'png'];
    $imageExtension = explode('.', $imagereport);
    $imageExtension = strtolower(end($imageExtension));
    $newImageName = $name. " " . date("d.m.Y") . " - " . date("h.i A").'.' . $imageExtension;
    
    move_uploaded_file($_FILES["imagereport"]["tmp_name"],"/xampp/htdocs/aums/report/image/".$newImageName);
    $sql="UPDATE report SET name = '$name',email = '$email',phoneno = '$phoneno',location = '$location',building = '$building',details = '$details',imagereport = '$newImageName',lastupdate = '$date' WHERE reportid='".$_SESSION['reportid']."'";
    $result=mysqli_query($con,$sql);
    header("Location: /aums/users/success-update-report.php?success=SUCCESSFUL UPDATED");
    exit();
    }
}else{
    header("Location: /aums/users/update-report.php?error=Unknown error");
    exit();
}?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Update Reporting
        </title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body>
    <div class="top">
        <div class="logo">
          <a href="/aums/frontpage.php"><img src="/aums/img/ums.png" width="60px"></a>
        </div>
        <span class="icon-close">
          <a href="/aums/users/recent-report.php"><i class="fa-solid fa-xmark"></i></a>
        </span>
      </div>
    <div class="box">
    <div class="reporting-box">
        <h2 style="text-align:center;background:lightskyblue;color:white;padding-top:1.2rem;padding-bottom:1rem;font-size:2rem;">AUMS REPORTING</h2>
          <form action="/aums/users/update-report.php" method="post" enctype="multipart/form-data">

            <?php if (isset($_GET['error'])) { ?>
     		      <p class="error"><?php echo $_GET['error']; ?></p>
     	      <?php } ?>

            <div class="userinfo">
            <div style="display:flex;margin-top:2rem;">
            <div class="input-box">
              <label>NAME</label>
              <input type="text" name="name" value="<?php echo $name; ?>" required>
            </div>
            <div class="input-box">
              <label>EMAIL</label>
              <input type="email" name="email" value="<?php echo $email; ?>" required>
            </div>
            </div>
            <div class="input-box" style="margin-top:1rem;">
              <label>PHONE NUMBER</label>
              <input type="text" name="phoneno" value="<?php echo $phoneno; ?>" required>
            </div>
            </div>

            <div class="report">
            <div style="display:flex;padding-top:2rem;margin-bottom:1rem;">
            <div class="input-box">
              <label>LOCATION</label>
             <input type="text" name="location" value="<?php echo $location; ?>" required>
            </div>
            <div class="input-box">
              <label class="">BUILDING</label>
              <select name="building" class="form-control" style="border:2px solid lightskyblue;height:1.4rem;width:10rem;text-align:center;">
                <option value="PPST">PPST</option>
                <option value="ANNEX">ANNEX</option>
              </select> 
            </div>
            </div>
            <div class="input-box" style="matgin-top:1rem;">
            <label>DETAILS</label><br>
               <textarea name="details" cols="64" rows="3" style="padding-left:0.5rem;margin-bottom:1rem;border:2px solid lightskyblue;font-size:1.2rem;"><?php echo $details; ?></textarea>
            </div>
            <div class="input-box">
            <label>CHANGE IMAGE (if need)</label>
               <input type="file" name="imagereport" accept=".jpg, .jpeg, .png" style="border:2px solid dodgerblue;height:1.5rem;font-size:14px;width:19rem;">
            </div>
            <div class="btn">
            <button type="submit" name="submit" class="btn">Submit</button>
            </div>
            </div>
          </form>
        </div>
        </div>
    </body>
<style>
*{
  margin:0;
  padding:0;
}
body{
  background:white;
  display:flex;
  flex-direction:column;
}
.top{
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top:2rem;
}
.top .logo{
  margin-left: 4rem;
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
.box{
  width:100%;
  height:45rem;
  display:flex;
  align-items:center;
  justify-content:center;
}
.reporting-box{
  width:50rem;
  height:30rem;
  background:white;
  border-radius:10px;
  border-top:2px solid dodgerblue;
  border-left:2px solid dodgerblue;
  border-right:2px solid dodgerblue;
  border-bottom:5px solid dodgerblue;
  overflow:hidden;
}
.input-box{
  margin-left:2rem;
}
.userinfo{
  width:100%;
  height:8rem;
  background:aliceblue;
  border-top:1px solid lightskyblue;
  border-bottom:2px solid lightskyblue;
}
.report{
  width:100%;
  height:18rem;
  background:aliceblue;
}
label{
  font-size:1.2rem;
  font-weight:600;
}
input{
  height:1.4rem;
  padding-left:0.5rem;
  font-size:1.2rem;
  border:2px solid lightskyblue;
}
.btn{
  display:flex;
  align-items:center;
  justify-content:center;
  margin-top: 0.5rem;
}
button{
  background:lightskyblue;
  padding:5px 20px;
  border:none;
  color:white;
  border-radius: 5px;
  font-size: 1.1rem;
}
</style>
</html>