<?php
include __DIR__ . '/../config.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Manage Report
        </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
<body class="cr03-admin">
    <div class=left>
        <h2>ADMIN</h2>
        <li><a href="/aums/admin/adminpage.php">Dashboard</a></li>
        <li><a href="/aums/admin/admin-profile.php">Profile</a></li>
        <li style="background:aliceblue;border-bottom:3px solid lightskyblue;border-left:3px solid lightskyblue;border-top:3px solid lightskyblue;border-right:3px solid transparent;"><a href="#">Manage Report</a></li>
        <li class="logout"><a href="/aums/admin/logout.php" style="color:white;">Log Out</a></li>    
    </div>
    <div class=dashboard>
        <div class=info>
        <?php if (isset($_GET['success'])) { ?>
        <p class="success"><?php echo $_GET['success']; ?></p>
        <?php } ?>   
        <?php if (isset($_GET['error'])) { ?>
        <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>          
        
        <table>
            <thead>
            </tr>
                <th style="width:6rem;">Report ID</th> 
                <th style="width:10rem;">Name</th>
                <th style="width:10rem;">Location</th>
                <th style="width:5rem;">Building</th>
                <th style="width:15rem;">Image</th>
                <th style="width:15rem;">Details</th>
                <th style="width:10rem;">Status</th>
                <th style="width:10rem;"></th>
            <tr>
            </thead>
            <tbody>
            <?php
            $his="SELECT * FROM report ORDER BY reportid DESC";
            $his_run=mysqli_query($con,$his);
            if($his_run){ 
            while($row=mysqli_fetch_assoc($his_run)){
            $reportid=$row['reportid'];
            $name=$row['name'];
            $location=$row['location'];
            $building=$row['building'];
            $image=$row['imagereport'];
            $details=$row['details'];
            $status=$row['status'];
        ?>           
            <tr>
            <td style="font-weight:600;"><?php echo $reportid; ?></td> 
            <td><?php echo $name; ?></td>
            <td><?php echo $location; ?></td>
            <td><?php echo $building; ?></td>
            <td><img src="/aums/report/image/<?php echo $image; ?>" style="width:12rem;height:7rem"></td>
            <td><?php echo $details; ?></td>
            <td style="text-decoration:underline;"><?php echo $status; ?></td>
            <td>
            <?php
            if ($status == 'fixed' || $status == 'cancelled') {
            echo '<button disabled><a href="#" style="background:rgba(255,80,80,0.6);">Take Action</a></button>';
            }else{
            echo '<button><a href="/aums/admin/report-update.php?update='.$reportid.'">Take Action</a></button>';
            }
            ?>
            </td>
            </tr>
<?php } }?>
        </tbody>
    </table> 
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
    overflow:hidden;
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
}
.info{
    background:white;
    width:90rem;
    height:100%;
    margin-left:3rem;
    margin-top: 4rem;
    display:flex;
    flex-direction:column;
    align-items:center;
    overflow:auto;
    border-top-left-radius:10px;
    border-top-right-radius:10px;
}
table{
    margin-top: 3rem;
    margin-bottom:3rem;
    font-family: Arial, Helvetica, sans-serif;
}
table, tr, th, td{
    border: 2px solid black;
    border-collapse: collapse;
    padding: 10px 0px;
}
th, td{
    text-align: center;
    vertical-align: center;
}
th{
    font-size:1.1rem;
}
button{
    border:none;
}
button a{
    text-decoration:none;
    background: rgb(255,80,80);
    color: white;
    font-size:1.2rem;
    border-radius:5px;
    padding:5px 15px;
}
.logout a{
    background:rgb(255,80,80);
    text-decoration:none;
    border-radius:20px;
}
</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
</html>