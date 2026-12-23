<?php 
include __DIR__ . '/../config.php';
include __DIR__ . '/../users/status.php';
include __DIR__ . '/../linechart/linechart.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>
            AUMS | Admin Dashboard
        </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
<body class="cr03-admin">
    <div class=left>
        <h2>ADMIN</h2>
        <li style="background:aliceblue;border-bottom:3px solid lightskyblue;border-left:3px solid lightskyblue;border-top:3px solid lightskyblue;border-right:3px solid transparent;"><a href="#">Dashboard</a></li>
        <li><a href="/aums/admin/admin-profile.php">Profile</a></li>
        <li><a href="/aums/admin/manage-report.php">Manage Report</a></li>
        <li class="logout"><a href="/aums/admin/logout.php" style="color:white;">Log Out</a></li>
    </div>
    <div class=dashboard>
        <div class=info>
            <div class=piechart>   
            <?php
                $totalcom="SELECT reportid FROM report ORDER BY reportid";
                $totalcom_run=mysqli_query($con,$totalcom);
                if($result=mysqli_num_rows($totalcom_run)){
                    echo '<h2>TOTALS OF REPORTING : '.$result.'</h2>';
                }else{
                    echo '<h2>TOTALS OF REPORTING : 0</h2>';
                }
                ?>
            <div class="pie" id="piechart" style="margin-left:1rem; width:35rem; height: 35rem;"></div></div>
            <div class=info-box>
                <div class=infobox>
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
                <p>NOT PROCESSED YET</p>
                </div>
                <div class=infobox>
                <i class="fa-solid fa-paper-plane"></i>
                <?php
                $pro="SELECT totals FROM status WHERE id='2'";
                $pro_run=mysqli_query($con,$pro);
                if($row=mysqli_fetch_assoc($pro_run)){
                    echo '<h2>'.$row['totals'].'</h2>';
                }else{
                    echo '<h2>0</h2>';
                }
                ?>
                <p>BEING PROCESSED</p>
                </div>
                <div class=infobox>
                <i class="fa-solid fa-square-check"></i>
                <?php
                $suc="SELECT totals FROM status WHERE id='3'";
                $suc_run=mysqli_query($con,$suc);
                if($row=mysqli_fetch_assoc($suc_run)){
                    echo '<h2>'.$row['totals'].'</h2>';
                }else{
                    echo '<h2>0</h2>';
                }
                ?>
                <p>FIXED</p>
                </div>
            </div>
        </div>
        <div class="right">
            <div class="top">
                <div class="atas">
                    <h2>RECENT REPORTING</h2>
                    <a href="/aums/admin/manage-report.php">Report History</a>
                </div>
                <div class="bawah">
                    <?php
                    $img="SELECT * FROM report ORDER BY reportid DESC LIMIT 1";
                    $res=mysqli_query($con,$img);
                    if(mysqli_num_rows($res) > 0){
                        while($images=mysqli_fetch_assoc($res)){ 
                    ?>
                    <div class="image"><img src="/aums/report/image/<?=$images['imagereport']?>"></div>
                    <?php }}?>
                    <?php
                    $report="SELECT * FROM report ORDER BY reportid DESC LIMIT 1";
                    $report_run=mysqli_query($con,$report);
                    if($ror=mysqli_fetch_assoc($report_run)){
                        $reportid=$ror['reportid'];
                    ?>
                    <div class="inrep">
                        <div class="input-box">
                            <label>Name</label>
                            <input disabled type="text" name="name" value="<?php echo $ror['name']; ?>">
                        </div>
                        <div style="display:flex;">
                            <div class="input-box">
                                <label>Location</label>
                                <input disabled type="text" name="name" value="<?php echo $ror['location']; ?>" style="width: 8.8rem; margin-right:0.5rem;">
                            </div>
                            <div class="input-box">
                                <label>Building</label>
                                <input disabled type="text" name="name" value="<?php echo $ror['building']; ?>" style="width: 3.2rem; margin-right:1rem;">
                            </div>
                        </div>
                        <div class="input-box">
                            <label>Details</label>
                            <input disabled type="text" name="name" value="<?php echo $ror['details']; ?>">
                        </div>
                        <div class="input-box">
                            <label>Status</label>
                            <input disabled type="text" name="name" style="background:rgb(255,80,80);color:white;text-align:center;" value="<?php echo $ror['status']; ?>">
                        </div>
                    </div>
                <?php }?>
                </div>               
            </div>
        <div class="bottom">
            <figure class="highcharts-figure">
                <div id="container" style="height:350px;width:700px;"></div>
            </figure>
        </div>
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
    display:flex;
    align-items:center;
    justify-content: space-around;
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
}
.piechart{
    width:32rem;
    height:32rem;
    margin-top:1.5rem;
    margin-bottom:1.5rem;
    border:3px solid lightskyblue;
    border-radius:10px;
    display:flex;
    flex-direction:column;
    overflow:hidden;
}
.piechart h2{
    font-size:1.5rem;
    margin-top:2rem;
    text-align:center;
}
.info-box{
    width:100%;
    height:15rem;
    display:flex;
    align-items: center;
    justify-content:space-around;
}
.infobox{
    width:8rem;
    height: 6.5rem;
    border:3px solid lightskyblue;
    border-radius:10px;
    display:flex;
    flex-direction:column;
    align-items:center;
    transition: height .3s ease;
    overflow:hidden;
}
.infobox:hover{
    height: 10rem;
}
.infobox i{
    font-size: 3rem;
    margin-top:0.6rem;
    color: dodgerblue;
}
.infobox h2{
    margin-top:0.5rem;
    color: black;
}
.infobox p{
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
.infobox p:hover{
    color: black;
    height: 10rem;
}
.right{
    height:50rem;
    width: 50rem;
    display:flex;
    flex-direction:column;
    justify-content: space-between;
}
.top{
    width:100%;
    height:22rem;
    background:white;
    border-bottom:5px solid lightskyblue;
    border-radius:10px;
    display:flex;
    flex-direction:column;
}
.atas{
    display:flex;
    justify-content: space-between;
    padding:10px 45px;
    margin-top:1rem;
    margin-bottom:1rem;
}
.atas a{
    background:lightskyblue;
    text-decoration:none;
    color:white;
    padding:4px 20px;
    border-radius:5px;
}
.bawah{
    display:flex;
    justify-content:center;
}
.image img{
    width:20rem;
    height:14rem;
    background:white;
    border-bottom: 3px solid lightskyblue;
    border-left: 1px solid lightskyblue;
    border-right: 1px solid lightskyblue;
    border-top: 1px solid lightskyblue;
    border-top-left-radius:5px;
    border-bottom-left-radius:5px;
}
.inrep{
    width:24rem;
    height:14rem;
    border-bottom: 3px solid lightskyblue;
    border-right: 1px solid lightskyblue;
    border-top: 1px solid lightskyblue;
    border-top-right-radius:10px;
    border-bottom-right-radius:10px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}
.input-box{
    margin-top:10px;
    margin-bottom:10px;
}
.inrep input{
    width:17.2rem;
    height:1.2rem;
    padding-left:0.5rem;
}
.bottom{
    width:100%;
    height:26rem;
    background:white;
    border-bottom:5px solid lightskyblue;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
}
.logout a{
    background:rgb(255,80,80);
    text-decoration:none;
    border-radius:20px;
}
</style>
<link rel="stylesheet" href="/aums/css/responsive.css">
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