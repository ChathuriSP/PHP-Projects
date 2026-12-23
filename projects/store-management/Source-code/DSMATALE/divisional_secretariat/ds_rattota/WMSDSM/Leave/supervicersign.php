<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
    
$eid=$_SESSION['alogin'];
$sqlemp = "SELECT FirstName,EmpId,Department from  tblemployees where NIC=:eid";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp->bindParam(':eid',$eid,PDO::PARAM_STR);
$queryemp->execute();
$resultsemp=$queryemp->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryemp->rowCount() > 0)
{
foreach($resultsemp as $resultemp)
{               
            $EmpName=$resultemp->FirstName;
            $EmpDep=$resultemp->Department;
                               
                        }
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
        <title>Leave History - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
              <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script type="text/javascript">
        $(document).ready(function() {
	$('#example').DataTable();
} );

	</script>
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
                           <h4 class="mt-4 ">Supervicing </h4>
                      
                       
                        <div class="card mb-4">
<!--                            <div class="card-header"><i class="fas fa-table mr-1"></i>DataTable Example</div>-->
                            <div class="card-body">
                                <div class="table-responsive">
                                   <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr style="background-color:#c2c2c7">
                                            
                                         <th>Employee</th>
                                            <th>Leave Type</th>
                                            <th>Leave</th>
                                            
                                             <th>Date of <br>Commencing Leave</th>
                                            <th>Date of <br>Recuming Duties</th>
                                            <th >Reason</th>
                                              <th>Supervisor Status</th>
                                            <th>Approval</th>
                                           
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                           <?php 
//    
//    function dateDiff($date1, $date2) 
//	{
//	  $date1_ts = strtotime($date1);
//	  $date2_ts = strtotime($date2);
//	  $diff = $date2_ts - $date1_ts;
//	  return round($diff / 86400);
//	}
    
$eid=$_SESSION['alogin'];
    
    
    $query2e=mysqli_query($conn,"select EmpId from tblemployees where NIC='$eid'"); 
    $fech=mysqli_fetch_array($query2e);
    
    $empID=$fech['EmpId'];
    
$sql = "select EmpId,NIC from tblemployees where supervise=:empID and Department=:EmpDep";
$query = $dbh -> prepare($sql);
$query->bindParam(':empID',$empID,PDO::PARAM_STR);
$query->bindParam(':EmpDep',$EmpDep,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{    
    $NIC=$result->NIC;
    
    $sql2=mysqli_query($conn,"SELECT * from tblleaves where NIC='$NIC'");
     $rowCount=mysqli_num_rows($sql2);
    $fech_rowd2e=mysqli_fetch_array($sql2);
    
    $date1=$fech_rowd2e['FromDate'];
	$date2=$fech_rowd2e['ToDate'];
   
	$dateDiff=$result->leave_days;    
                                            if($rowCount>0 && $fech_rowd2e['SupervicerStatus']==0){
                                                $ECODE=$fech_rowd2e['NIC'];
                                             $queryemp=mysqli_query($conn,"select * from tblemployees where NIC='$ECODE'"); 
                                                $fech_rowdemp=mysqli_fetch_array($queryemp);
                                            ?> 
                                                    <tr>
                                    <td><a href="leave-details.php?leaveid=<?php echo $fech_rowd2e['id'];?>&NIC=<?php echo htmlentities($result->NIC);?>" ><i class="fa fa-edit"></i> &nbsp;&nbsp;&nbsp;<?php echo $fech_rowdemp['FirstName'];?>(<?php echo htmlentities($result->EmpId);?>)</a></td>
                                              <td><?php echo $fech_rowd2e['LeaveType'];?></td>
                                              <td align="center"><?php echo $dateDiff;?> </td>
                                            <td><?php echo $fech_rowd2e['FromDate'];?></td>
                                            <td><?php echo $fech_rowd2e['ToDate'];?></td>
                                             <td><?php echo $fech_rowd2e['Description'];?></td>
                                           
                                        <?php
                                        $stats=$fech_rowd2e['Status'];
                                        if($stats==1){$color='#82d382'; } 
                                        if($stats==2)  { $color='#ed4848';  }
                                        if($stats==3)  {  $color='#ebb34b'; } 
                                        if($stats==0)  { $color='#9cb2e5';  } 
                                        $actstats=$fech_rowd2e['SupervicerStatus'];
                                         if($actstats==1) {$actcolor='#82d382'; } 
                                        if($actstats==2)  { $actcolor='#ed4848';  }
                                        if($actstats==3)  {  $actcolor='#ebb34b'; } 
                                        if($actstats==0)  { $actcolor='#9cb2e5';  } 

                                            ?>
                                                <td style="background-color:<?php echo $actcolor; ?>"><?php 
                                                if($actstats==1){ ?>
                                                 <span style="color: white">Sign</span>
                                                 <?php } if($actstats==2)  {  ?>
                                                <span style="color: white">Not Sign</span>
                                                 <?php }if($actstats==3)  {  ?>
                                                <span style="color: white">Please Call for Sign</span>
                                                 <?php } if($actstats==0)  { ?>
                                                 <span style="color: white">waiting for Sign</span>
                                           
                                                 <?php } ?>

                                              <td style="background-color:<?php echo $color; ?>"><?php 
                                                if($stats==1){ ?>
                                                 <span style="color: white">Approved</span>
                                                 <?php } if($stats==2)  {  ?>
                                                <span style="color: white">Not Approved</span>
                                                 <?php }if($stats==3)  {  ?>
                                                <span style="color: white">Please Call for Approval</span>
                                                 <?php } if($stats==0)  { ?>
                                                 <span style="color: white">waiting for approval</span>
                                           
                                                 <?php } ?>



                                             </td>
                                             
                                    </tr>
                                 
                                         <?php $cnt++;
                                            
                                            } }}?>
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
 <!------ Footer------->               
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
    </body>
</html>
<?php } ?>