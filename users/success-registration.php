<!DOCTYPE html>
<html>
  <head>
    <title>
      AUMS | Registration
    </title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="register.css">
    </head>

    <body>
      <div class="box">
        <?php if (isset($_GET['success'])) { ?>
            <p class="success"><?php echo $_GET['success']; ?></p>
        <?php } ?>

        <a href="/aums/users/login.php">Login</a>
      </div>
    </body>
<style>
*{
  padding:0;
  margin:0;
}
body{
  width:100%;
  height:100vh;
  background:aliceblue;
  display: flex;
  justify-content:center;
  align-items:center;
}
.box{
  width:50rem;
  height:15rem;
  background:white;
  border-radius:10px;
  border-bottom:5px solid dodgerblue;
  display: flex;
  justify-content:space-around;
  align-items:center;
  flex-direction:column;
}
p{
  font-size:1.2rem;
  font-weight:600;
  margin-left:1rem;
  margin-right:1rem;
  text-align:center;
}
a{
  text-decoration:none;
  color:white;
  padding:8px 20px;
  background:rgb(255,80,80);
  border-radius:5px;
}
</style>
</html>