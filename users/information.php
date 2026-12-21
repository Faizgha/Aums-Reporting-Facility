<?php
session_start();
include __DIR__ . '/../config.php';
include "status.php";
include __DIR__ . '/../linechart/linechart.php';

$ppst=mysqli_query($con, "UPDATE building SET totals = (SELECT COUNT(building) FROM report WHERE building = 'PPST') WHERE building = 'PPST'");
$annex=mysqli_query($con, "UPDATE building SET totals = (SELECT COUNT(building) FROM report WHERE building = 'ANNEX') WHERE building = 'ANNEX'");

if (isset($_SESSION['login']) && isset($_SESSION['name'])) {

}?>

<!DOCTYPE html>
<html>
<head>
    <title>AUMS REPORTING MANAGEMENT SYSTEM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="/aums/linechart/highcharts.js"></script>
    <script src="/aums/linechart/series-label.js"></script>
    <script src="/aums/linechart/exporting.js"></script>
    <script src="/aums/linechart/export-data.js"></script>
    <script src="/aums/linechart/accessibility.js"></script>

    <script type="text/javascript" src="/aums/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {

        var data = google.visualization.arrayToDataTable([
          ['building', 'totals'],
        <?php
        $sql="select * from building";
        $log=mysqli_query($con,$sql);
            while ($result=mysqli_fetch_assoc($log)){
                echo"['".$result['building']."',".$result['totals']."],";
            }
        
        ?>

        ]);

        var options = {
          title: 'AUMS REPORTING MANAGEMENT SYSTEM'
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));

        chart.draw(data, options);
      }
    </script>

</head> 

<body>  
<header>
    <div class="navbar">
      <div class="logo">
        <a href="/aums/home.php"><img src="/aums/img/umswhitelogo.png" width="180px"></a>
      </div>
      <ul class="links">
        <li><a href="/aums/frontpage.php">Home</a></li>
        <li><a href="#">Information</a></li>
        <li><a href="/aums/users/contact.php">Contact</a></li>
      </ul>
      <div class="relog">
      <a href="reporting.php" class="report-btn">MAKE REPORT</a>
        <h2 style="color:white;font-size: 18px;">Hello, <?php echo $_SESSION['name']; ?></h2>
        <p style="color:white;font-size: 18px;">|</p>
        <div class="logout"><a href="/aums/users/logout.php">Logout</a></div>
        
          <div class="profile-image">
            <div class="image">
            <a href="/aums/users/profile.php"><img src="/aums/user-img/profile.jpg" class="img"></a>
            </div>
          </div>
        </div>
</header>
<div class="i">
    <h1>INFORMATION</h1>
    <div class="i1"></div>
</div>
<div class="l"></div>
<div class="a">
    <div class="a1">
        <h1>PREVIOUS<br><span>REPORT</span></h1>
        <a href="/aums/users/report-history.php">Report History</a>
    </div>
    <div class="a2">       
        <?php
            $img="SELECT * FROM report ORDER BY reportid DESC LIMIT 1";
            $res=mysqli_query($con,$img);
            if(mysqli_num_rows($res) > 0){
                while($images=mysqli_fetch_assoc($res)){ 
        ?>
        <div class="image-url">
            <img src="/aums/report/image/<?=$images['imagereport']?>">
        </div>
        <?php }}?>
        <div class="a3">
        <?php
            $report="SELECT * FROM report ORDER BY reportid DESC LIMIT 1";
            $report_run=mysqli_query($con,$report);
            if($ror=mysqli_fetch_assoc($report_run)){
                $reportid=$ror['reportid'];
        ?>
        <div class="a4">
        <div class="input-box">
            <label>REPORT ID</label>
            <input disabled type="text" name="reportid" value="<?php echo $ror['reportid']; ?>" style="margin-right:3rem;">
        </div>
        <div class="input-box">
            <label style="margin-right:1rem;">NAME</label>
            <input disabled type="text" name="name" value="<?php echo $ror['name']; ?>">
        </div>
        </div>
        <div class="a4">
        <div class="input-box">
            <label>LOCATION</label>
            <input disabled type="text" name="location" value="<?php echo $ror['location']; ?>">
        </div>
        <div class="input-box">
            <label>BUILDING</label>
            <input disabled type="text" name="building" value="<?php echo $ror['building']; ?>">
        </div>
        </div>
        <div class="a4">
        <div class="input-box">
            <label>DETAILS</label>
            <input disabled type="text" name="details" value="<?php echo $ror['details']; ?>" style="margin-right:2rem;">
        </div>
        <div class="input-box">
            <label style="margin-right:1rem;">STATUS</label>
            <input disabled type="text" name="status" value="<?php echo $ror['status']; ?>" style="background:rgb(255,80,80);text-align:center;">
        </div>
        </div>
        <?php }?>
        </div>
    </div>
