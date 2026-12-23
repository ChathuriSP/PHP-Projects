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

$eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT FirstName,EmpId,Department from  tblemployees where NIC=:eidemp";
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
                               
                        }} ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Leaves - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
       
        <style>
    .table td{
    	padding: 0.2rem !important;
        font-size: 13px;
       
    }
    .table th{
    	padding: 0.25rem !important;
        font-size: 13px;
        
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
                           <h4 class="mt-4 "> Leaves for Approval</h4>
                        
                       
                        <div class="bs-example">
                            <a href="leaves.php" class="btn btn-sm btn-info">All Leaves</a> 
                             
                            <a href="leave_for_approval.php"  class="btn btn-sm btn-primary" >For Aprroval</a>
                            <table align="right" width="28%" style="font-size: 10px;">
                                <tr>
                                <td style="background-color:#82d382" width="7%"></td><td>Approved</td>
                                <td style="background-color:#ed4848" width="7%"></td><td>Not Approved</td>
                                <td style="background-color:#ebb34b" width="7%"></td><td>Please Call</td>
                                <td style="background-color:#9cb2e5" width="7%"></td><td>Waiting</td>
                                </tr>
                            </table>
                        </div>
                       
                        <div class="card mb-4">
<!--                            <div class="card-header"><i class="fas fa-table mr-1"></i>DataTable Example</div>-->
                            <div class="card-body">
                                <div class="table-responsive">
                                      <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<!--                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">-->
                                        <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            
<!--                                                <th>#</th>-->
                                            <th>Employee</th>
                                            <th>Leave Type</th>
                                            <th>Days</th>
                                             <th>Date of <br>Commencing Leave</th>
                                            <th>Date of <br>Recuming Duties</th>
                                            
                                             <th>Description</th>
<!--                                             <th>Posting Date</th>-->
                                            <th >Admin Remak</th>
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php 
    
   
//	function dateDiff($date1, $date2) 
//	{
//	  $date1_ts = strtotime($date1);
//	  $date2_ts = strtotime($date2);
//	  $diff = $date2_ts - $date1_ts;
//	  return round($diff / 86400);
//	}
	
$status=0;
    $callstatus=3;
    
$sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblemployees.NIC,tblemployees.EmpId,tblemployees.id,tblleaves.LeaveType,tblleaves.PostingDate,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Status,tblleaves.Description from tblleaves join tblemployees on tblleaves.NIC=tblemployees.NIC where (tblleaves.Status=:status or tblleaves.Status=:callstatus) and tblleaves.approve_officer=:EmpID order by lid desc";
$query = $dbh -> prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':callstatus',$callstatus,PDO::PARAM_STR);
$query->bindParam(':EmpID',$EmpID,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{        
       $date1=$result->FromDate;
	$date2=$result->ToDate;
	$dateDiff=$result->leave_days;
      ?>  
       <tr>
<!--                                            <td> <b><?php //echo htmlentities($cnt);?></b></td>-->
                                               <td><a href="leavesemployees.php?empid=<?php echo htmlentities($result->NIC);?>" target="_blank"><?php echo htmlentities($result->FirstName." ".$result->LastName);?>(<?php echo htmlentities($result->EmpId);?>)</a></td>
                                              <td> <a href="leave-details.php?leaveid=<?php echo htmlentities($result->lid);?>&NIC=<?php echo htmlentities($result->NIC);?>" ><i class=" fa fa-eye"></i> &nbsp;&nbsp;&nbsp;<?php echo htmlentities($result->LeaveType);?></a></td>
                                              <td align="center"><?php echo $dateDiff;?> </td>
                                            <td><?php echo htmlentities($result->FromDate);?></td>
                                            <td><?php echo htmlentities($result->ToDate);?></td>
                                             <td><?php echo htmlentities($result->Description);?></td>
<!--                                            <td><?php //echo htmlentities($result->PostingDate);?></td>-->
                                           
                                        <?php
                                        $stats=$result->Status;
                                        if($stats==1){$color='#82d382'; } 
                                        if($stats==2)  { $color='#ed4848';  }
                                        if($stats==3)  {  $color='#ebb34b'; } 
                                        if($stats==0)  { $color='#9cb2e5';  } 

                                            ?>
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
                                         <?php $cnt++;} }?>
                                          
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