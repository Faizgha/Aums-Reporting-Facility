<?php
session_start();
include __DIR__ . '/../config.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Update Report
        </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
<body class="cr03-admin">
<div class="left">
        <a href="/aums/admin/manage-report.php"><i class="fa-solid fa-arrow-left" style="color:gray;font-size:3rem;margin-top:5rem;margin-bottom:12rem;"></i></a>
        <li style="background:aliceblue;border-bottom:3px solid lightskyblue;border-left:3px solid lightskyblue;border-top:3px solid lightskyblue;border-right:3px solid transparent;"><a href="#">Manage Report</a></li>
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
            if(isset($_GET['update'])){
            $reportid=$_GET['update'];
            $sql="SELECT * FROM report WHERE reportid=$reportid";
            $result=mysqli_query($con,$sql); 
            while($row=mysqli_fetch_assoc($result)){
            $reportid=$row['reportid'];
            $_SESSION['reportid']=$row['reportid'];
            $name=$row['name'];
            $location=$row['location'];
            $building=$row['building'];
            $image=$row['imagereport'];
            $details=$row['details'];
            echo '        
            <tr>
            <td style="font-weight:600;">'.$reportid.'</td> 
            <td>'.$name.'</td>
            <td>'.$location.'</td>
            <td>'.$building.'</td>
            <td><img src="/aums/report/image/'.$image.'" style="width:12rem;height:7rem"></td>
            <td>'.$details.'</td>
            <td>
            <form method="post" action="/aums/admin/success-report-update.php">  
                <select name="status" class="option">
                    <option value="not processed yet">not processed yet</option>
                    <option value="being processed">being processed</option>
                    <option value="fixed">fixed</option>
                    <option value="cancelled">cancelled</option>
                </select> 
            </td>
            <td>
            <button type="submit" name="submit">Submit</button>
            </td>
            </tr>
            </form>';
    }
}
?>
        </tbody>
    </table> 
<?php
// CR-02: status history of the selected report
if (isset($_GET['update'])) {
    require_once __DIR__ . "/../lib/status-history.php";
    $history = get_status_history($con, (int) $_GET['update']);
    echo '<h3 style="font-family:Arial,Helvetica,sans-serif;">Status history</h3>';
    if ($history === null) {
        echo '<p style="font-family:Arial,Helvetica,sans-serif;">History is not available. Run migrations/v1_to_v2.sql first.</p>';
    } else {
        echo '<table><thead><tr><th style="width:12rem;">Date and time</th><th style="width:12rem;">From</th><th style="width:12rem;">To</th><th style="width:10rem;">Changed by</th></tr></thead><tbody>';
        foreach ($history as $h) {
            echo '<tr><td>'.htmlspecialchars($h['changed_at']).'</td><td>'.htmlspecialchars($h['old_status'] === null ? '-' : $h['old_status']).'</td><td>'.htmlspecialchars($h['new_status']).'</td><td>'.htmlspecialchars($h['changed_by']).'</td></tr>';
        }
        echo '</tbody></table>';
    }
}
?>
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
button{
    text-decoration:none;
    background: rgb(255,80,80);
    color: white;
    font-size:1.2rem;
    border-radius:5px;
    padding:5px 15px;
}
.option{
    border-radius:4px;
    border:1px solid black;
    padding:3px 8px;
}
.logout a{
    background:rgb(255,80,80);
    text-decoration:none;
    border-radius:20px;
}
</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
</html>