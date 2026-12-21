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
	<!---->		
	
	            <div id="layoutSidenav_content">
                <main> <div>
                    <div class="container-fluid"><center>
                        <h2 class="mt-4"><center><i>RECORD ROOM MANAGEMENT SYSTEM<br>ලේඛනාගාර කළමණාකරන දත්ත පද්ධතිය</i></center></h2>
<!---->						
						
										
										
		<!----calculation--->
			 <?php
//Active Records
 $query=mysqli_query($conn,"select tbl_record_id from tbl_record where destroyed=2;");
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
                                                <span style="font-size:15.5px;">Active Records</span>
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
 

 <?php
//Destroyed Records
 $query2=mysqli_query($conn,"select tbl_record_id from tbl_record where destroyed=1;");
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
                                                <span style="font-size:15.5px;">Destroyed Records</span>
                                            </div>
                                        </div>
                                     
                                    </div>
                                </div>
                            </div>
    <?php
//Total records
 $query3=mysqli_query($conn,"select tbl_record_id from tbl_record");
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
                                                <span style="font-size:15.5px;">Total Records</span>
                                            </div>
                                        </div>
                                   
                                    </div>
                                </div>
                            </div>
                        
                       
                        
                    
	
		
		
		<!---end calculation visitors-->								
										
             <!----pie chart--->       

 
 <?php
 // Count records as section


$sql = "
    SELECT 
        SUM(CASE WHEN section = 1 THEN 1 ELSE 0 END) AS Admin,
        SUM(CASE WHEN section = 2 THEN 1 ELSE 0 END) AS Account,
        SUM(CASE WHEN section = 3 THEN 1 ELSE 0 END) AS Planning,
        SUM(CASE WHEN section = 4 THEN 1 ELSE 0 END) AS Land,
        SUM(CASE WHEN section = 5 THEN 1 ELSE 0 END) AS Samurdhi,
        SUM(CASE WHEN section = 6 THEN 1 ELSE 0 END) AS Field,
        SUM(CASE WHEN section = 7 THEN 1 ELSE 0 END) AS Social_dev,
        SUM(CASE WHEN section = 8 THEN 1 ELSE 0 END) AS IT_Media,
        SUM(CASE WHEN section = 9 THEN 1 ELSE 0 END) AS NIC,
        SUM(CASE WHEN section = 10 THEN 1 ELSE 0 END) AS Registrar
    FROM tbl_record
    WHERE destroyed = 2
";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$Admin = $row['Admin'];
$Account = $row['Account'];
$Planning = $row['Planning'];
$Land = $row['Land'];
$Samurdhi = $row['Samurdhi'];
$Field = $row['Field'];
$Social_dev = $row['Social_dev'];
$IT_Media = $row['IT_Media'];
$NIC = $row['NIC'];
$Registrar = $row['Registrar'];

$conn->close();
 
 ?>
<!--<div style="width:400px; height:300px; margin:auto;">
    <canvas id="myPieChart"></canvas>
</div>-->


<?php
$totalRecords = $Admin + $Account + $Planning + $Land + $Samurdhi +
                $Field + $Social_dev + $IT_Media + $NIC + $Registrar;
?>

<div class="mt-4"
     style="display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            width:100%;">

    <!-- Heading -->
   

    <?php if($totalRecords > 0) { ?>

        <!-- Pie Chart -->
        <div style="width:400px; height:300px;">
            <canvas id="myPieChart"></canvas>
        </div>

    <?php } else { ?>

        <!-- No Records Message -->
        <div style="padding:40px;">
		 <h2 style="margin-bottom:20px;">
        Active Records Section Wise
    </h2>
            <h4 style="color:red;">
                There are no records to display
            </h4>
        </div>

    <?php } ?>

</div>
				 <!----end pie chart--->      				
			
						
			</div>
		
                   </center>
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
        labels: [
            'Admin',
            'Account',
            'Planning',
            'Land',
            'Samurdhi',
            'Field',
            'Social Development',
            'IT & Media Unit',
            'NIC',
            'Registrar'
        ],

        datasets: [{
            data: [
                <?php echo $Admin; ?>,
                <?php echo $Account; ?>,
                <?php echo $Planning; ?>,
                <?php echo $Land; ?>,
                <?php echo $Samurdhi; ?>,
                <?php echo $Field; ?>,
                <?php echo $Social_dev; ?>,
                <?php echo $IT_Media; ?>,
                <?php echo $NIC; ?>,
                <?php echo $Registrar; ?>
            ],

            backgroundColor: [
                '#3498db',
                '#e74c3c',
                '#F5C227',
                '#008C00',
                '#D20069',
                '#5B27F5',
                '#D327F5',
                '#F58427',
                '#59595E',
                '#920311'
            ]
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        legend: {
            position: 'right'
        },

        title: {
            display: true,
            text: 'Active Records Section Wise',
            fontSize: 20
        }
    }
});
</script>
		
		
		
		
    </body>
</html>
<?php //} ?> 