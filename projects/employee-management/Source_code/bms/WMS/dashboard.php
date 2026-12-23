<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>WMS - Dashboard</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        <style>
    .table td{
    	padding: 0.2rem !important;
       
    }
    .table th{
    	padding: 0.25rem !important;
        
    }
    .table-responsive{
        font-size: 13px;
    }
    .bs-example{
    	margin: 20px;
    }
    
</style>
    </head>
    
    <body class="sb-nav-fixed">
    <?php
         include('includes/header.php');
    ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
            <?php
         
        include('includes/sidebar.php');
    ?>
       </div>  
               <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h3 class="mt-2">Dashboard</h3>
    <?php
    
//--------------------------------Leave Count------------------------------------------
    $eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT * from  tblemployees where NIC=:eidemp";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp->bindParam(':eidemp',$eidemp,PDO::PARAM_STR);
$queryemp->execute();
$resultsemp=$queryemp->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryemp->rowCount() > 0)
{
foreach($resultsemp as $resultemp)
{               
            $EmpName=$resultemp->FirstName;
            $EmpID=$resultemp->EmpId;
            $EmpDep=$resultemp->Department;
            $Emprole=$resultemp->roleId;
                       
 }
} 
  
    //====================================PRINCIPAL DASHBOARD======================
    if($Emprole==1){
      ////----waiting for approval leaves-------------------------  
         $queryleave=mysqli_query($conn,"select * from tbl_leave where leave_status=0;");
$count_today_leavess=mysqli_num_rows($queryleave);
        
       ////----end waiting for approval leaves-------------------------  
	   
	   ////----waiting for approval orders-------------------------  
         $queryorders=mysqli_query($conn,"select * from tblstores_order where status=0 and issue_status=0;");
$count_today_orders=mysqli_num_rows($queryorders);
        
       ////----end waiting for approval orders-------------------------  
 
        ?>
     <div class="row">
                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body"><a href="#" class="text-white stretched-link">Leaves</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                       <span class="small"> Waiting for Leaves Approval</span>
                                        <div class="text-white"> <?php echo $count_today_leavess;?></div>
                                    </div>
                                </div>
                            </div>
							
							<div class="col-xl-4 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body"><a href="manage_visitors.php" class="text-white stretched-link">Orders</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <span class="small">Waiting for Orders Approval</span>
                                        <div class="text-white"> <?php echo $count_today_orders;?></div>
                                    </div>
                                </div>
                            </div>
							
							
                        </div> 

<!--==========================================================================================================================-->
                        <!--  <div class="row">
                                <div class="col-sm-6">

                                    <div class="card mb-4">
                                        
                                          <div class="card-body">
                                              <h4>Leaves</h4>
                                                <div class="table-responsive">
                                    
                                                    <table class="table table-bordered"  width="100%" cellspacing="0" id='dataTable1'>
                                                        <thead>
                                                        <tr>
                                                            <th>Names</th>    
                                                            <th>Today Leaves</th>    
                                                        </tr>
                                                        </thead>
                                                        
                                                         <tbody>
        <?php
//        
//         $retdletters11=mysqli_query($conn,"SELECT COUNT(tbl_leave.leave_id) AS count where  date(tbl_leave.ToDate)=CURDATE()");
//         while($fech_rowletter11=mysqli_fetch_array($retdletters11)){
//             $dep_id11=$fech_rowletter11['Department'];
//                        $queryde11=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$dep_id11'");
//                        $fech_rowde11=mysqli_fetch_array($queryde11);
        ?>                                                        
                                                            <tr>
                                                            <?php
                                                               // if($dep_id11!=''){?>
                                                                <td>
                                                                <a class="modalLink" href="#LEAVEInfo"  data-id="<?php //echo $dep_id11; ?>-LEAVE" data-toggle="modal">
                                                                    <?php //echo $fech_rowde11['DepartmentName']; ?>
                                                                    </a>
                                                                </td>
                                                                <?php  //}?>
                                                            <td><?php //echo $fech_rowletter11['count']; ?></td>
                                                            </tr>        
        <?php
        // }
        ?>
                                                        </tbody>
                                                        
                                                    
                                                     </table>
                                              </div>
                                        </div>
                                    </div>
                              </div>-->
                           <!-- Modal -->
 
 
                        
<?php                        
    }
    ///==============================end Principal DASHBOARD =======================================
    else{
    
    $Lnic=$_SESSION['alogin'];
  $numDaysCA=0;
    $numDaysME=0;
    $numDaysOTH=0;
    $numDaysOT=0;
$sqlnic ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Casual' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynic = $dbh -> prepare($sqlnic);
$querynic->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynic->execute();
$resultsnic=$querynic->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynic->rowCount() > 0)
{
foreach($resultsnic as $resultnic)
{ 
 
 $numDC=$resultnic->leave_days;
    $numDaysCA=$numDaysCA+$numDC;
}
}

    $sqlnicme ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Medical' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynicme = $dbh -> prepare($sqlnicme);
