<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
include_once('../../sms/ESMSWS.php');
include_once('../../sms/pass.php');
mysqli_set_charset($conn,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
    $xeid=$_SESSION['alogin'];
     $EmpDep='';$EmpName='';
    $sqlemp = "SELECT FirstName,EmpId,Department,Phonenumber,roleId from  tblemployees where NIC=:xeid";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp->bindParam(':xeid',$xeid,PDO::PARAM_STR);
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
            $EmpMobile=$resultemp->Phonenumber;
            $Emprole=$resultemp->roleId;
                               
}}
    
      date_default_timezone_set('Asia/Colombo');
if(isset($_POST['apply']))
{
$empid=$_SESSION['alogin'];
 $leavetype=$_POST['leavetype'];
$fromdate=$_POST['fromdate'];  
$fromdate=date("Y-m-d",strtotime($_POST['fromdate']));  
$todate=$_POST['todate'];
$description=$_POST['description'];  
$acting_empID=$_POST['acting'];  
$num_days=$_POST['numdays'];  
$halfday=$_POST['halfday'];
$app_officer=$_POST['app_officer'];
$supervisor=$_POST['supervice'];
    
    $leaveDays=0;
    if($halfday==0.5){
        (float)$leaveDays=(int)$num_days+(float)$halfday;
    }
    else{
      $leaveDays=$num_days;
    }
$status=0;
$isread=0;
    
if($fromdate > $todate){
                $error="ToDate should be greater than FromDate";
           }
$sqlallpy="INSERT INTO tblleaves(LeaveType,leave_days,ToDate,FromDate,Description,Status,IsRead,NIC,acting_empID,approve_officer) VALUES(:leavetype,:leaveDays,:todate,:fromdate,:description,:status,:isread,:empid,:acting_empID,:app_officer)";
$query = $dbh->prepare($sqlallpy);
$query->bindParam(':leavetype',$leavetype,PDO::PARAM_STR);
$query->bindParam(':leaveDays',$leaveDays,PDO::PARAM_STR);
$query->bindParam(':fromdate',$fromdate,PDO::PARAM_STR);
$query->bindParam(':todate',$todate,PDO::PARAM_STR);
$query->bindParam(':description',$description,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':isread',$isread,PDO::PARAM_STR);
$query->bindParam(':empid',$empid,PDO::PARAM_STR);
$query->bindParam(':acting_empID',$acting_empID,PDO::PARAM_STR);
$query->bindParam(':app_officer',$app_officer,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
 
if($sqlallpy)
{
    
        $actingEEsearchsub=mysqli_query($conn,"select * from tblemployees where EmpId='$acting_empID'");
        $actingEErowsssub=mysqli_fetch_array($actingEEsearchsub);
        $actingEEsubemp=$actingEErowsssub['FirstName'];
        $actingEEsubempMoble=$actingEErowsssub['Phonenumber'];
    
        $supEEsearchsub=mysqli_query($conn,"select * from tblemployees where EmpId='$supervisor'");
        $supEErowsssub=mysqli_fetch_array($supEEsearchsub);
        $supEEsubemp=$supEErowsssub['FirstName'];
        $supEEsubempMoble=$supEErowsssub['Phonenumber'];
    
        $appEEsearchsub=mysqli_query($conn,"select * from tblemployees where EmpId='$app_officer'");
        $appEErowsssub=mysqli_fetch_array($appEEsearchsub);
        $appEEsubemp=$appEErowsssub['FirstName'];
        $appEEsubempMoble=$appEErowsssub['Phonenumber'];
        

 $applysms='Your Leave was submitted'; 
 $actingsms='You have a request from '.$EmpName.' to sign acting.'; 
 $supervicersms='You have a request from '.$EmpName.' to sign supervision.'; 
 $approveofficersms='You have a request from '.$EmpName.' to sign for leave approval.'; 
 
$session=createSession('',$smsuser,$smspwd,'');
$applysts=sendMessages($session,'GA MATALE',$applysms,array($EmpMobile),0); // 1 for promotional messages, 0 for normal message 
$acsts=sendMessages($session,'GA MATALE',$actingsms,array($actingEEsubempMoble),0); // 1 for promotional messages, 0 for normal message 
$supsts=sendMessages($session,'GA MATALE',$supervicersms,array($supEEsubempMoble),0); // 1 for promotional messages, 0 for normal message 
$appsts=sendMessages($session,'GA MATALE',$approveofficersms,array($appEEsubempMoble),0); // 1 for promotional messages, 0 for normal message 
closeSession($session);
    $msg="Leave applied successfully";
//  header("Location: manageleave.php");
    unset($_POST);
    header("Location: ".$_SERVER['PHP_SELF']);
//unset($_REQUEST);
}
else 
{
$error="Something went wrong. Please try again";
}
    

}
    
    
    if(isset($_POST['EDIT']))
{
$lid=intval($_GET['lid']);    
 $leavetype=$_POST['leavetype'];
$fromdate=$_POST['fromdate'];  
$fromdate=date("Y-m-d",strtotime($_POST['fromdate']));  
$todate=$_POST['todate'];
$description=$_POST['description'];  
$acting_empID=$_POST['acting'];  
$approve_officer=$_POST['app_officer'];  
        $num_days=$_POST['numdays'];  
$halfday=$_POST['halfday'];
$status=0;
$isread=0;
        
        $leaveDays=0;
    if($halfday==0.5){
        (float)$leaveDays=(int)$num_days+(float)$halfday;
    }
    else{
      $leaveDays=$num_days;
    }
if($fromdate > $todate){
                $error="ToDate should be greater than FromDate ";
           }
//$deptcode=$_POST['deptcode'];   
$sql="update tblleaves set LeaveType=:leavetype,leave_days=:leaveDays,ToDate=:todate,FromDate=:fromdate,Description=:description,acting_empID=:acting_empID,approve_officer=:approve_officer where id=:lid";
$query = $dbh->prepare($sql);

$query->bindParam(':leaveDays',$leaveDays,PDO::PARAM_STR);
$query->bindParam(':leavetype',$leavetype,PDO::PARAM_STR);
$query->bindParam(':fromdate',$fromdate,PDO::PARAM_STR);
$query->bindParam(':todate',$todate,PDO::PARAM_STR);
$query->bindParam(':description',$description,PDO::PARAM_STR);

$query->bindParam(':lid',$lid,PDO::PARAM_STR);
$query->bindParam(':acting_empID',$acting_empID,PDO::PARAM_STR);
$query->bindParam(':approve_officer',$approve_officer,PDO::PARAM_STR);
$query->execute();
$msg="Leave updated Successfully";
        
        
}

    if(isset($_GET['del']))
{
$id=$_GET['del'];
$sql = "delete from  tblleaves  WHERE id=:id";
$query = $dbh->prepare($sql);
$query -> bindParam(':id',$id, PDO::PARAM_STR);
$query -> execute();
$msg="Leave record deleted";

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
        <title>Leave - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
<!--        <link href="css/styles2.css" rel="stylesheet" />-->
        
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
                           <h4 class="mt-4 ">Leave</h4>
                        <div class="bs-example">
    <!-- Button HTML (to Trigger Modal) -->
    <a href="#myModalAPPLY" role="button" class="btn btn-sm btn-success" data-toggle="modal">+ Apply Leave</a>
    
                            <table align="right" width="28%" style="font-size: 10px;">
                                <tr>
                                <td style="background-color:#82d382" width="7%"></td><td>Approved</td>
                                <td style="background-color:#ed4848" width="7%"></td><td>Not Approved</td>
                                <td style="background-color:#ebb34b" width="7%"></td><td>Please Call</td>
                                <td style="background-color:#9cb2e5" width="7%"></td><td>Waiting</td>
                                </tr>
                            </table>
                            
    <!-- Modal HTML -->
    <div id="myModalAPPLY" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                                     <?php 

     
$sql = "SELECT * from tblemployees where NIC=:xeid";
$query = $dbh -> prepare($sql);
$query->bindParam(':xeid',$xeid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
    
{              
                        $empsupervice=$result->supervise;
                         $query2e=mysqli_query($conn,"select * from tblemployees where EmpId='$empsupervice'"); 
                        $fech_rowd2e=mysqli_fetch_array($query2e);
             
      $eidemp=$result->supervise;
   
           
                ?>  
                       
                                        <form id="example-form" method="post" name="addemp">
                                          
                                <div class="modal-header">
                                    <h5 class="modal-title">Apply Leave</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
  
                                              <div class="form-row">
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="fromdate">අධීත්ෂණ නිලධාරී</label>
                                                        <input class="form-control" type="text"  name="supervice" value="<?php echo htmlentities($result->supervise);?>"  hidden />
                                                        
                                                        <input class="form-control" type="text"  name="superviceName" value="<?php echo $fech_rowd2e['FirstName'];?>" readonly />
                                                    </div>
                                                </div>
                                                   <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">වැඩ බලන නිලධාරී</label>
                                                     
                                                    <select  class="form-control" id="acting" name="acting" autocomplete="off" >
                                                        <option value="0">Officer Acting</option>
                                                        <?php 
                                                            if($Emprole!=13 && $Emprole>4){
   
                                                        $sqlsu = "SELECT * from tblemployees WHERE roleId>5 and roleId<13 and Department=:EmpDep and NIC<>:xeid";
                                                        $querysu = $dbh -> prepare($sqlsu);
                                                        $querysu->bindParam(':EmpDep',$EmpDep,PDO::PARAM_STR);
                                                        $querysu->bindParam(':xeid',$xeid,PDO::PARAM_STR);
                                                        $querysu->execute();
                                                        $resultssu=$querysu->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($querysu->rowCount() > 0)
                                                        {
                                                        foreach($resultssu as $resultsu)
                                                        {  
                                                        if(($resultsu->id)!=1){?>                                            
                                                        <option value="<?php echo htmlentities($resultsu->EmpId);?>"><?php echo htmlentities($resultsu->FirstName);?></option>
                                                            <?php }}}
                                                            }
                                                        else if($Emprole<4){
                                                            $sqlsu11 = "SELECT * from tblemployees WHERE roleId<4 and Department=:EmpDep and NIC<>:xeid";
                                                        $querysu11 = $dbh -> prepare($sqlsu11);
                                                        $querysu11->bindParam(':EmpDep',$EmpDep,PDO::PARAM_STR);
                                                        $querysu11->bindParam(':xeid',$xeid,PDO::PARAM_STR);
                                                        $querysu11->execute();
                                                        $resultssu11=$querysu11->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($querysu11->rowCount() > 0)
                                                        {
                                                        foreach($resultssu11 as $resultsu11)
                                                        {  
                                                        if(($resultsu11->id)!=1){?>                                            
                                                        <option value="<?php echo htmlentities($resultsu11->EmpId);?>"><?php echo htmlentities($resultsu11->FirstName);?></option>
                                                            <?php }}}
                                                        }
                                                        else{
                                                            
                                                        $sqlsu1 = "SELECT * from tblemployees WHERE roleId=13 and NIC<>:xeid";
                                                        $querysu1 = $dbh -> prepare($sqlsu1);
                                                        $querysu1->bindParam(':EmpDep',$EmpDep,PDO::PARAM_STR);
                                                        $querysu1->bindParam(':xeid',$xeid,PDO::PARAM_STR);
                                                        $querysu1->execute();
                                                        $resultssu1=$querysu1->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($querysu1->rowCount() > 0)
                                                        {
                                                        foreach($resultssu1 as $resultsu1)
                                                        {  
                                                        if(($resultsu1->id)!=1){?>                                            
                                                        <option value="<?php echo htmlentities($resultsu1->EmpId);?>"><?php echo htmlentities($resultsu1->FirstName);?></option>
                                                            <?php }}}
                                                        }
                                                        ?>
                                                        </select>
                                                    </div>
                                                </div> 
                                                
                                            </div>
                                            <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">නිවාඩු අනුමත කරන නිලධාරී</label>
                                                      
                                                    <select  class="form-control" id="app_officer" name="app_officer" autocomplete="off" >
                                                        <option value="0">Leave Approve Officer</option>
                                                        <?php $sqlapr = "SELECT * from tblemployees WHERE roleId<5 or roleId=11";
                                                        $queryapr = $dbh -> prepare($sqlapr);
                                                        $queryapr->execute();
                                                        $resultsapr=$queryapr->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($queryapr->rowCount() > 0)
                                                        {
                                                        foreach($resultsapr as $resultapr)
                                                        {  
                                                        if(($resultapr->id)!=1){?>                                            
                                                        <option value="<?php echo htmlentities($resultapr->EmpId);?>"><?php echo htmlentities($resultapr->FirstName);?></option>
                                                            <?php }}} ?>
                                                        </select>
                                                    </div>
                                                </div> 
                                            </div>
                                            <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="inputFirstName">නිවාඩුව</label>
                                                        <select class="form-control" name="leavetype" autocomplete="off">
                                                <option value="">Select leave type...</option>
                                                <?php $sql = "SELECT  LeaveType from tblleavetype";
                                                $query = $dbh -> prepare($sql);
                                                $query->execute();
                                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt=1;
                                                if($query->rowCount() > 0)
                                                {
                                                foreach($results as $result)
                                                {   ?>                                            
                                                <option value="<?php echo htmlentities($result->LeaveType);?>"><?php echo htmlentities($result->LeaveType);?></option>
                                                <?php }} ?>
                                                </select>
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                           
                                        
                                                <div class="form-row">
                                                      <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="numdays">නිවාඩු ඉල්ලා සිටින දින ගණන&nbsp;&nbsp;<input class="col-md-3 " type="text"  name="numdays"  /></label>
<!--                                                        <input class="form-control col-md-4" type="number"  name="numdays"  />-->
                                                    </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="fromdate">Half Day&nbsp;&nbsp; <input  type="checkbox"  name="halfday" value="0.5" /> </label>
<!--                                                        <input class="form-control" type="checkbox"  name="halfday" value="0.5" />Half Day-->
                                                    </div>
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    
                                                     <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="fromdate">නිවාඩුව පටන් ගන්නා දිනය</label>
                                                        <input class="form-control" type="date"  name="fromdate" class="masked" type="text" data-inputmask="'alias': 'date'" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="todate">නැවත සේවයට පැමිණෙන දිනය</label>
                                                        <input class="form-control" type="date"  name="todate" class="masked" type="text" data-inputmask="'alias': 'date'" required/>
                                                    </div>
                                                </div>
                                            </div>
                                                <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="birthdate">නිවාඩුව ඉල්ලීමට හේතුව</label>
                                                        <textarea id="textarea1" name="description"class="form-control" length="500" rows="1"  cols="5" required></textarea>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                            
                                        
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="apply" id="apply" class="btn btn-primary ">Apply</button>
                </div>
                </form>
                                  <?php }}?>
            </div>
        </div>
    </div>
</div>
                        
                        
                        <!------------------------modal2-------------------------------->

                       <!-- Modal HTML -->
<div id="myModal2" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
           
        </div>
    </div>
</div>
                        
                        <!---------------------------/Modal2---------------------------------->
                         <div class="table-responsive" align="center" style="display: none" id="LeaveTypeTable">  
<?php
    $eid=$_SESSION['alogin'];
    
   
$sqlCurLeave = "SELECT * from tblleaves where NIC=:eid ORDER by PostingDate DESC";
    ?>
                           </div>
                                    
                                    
                                    <div class="card mb-4">

                            <div class="card-body">
                                
                                <div class="table-responsive">
                                   <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                    <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        
                                        <thead>
                                              <tr style="background-color:#c2c2c7">
                                            
                                            <th>Leave Type</th>
                                            <th>Days</th>
                                            <th>Date of <br>Commencing Leave</th>
                                            <th>Date of <br>Recuming Duties</th>                                       
                                             <th>Description</th>
                                            <th >Admin Remark</th>
                                            
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                           <?php
//   function dateDiff($date1, $date2) 
//	{
//	  $date1_ts = strtotime($date1);
//	  $date2_ts = strtotime($date2);
//	  $diff = $date2_ts - $date1_ts;
//	  return round($diff / 86400);
//	}
$eid=$_SESSION['alogin'];
    
        $sqlLeave = "SELECT * from tblleaves where NIC=:eid ORDER by PostingDate DESC";
    

$query = $dbh -> prepare($sqlLeave);
$query->bindParam(':eid',$eid,PDO::PARAM_STR);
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
//    $dateDiff= dateDiff($date1, $date2);
                                            ?>  
                                          <tr>
<!--                                            <td> <b><?php //echo htmlentities($cnt);?></b></td>-->
                                              
                                              <td> <a href="leave-details.php?leaveid=<?php echo htmlentities($result->id);?>&NIC=<?php echo htmlentities($result->NIC);?>" ><?php echo htmlentities($result->LeaveType);?></a></td>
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
                                            <a class="modalLink" href="#myModal2"  data-id="<?php echo htmlentities($result->id);?>" data-toggle="modal" > 
                                                <i class=" fa fa-edit" style="color:#f2da23;"></i>
                                                  </a>
                                           <a href="manageleave.php?del=<?php echo htmlentities($result->id);?>" onclick="return confirm('Do you want to delete');">
                                               <i class="fa fa-trash" style="color:#fc3a3a;"></i>
                                           </a>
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
        <script>
$('.modalLink').click(function(){
    var lid=$(this).attr('data-id');
   
    $.ajax({url:"leave_edit.php?lid="+lid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
    </body>
</html>
<?php } ?>