</div>
<div class="l"></div>
<div class="b">
    <div class="b1">
        <div class="b2">
        <div class="pie" id="piechart" style="margin-left:3rem;width:28rem;height:18rem;"></div>
        </div>
        <div class="b3">
            <div class="b4">
                <i class="fa-solid fa-square-xmark" style="color: red;"></i>
                <?php
                $notpro="SELECT totals FROM status WHERE id='1'";
                $notpro_run=mysqli_query($con,$notpro);
                if($row=mysqli_fetch_assoc($notpro_run)){
                    echo '<h2>'.$row['totals'].'</h2>';
                }else{
                    echo '<h2>0</h2>';
                }
                ?>
                <p>NOT PROCESSED<br>YET</p>
            </div>
        </div>
        <div class="b3">
            <div class="b4">
                <i class="fa-solid fa-paper-plane" style="color: dodgerblue;"></i>
                <?php
                $notpro="SELECT totals FROM status WHERE id='2'";
                $notpro_run=mysqli_query($con,$notpro);
                if($row=mysqli_fetch_assoc($notpro_run)){
                    echo '<h2>'.$row['totals'].'</h2>';
                }else{
                    echo '<h2>0</h2>';
                }
                ?>
                <p>BEING PROCESSED</p>
            </div>
        </div>
        <div class="b3" style="border-top-right-radius:10px;border-bottom-right-radius:10px;">
            <div class="b4">
                <i class="fa-solid fa-square-check" style="color: dodgerblue;"></i>
                <?php
                $notpro="SELECT totals FROM status WHERE id='3'";
                $notpro_run=mysqli_query($con,$notpro);
                if($row=mysqli_fetch_assoc($notpro_run)){
                    echo '<h2>'.$row['totals'].'</h2>';
                }else{
                    echo '<h2>0</h2>';
                }
                ?>
                <p>FIXED</p>
            </div>
        </div>
    </div>
    <div class="b5">
        <?php
        $totalcom="SELECT reportid FROM report ORDER BY reportid";
        $totalcom_run=mysqli_query($con,$totalcom);
        if($result=mysqli_num_rows($totalcom_run)){
            echo '<h1>TOTALS OF COMPLAINTS :<br> '.$result.'</h1>';
        }else{
            echo '<h1>TOTALS OF COMPLAINTS :<br> 0</h1>';
        }
        ?>
    </div>
</div>
<div class="l"></div>
<div class="c">
    <div class="c1">
        <h1>STATISTICS OF REPORT</h1>
    </div>
    <div class="c2">
        <figure class="highcharts-figure">
            <div id="container" style="height:310px;"></div>
        </figure>
        <?php

    $sql="SELECT * FROM linechart";
    $res=mysqli_query($con,$sql);
    $month=array();
    $report=array();
    $fixed=array();
    while($data=$res->fetch_object()){

    $month[] = $data->month;
    $report[] = intval($data->report);
    $fixed[] = intval($data->fixed);

    }
    ?>