$querynicme->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynicme->execute();
$resultsnicme=$querynicme->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynicme->rowCount() > 0)
{
foreach($resultsnicme as $resultnicme)
{ 
    
    $numDM=$resultnicme->leave_days;
    $numDaysME=$numDaysME+$numDM;
}
}
   
    $sqlnicOT ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Duty' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynicOT = $dbh -> prepare($sqlnicOT);
$querynicOT->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynicOT->execute();
$resultsnicOT=$querynicOT->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynicOT->rowCount() > 0)
{
foreach($resultsnicOT as $resultnicOT)
{ 
    
    $numDOT=$resultnicOT->leave_days;
    $numDaysOT=$numDaysOT+$numDOT;
}
}
    $sqlnicOTH ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Other' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynicOTH = $dbh -> prepare($sqlnicOTH);
$querynicOTH->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynicOTH->execute();
$resultsnicOTH=$querynicOTH->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynicOTH->rowCount() > 0)
{
foreach($resultsnicOTH as $resultnicOTH)
{ 
    
    $numDOTH=$resultnicOTH->leave_days;
    $numDaysOTH=$numDaysOTH+$numDOTH;
}
}

  ////---------------------------------End Leave Count -------------------------------------------- 
 
    ?>
                
                        <div class="row">
                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body"><a href="Leave/manageleave.php" class="text-white stretched-link">My Leave</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                       <span class="small">Casual</span>
                                        <div class="text-white"> <?php echo $numDaysCA;?></div>
                                       <span class="small">Medical</span>
                                        <div class="text-white"><?php echo $numDaysME;?></div>
                                       <span class="small">Duty</span>
                                        <div class="text-white"><?php echo $numDaysOT;?></div>

                                       <span class="small">Other</span>
                                        <div class="text-white"><?php echo $numDaysOTH;?></div>
                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                          
                            <div class="col-xl-12">
                                <div class="card mb-4">
                                    <div class="card-header"><i class="fas fa-chart-bar mr-1"></i>My Leave Chart</div>
                                    <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                        </div>
            <?php }?>
                    </div>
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
<!--        <script src="assets/demo/chart-area-demo.js"></script>-->
<!--        <script src="assets/demo/chart-bar-demo.js"></script>-->
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
        
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['job', 'Complete'],
             <?php
        ?>
        var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
        chart.draw(data, options);
      }
    </script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
   

        
       <script type="text/javascript">
            
$('.modalLink').click(function(){
    var lid=$(this).attr('data-id');
   
    $.ajax({url:"veiwINFO.php?depid="+lid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
         <script>
        
        var ctx = document.getElementById("myBarChart");
var myLineChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"],
    datasets: [{
      label: "Leave",
      backgroundColor: "rgba(2,117,216,1)",
      borderColor: "rgba(2,117,216,1)",
      data: [<?php 
   for($i=1;$i<=12;$i++){
          $sqlnicchart =mysqli_query($conn,"SELECT SUM(leave_days) as allLeave from tbl_leave where nic='$Lnic' and YEAR(FromDate)=YEAR(CURDATE()) and MONTH(FromDate)='$i' and leave_status=2");  
        $fech_allLeave=mysqli_fetch_array($sqlnicchart);
       
       echo $fech_allLeave['allLeave'].',';
   }
    ?>],
    }],
  },
  options: {
    scales: {
      xAxes: [{
        time: {
          unit: 'month'
        },
        gridLines: {
          display: false
        },
        ticks: {
          maxTicksLimit: 12
        }
      }],
      yAxes: [{
        ticks: {
          min: 0,
          max: 10,
          maxTicksLimit: 20
        },
        gridLines: {
          display: true
        }
      }],
    },
    legend: {
      display: false
    }
  }
});
        </script>
    </body>
</html>
<?php } ?>