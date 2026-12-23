<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
}

?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>App - BR</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
       <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>-->
	   		       <script src="js/all.min.js" crossorigin="anonymous"></script>
				   <script src="js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
				   <script src="js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
				   <script src="js/jquery-1.9.1.js" crossorigin="anonymous"></script>
				   <!--<script src="js/Chart.min.js" crossorigin="anonymous"></script>-->
				  <!-- Load local Chart.js and plugin -->
    <script src="js/chart.min.js"></script>
    <script src="js/chartjs-plugin-datalabels.min.js"></script>
				   
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>		  
				   
				   
		    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

		    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">

		
		
    </head>
    <body class="sb-nav-fixed" style="background-color: #FFFFBB;">
 <?php include('includes/header.php');?>
 
		<!--sidebar-->
		
		<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php include('includes/sidebar.php');?>
            </div>
		
			
			
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h2 class="mt-4"><center><i>BUSINESS NAME REGISTRATION MANAGEMENT SYSTEM<br>ව්‍යාපාර නාම ලියාපදිංචි කිරීම් කළමණාකරන දත්ත පද්ධතිය</i></center></h2>
<!---->						
						<center>
										
										
		<!----calculation visitirs--->
		 <?php
//Active Registration
 $query=mysqli_query($conn,"select mid from tbl_reg_member where activation=1;");
$count_active=mysqli_num_rows($query);
 ?>                       


                        <div class="row m-t-25">
                          <div class="col-sm-6 col-lg-4">
                                <div class="overview-item overview-item--c2">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                     <i class="zmdi zmdi-account-o"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $count_active;?></h2>
                                                <span style="font-size:15.5px;">Active Registrations</span>
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
 

 <?php
//Inactive Registration
 $query2=mysqli_query($conn,"select mid from tbl_reg_member where activation=0;");
$count_Inactive=mysqli_num_rows($query2);
 ?>                       


                            <div class="col-sm-6 col-lg-4">
                                <div class="overview-item overview-item--c3">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-account-o"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $count_Inactive;?></h2>
                                                <span style="font-size:15.5px;">Inactive Registrations</span>
                                            </div>
                                        </div>
                                     
                                    </div>
                                </div>
                            </div>
    <?php
//Total Registrations
 $query3=mysqli_query($conn,"select mid from tbl_reg_member");
$count_total_reg=mysqli_num_rows($query3);
 ?>                       



 						
                            <div class="col-sm-6 col-lg-4">
                                <div class="overview-item overview-item--c1">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <!--<i class="zmdi zmdi-account-o"></i>-->
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $count_total_reg;?></h2>
                                                <span style="font-size:15.5px;">All Registrations</span>
                                            </div>
                                        </div>
                                   
                                    </div>
                                </div>
                            </div>
                        
                       
                        
                    </div>
		</center>
		
		
		<!---end calculation visitors-->								
										
             <!----pie chart--->       

 
 <?php
 // Count firms and individuals
$sql = "
    SELECT 
        SUM(CASE WHEN b_type = 1 THEN 1 ELSE 0 END) AS firm_count,
        SUM(CASE WHEN b_type = 2 THEN 1 ELSE 0 END) AS individual_count
    FROM tbl_reg_member
    WHERE activation = 1
";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$firm_count = $row['firm_count'];
$individual_count = $row['individual_count'];

$conn->close();
 
 ?>
 <div><center>
 <h2 style="text-align:center;">Firm vs Individual Members</h2>
    <canvas id="myPieChart" width="600" height="200"></canvas>
	</center>
 
 </div>
 
				 <!----end pie chart--->      				
			
						
<!---->						</div>
		
                       
                    
                        
                    
                </main>
              <?php
    include('includes/footer.php');
    
    ?>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
	<script>
        var ctx = document.getElementById('myPieChart').getContext('2d');
        var myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Firm', 'Individual'],
                datasets: [{
                    data: [<?php echo $firm_count; ?>, <?php echo $individual_count; ?>],
                    backgroundColor: ['#3498db', '#e74c3c'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Firm vs Individual Members'
                    }
                }
            }
        });
    </script>	
		
<!--<script>
var firm = <?php // echo $firm_count; ?>;
        var individual = <?php //echo $individual_count; ?>;
        var total = firm + individual;


        var ctx = document.getElementById('myPieChart').getContext('2d');
        var myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Firm', 'Individual'],
                datasets: [{
                    data: [<?php //echo $firm_count; ?>, <?php //echo $individual_count; ?>],
                    backgroundColor: ['#3498db', '#e74c3c'],
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
			datalabels: {
                        formatter: (value) => {
                            let percentage = (value / total * 100).toFixed(1) + "%";
                            return percentage;
                        },
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: 14
                        }
		},


                    title: {
                        display: true,
                        text: 'Firm vs Individual Members',
			font: { size: 18, weight: 'bold' }
                    }
                }
            },
plugins: [ChartDataLabels]
        });
    </script>-->
    </body>
</html>
<?php //} ?>