<script>
    Highcharts.chart('container', {

    title: {
    text: 'Statistics Totals of Report in 2023',
    align: 'center'
    },

    subtitle: {
    text: 'Source: AUMS',
    align: 'center'
    },

    yAxis: {
    title: {
    text: 'Number of Report'
    },
    labels: {
    formatter: function() {
        return this.value;
    }
    }
    },

    xAxis: {
    categories: <?=json_encode($month);?>
    },

    legend: {
    layout: 'vertical',
    align: 'right',
    verticalAlign: 'middle'
    },

    series: [{
    name: 'Report',
    data: <?=json_encode($report);?>
    }, {
    name: 'Fixed',
    data: <?=json_encode($fixed);?>
    }],

    responsive: {
    rules: [{
    condition: {
      maxWidth: 500
    },
    chartOptions: {
      legend: {
        layout: 'horizontal',
        align: 'center',
        verticalAlign: 'bottom'
      }
    }
    }]
    }

    });
</script>
    </div>
</div>
<div class="l"></div>
<div class="d">
    <div class="d1">
        <p>In order to help the UMS foundation students send their complaints faster, "AUMS REPORTING MANAGEMENT SYSTEM" was made. The administrator will have access to their students and manage their report. As a foundation student, you have your own account. There is also an option for a guest for the public who are not the students to ease the process. Sending your report with this system will be easy for both you and your administrator. When the Administrator gets a new report, the administrator can share it with the contractor and update the status of the report. They can tell them about their report or improve the existing facilities. Afterward, this system generates and interprets the report in a way that is supposed to make the current system run better and solve problems.</p>
    </div>
    <div class="d2">
        <h1>ABOUT US</h1>
    </div>
