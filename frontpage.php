<?php 
session_start();
include "config.php";
include ('users/status.php');
include ('linechart/linechart.php');

$ppst=mysqli_query($con, "UPDATE building SET totals = (SELECT COUNT(building) FROM report WHERE building = 'PPST') WHERE building = 'PPST'");
$annex=mysqli_query($con, "UPDATE building SET totals = (SELECT COUNT(building) FROM report WHERE building = 'ANNEX') WHERE building = 'ANNEX'");

if (isset($_SESSION['login']) && isset($_SESSION['name'])) {

}?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>AUMS Reporting Management System</title>

  <script src="/aums/linechart/highcharts.js"></script>
  <script src="/aums/linechart/series-label.js"></script>
  <script src="/aums/linechart/exporting.js"></script>
  <script src="/aums/linechart/export-data.js"></script>
  <script src="/aums/linechart/accessibility.js"></script>

  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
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
<div class="fbody">
  <main>
    <section id="home"></section>
  </main>

  <header class="header">
    <div class="navbar">
      <div class="logo">
        <a href="/aums/frontpage.php"><img src="/aums/img/umswhitelogo.png" width="180px"></a>
      </div>
      <ul class="links">
        <li><a href="#">Home</a></li>
        <li><a href="/aums/users/information.php">Information</a></li>
        <li><a href="/aums/users/contact.php">Contact</a></li>
      </ul>
      <div class="profile">
      <a href="/aums/users/reporting.php" class="report-btn" style="margin-top:0.4rem;font-size:16px;padding:8px 16px;background:rgb(255,80,80);border-radius:5px;">MAKE REPORT</a>
        <h2>Hello, <?php echo $_SESSION['name']; ?></h2>
        <p>|</p>
        <div class="logout"><a href="/aums/users/logout.php">Logout</a></div>

          <div class="profile-image">
            <div class="image">
              <a href="/aums/users/profile.php"><img src="/aums/user-img/profile.jpg" class="img"></a>
            </div>
          </div>
        </div>


      <div class="toggle-btn">
        <i class="fa-solid fa-bars"></i>
      </div>
    </div>
    <div class="dropdown-menu active">
      <li><a href="#home">Home</a></li>
      <li><a href="#service">Information</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="/aums/users/profile.php" class="profile-btn">Profile</a><a href="/aums/users/logout.php" class="logout-btn">Logout</a></li>
    </div>
  </header>

  <div class="home">
    <h1>AUMS REPORTING MANAGEMENT SYSTEM</h1>
  </div>
</div>
</body>

<style>
.fbody{
  height: 100vh;
  width: 100%;
  background-image: url(/aums/img/back.jpg);
  background-size: cover;
  background-position: center;
  background-color: rgba(255, 255, 255, 0.8);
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
.profile p{
  font-size: 25px;
  font-weight: bold;
}
.profile h2{
  padding-top: 5px;
}
.logout{
  padding-top: 3px;
}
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
    .profile-image{
        display: none;
    }
    .logout{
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
    .profile{
        display: none;
    }
}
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

/* HEADER */

header{
    border-bottom: 3px solid rgba(255, 255, 255, 0.2);
    background-color: rgba(0, 0, 0, 0.2);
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

.navbar .links{
    display: flex;
    gap: 2rem;
    list-style: none;
    margin-left:5rem;
    margin-right:5rem;
}
.navbar .links a{
    font-size: 25px;
    font-weight: bold;
    text-decoration: none;
    color: white;
}
.navbar .links a:hover{
    color: black;
}
.navbar .links li:active{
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

/* INFORMATION SECTION */

.sbody{
    height: 100vh;
    width: 100%;
    background: white;
    display: flex;
    justify-content: center;
}
.sbody .service-top{
    font-size: 2rem;
    height: 10rem;
    margin-top:3rem;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    letter-spacing: 2px;
}
.hehe{
  display: flex;
}
.service-box{
  display: flex;
  justify-content: space-around;
  width: 32rem;
  height: 12rem;
  align-items: center;
}
.info{
    width: 35rem;
    height: 40rem;
    display: flex;
    flex-direction: column;
    justify-content: space-around;
    background: aliceblue;
    border-radius: 10px;
    align-items: center;
    border: 3px solid lightskyblue;
}
.info-box{
  width: 30rem;
  margin-top: 1.5rem;
  height: 23rem;
  background: white;
  border-radius: 10px;
  border-bottom: 3px solid dodgerblue;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}
.info-box h2{
    margin-top: 0.5rem;
}
.service-box .service-item{
    background: white;
    width: 8rem;
    height: 6.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    border-radius: 10px;
    border-bottom: 3px solid dodgerblue;
    transition: height .3s ease;
}
.service-item:hover{
    height: 10rem;
}
.service-item i{
    font-size: 3rem;
    margin-top:0.6rem;
    color: dodgerblue;
}
.service-item h2{
    margin-top:0.5rem;
    color: black;
}
.service-item p{
    text-align: center;
    font-size:0.85rem;
    width: 8rem;
    padding-top: 7rem;
    color: transparent;
    height: 6.5rem;
    position: absolute;
    font-weight: bold;
    transition-delay: .1s;
}
.service-item p:hover{
    color: black;
    height: 10rem;
}
.side{
    width: 60rem;
    height: 40rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}
.prev-rep{
  background: aliceblue;
  width: 55rem;
  height: 16rem;
  border-radius: 10px;
  border: 3px solid lightskyblue;
  display: flex;
  flex-direction: column;
}
.image-url{
    width:20rem;
    height: 11rem;
}
.image-url img{
    width: 100%;
    height: 100%;
    border: 3px solid white;
    border-radius:5px;
}
.prev-rep ul{
    width:30rem;
    height: 11rem;
    background: white;
    display:flex;
    justify-content: center;
    flex-direction: column;
    align-items: center;
}
.prev-rep label{
    font-weight: 600;
}
.prev-rep li{
    list-style:none;
    margin-bottom:1rem;
}
.prev-rep li input{
    width:23rem;
    height:1.5rem;
    padding-left:0.5rem;
    font-weight: 600;
}
.prev-rep ul a{
    text-decoration:none;
    margin-top:1rem;
    background:lightskyblue;
    padding:8px 15px;
    border-radius: 5px;
    color: white;
    font-weight: 600;
    font-size: 0.8rem;
}
.line-chart{
  background: aliceblue;
  width: 55rem;
  height: 22rem;
  border-radius: 10px;
  border: 3px solid lightskyblue;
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
</style>

<script src="script.js"></script>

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
<style>
.highcharts-figure,
.highcharts-data-table table {
  min-width: 360px;
  max-width: 800px;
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