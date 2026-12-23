<?php 
session_start();
include __DIR__ . '/../config.php';

if (isset($_SESSION['login']) && isset($_SESSION['userid']) && isset($_SESSION['name']) && isset($_SESSION['email']) && isset($_SESSION['phoneno'])) {


}
require_once __DIR__ . '/../lib/validation.php';
$old = take_old_input();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Reporting
        </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body class="cr03-form">
    <div class="top">
        <div class="logo">
          <a href="/aums/frontpage.php"><img src="/aums/img/ums.png" width="60px"></a>
          <h1 style="margin-left:1rem;"><span style="color:rgb(255,80,80);">A</span>UMS REPORTING MANAGEMENT SYSTEM</h1>
        </div>
        <span class="icon-close">
          <a href="/aums/frontpage.php"><i class="fa-solid fa-xmark"></i></a>
        </span>
    </div>
    <div class="box">
    <div class="reporting-box">
        <h2 style="text-align:center;background:lightskyblue;color:white;padding-top:1.2rem;padding-bottom:1rem;font-size:2rem;">AUMS REPORTING</h2>
          <form action="/aums/users/reporting-check.php" method="post" enctype="multipart/form-data">

            <?php if (isset($_GET['error'])) { ?>
     		      <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
     	      <?php } ?>

            <div class="userinfo">
            <div style="display:flex;margin-top:2rem;">
            <div class="input-box">
              <label>NAME</label>
              <input type="text" name="name" value="<?php echo $_SESSION['name']; ?>" required>
            </div>
            <div class="input-box">
              <label>EMAIL</label>
              <input type="email" name="email" value="<?php echo $_SESSION['email']; ?>" required>
            </div>
            </div>
            <div class="input-box" style="margin-top:1rem;">
              <label>PHONE NUMBER</label>
              <input type="tel" name="phoneno" value="<?php echo htmlspecialchars($old['phoneno'] ?? $_SESSION['phoneno'] ?? ''); ?>" required maxlength="15" pattern="\+?[0-9][0-9 \-]{7,13}[0-9]" title="9 to 12 digits, for example 012-345 6789">
            </div>
            </div>

            <div class="report">
            <div style="display:flex;padding-top:2rem;margin-bottom:1rem;">
            <div class="input-box">
              <label>LOCATION</label>
             <input type="text" name="location" value="<?php echo htmlspecialchars($old['location'] ?? ''); ?>" required maxlength="100">
            </div>
            <div class="input-box">
              <label class="">BUILDING</label>
              <select name="building" class="form-control" style="border:2px solid lightskyblue;height:1.4rem;width:10rem;text-align:center;">
                <option value="PPST"<?php echo ($old['building'] ?? '') === 'PPST' ? ' selected' : ''; ?>>PPST</option>
                <option value="ANNEX"<?php echo ($old['building'] ?? '') === 'ANNEX' ? ' selected' : ''; ?>>ANNEX</option>
              </select> 
            </div>
            </div>
            <div class="input-box" style="margin-top:1rem;">
            <label>DETAILS</label><br>
               <textarea name="details" cols="64" rows="3" required maxlength="1000" style="padding-left:0.5rem;margin-bottom:1rem;border:2px solid lightskyblue;font-size:1.2rem;"><?php echo htmlspecialchars($old['details'] ?? ''); ?></textarea>
            </div>
            <div class="input-box">
            <label>RELATED DOCUMENT (picture of damaged)</label>
               <input type="file" name="imagereport" accept="image/jpeg,image/png" style="border:2px solid dodgerblue;height:1.5rem;font-size:14px;width:19rem;">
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
<link rel="stylesheet" href="/aums/css/responsive.css">
<script src="/aums/js/form-validation.js"></script>
</html>