</div>
</body>
<style>
*{
    padding:0%;
    margin:0%;
    box-sizing: border-box;
    font-family: 'Open Sans' , sans-serif;
}
body{
    width:100%;
    height:100%;
    background:white;
    display:flex;
    flex-direction:column;
    overflow:auto;
}
header{
    border-bottom: 3px solid rgba(255, 255, 255, 0.2);
    background:rgba(0,0,0,0.2);
    padding: 10px;
    position: fixed;
    width: 100%;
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
.links{
    display: flex;
    gap: 2rem;
    list-style: none;
}
.links a{
    font-size: 25px;
    font-weight: bold;
    text-decoration: none;
    color: white;
}
.links a:hover{
    color: black;
}
.links li:active{
    transform:scale(0.9);
    transition: transform .1s;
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
    transform:scale(1.05);
}
.relog{
    display: flex;
    gap: 1rem;
    align-items: center;
}
.profile-image{
  width: 50px;
  height: 50px;
  background: transparent;
  display: flex;
}
.image{
  width: 100%;
  height: 100%;
  border-radius: 100px;
  border: 2px solid white;
}
.img{
  width: 100%;
  height: 100%;
  border-radius: 100px;
}
.logout a{
    border-bottom: 2px solid white;
    transition: transform .4s;
    color: white;
    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
}
.profile{
    color: white;
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 12px;
}
.relog h4{
    color: white;
    display: flex;
    gap: 5px;
    padding-top: 10px;
    font-size: 15px;
}
.relog .register-btn{
    transition: transform .4s;
    background: transparent;
    color: white;
    border: transparent;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}
.relog .register-btn:hover{
    transform: scale(1.05);
    color: white;
    text-decoration: underline;
}
.relog .login-btn{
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
.relog .login-btn:hover{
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
    background:aliceblue;
    width:100%;
    height:25rem;
    display:flex;
    align-items:center;
    border-top:30px solid aliceblue;
    border-bottom:30px solid aliceblue;
}
.a1{
    height:100%;
    width:35rem;
    font-size:2rem;
    font-weight:bold;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    margin-top:3rem;
}
.a1 span{
    margin-left:5rem;
}
.a1 a{
    text-decoration:none;
    margin-top:3rem;
    font-size:1.2rem;
    color:white;
    background:rgb(255,80,80);
    border-radius:10px;
    padding:10px 25px;
    transition: transform .4s;
}
.a1 a:hover{
    transform: scale(1.1);
}
.a2{
    width:100rem;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:white;
    border-bottom-left-radius:80px;
    border-top-left-radius:80px;
    box-shadow: 0px 0px 30px lightskyblue;
}
.a2 img{
    width:25rem;
    height:16rem;
    margin-left:1rem;
    border-bottom-left-radius:5px;
    border-top-left-radius:5px;
}
.a3{
    width:65rem;
    height:16rem;
    display:flex;
    background:aliceblue;
    margin-bottom:4px;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    border-bottom-right-radius:5px;
    border-top-right-radius:5px;
}
.a3 label{
    font-size:1.5rem;
    font-weight:bold;
}
.a3 input{
    height:1.8rem;
    color:white;
    width:20rem;
    padding-left:0.5rem;
    font-size:1.2rem;
    font-weight:600;
    background:rgba(0,0,0,0.2);
    margin-left:1rem;
    margin-right:1rem;
    border-radius:5px;
    border:3px solid white;
}
.a3 .input-box{
    margin-top:1rem;
    margin-bottom:1rem;
}
.a4{
    display: flex;
}
.l{
    width:100%;
    border-bottom:4px solid dodgerblue;
}
.b{
    background:aliceblue;
    width:100%;
    height:25rem;
    display:flex;
    align-items:center;
    border-top:30px solid aliceblue;
    border-bottom:30px solid aliceblue;
}
.b1{
    width:100rem;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:white;
    border-bottom-right-radius:80px;
    border-top-right-radius:80px;
    box-shadow: 0px 0px 30px lightskyblue;
}
.b2{
    width:30rem;
    height:80%;
    overflow:hidden;
}
.b3{
    width:20rem;
    height:80%;
    background:aliceblue;
    display:flex;
    align-items:center;
    justify-content:center;
}
.b4{
    width:14rem;
    height:80%;
    border-top:1px solid dodgerblue;
    border-left:1px solid dodgerblue;
    border-right:1px solid dodgerblue;
    border-bottom:5px solid dodgerblue;
    border-radius:20px;
    background:white;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}
.b4 i{
    font-size:3.5rem;
}
.b4 h2{
    font-size:2rem;
    margin-top:1rem;
    margin-bottom:1rem;
}
.b4 p{
    font-size:1.2rem;
    font-weight:600;
    text-align:center;
}
.b5{
    height:100%;
    width:35rem;
    font-size:1.6rem;
    font-weight:bold;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
}
.b5 h1{
    margin-left:2rem;
    text-align:center;
}
.c{
    background:aliceblue;
    width:100%;
    height:25rem;
    display:flex;
    align-items:center;
    border-top:30px solid aliceblue;
    border-bottom:30px solid aliceblue;
}
.c1{
    height:100%;
    width:35rem;
    font-size:2rem;
    font-weight:bold;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    text-align:center;
}
.c2{
    width:100rem;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:white;
    border-bottom-left-radius:80px;
    border-top-left-radius:80px;
    box-shadow: 0px 0px 30px lightskyblue;
}
.d{
    background:aliceblue;
    width:100%;
    height:25rem;
    display:flex;
    align-items:center;
    border-top:30px solid aliceblue;
    border-bottom:30px solid aliceblue;
}
.d1{
    width:100rem;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:white;
    border-bottom-right-radius:80px;
    border-top-right-radius:80px;
    box-shadow: 0px 0px 30px lightskyblue;
}
.d1 p{
    font-size:1.5rem;
    font-weight:600;
    margin-left:2rem;
    margin-right:2rem;
}
.d2{
    height:100%;
    width:35rem;
    font-size:2rem;
    font-weight:bold;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
}

.highcharts-figure,
.highcharts-data-table table {
  min-width: 360px;
  max-width: 1400px;
  margin: 1em auto;
}
.highcharts-data-table table {
  font-family: Verdana, sans-serif;
  border-collapse: collapse;
  border: 1px solid #ebebeb;
  margin: 10px auto;
  text-align: center;
  width: 100%;
  max-width: 500px;
}
.highcharts-data-table caption {
  padding: 1em 0;
  font-size: 1.2em;
  color: #555;
}
.highcharts-data-table th {
  font-weight: 600;
  padding: 0.5em;
}
.highcharts-data-table td,
.highcharts-data-table th,
.highcharts-data-table caption {
  padding: 0.5em;
}
.highcharts-data-table thead tr,
.highcharts-data-table tr:nth-child(even) {
  background: #f8f8f8;
}
.highcharts-data-table tr:hover {
  background: #f1f7ff;
}
</style>
</html>