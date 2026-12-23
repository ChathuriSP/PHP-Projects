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

// code for update the read notification status
$isread=1;
$did=intval($_GET['leaveid']);  
date_default_timezone_set('Asia/Kolkata');
    
$admremarkdate=date('Y-m-d G:i:s ', strtotime("now"));
$sql="update tblleaves set IsRead=:isread where id=:did";
$query = $dbh->prepare($sql);
$query->bindParam(':isread',$isread,PDO::PARAM_STR);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$did=intval($_GET['leaveid']);
    
    $acdid=intval($_GET['leaveid']);
    $supdid=intval($_GET['leaveid']);
    
    
// code for action taken on leave
if(isset($_POST['update']))
{ 
    $stsmsg='';
$description=$_POST['description'];
$status=$_POST['status'];   

$admremarkdate=date('Y-m-d G:i:s ', strtotime("now"));
$sql="update tblleaves set AdminRemark=:description,Status=:status,AdminRemarkDate=:admremarkdate where id=:did";
$query = $dbh->prepare($sql);
$query->bindParam(':description',$description,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':admremarkdate',$admremarkdate,PDO::PARAM_STR);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
    if($sql){
        $appemp=mysqli_query($conn,"select * from tblleaves where id='$did'");
        $appemprow=mysqli_fetch_array($appemp);
        $appempNIC=$appemprow['NIC'];
      
        $appempDETAIL=mysqli_query($conn,"select * from tblemployees where NIC='$appempNIC'");
        $rowemp=mysqli_fetch_array($appempDETAIL);
        $appempName=$rowemp['FirstName'];
        $appempphone=$rowemp['Phonenumber'];
        
        if($status==1){
            $stsmsg='Approved';
        }else if($status==2){
            $stsmsg='Not Approved';
        }
        else if($status==3){
            $stsmsg='Please Call for Approval State';
        }
        $appsms='Your Leave was '.$stsmsg.' - '.$description; 
        $session=createSession('',$smsuser,$smspwd,'');
        $appsts=sendMessages($session,'GA MATALE',$appsms,array($appempphone),0); // 1 for promotional messages, 0 for normal message 
        closeSession($session);
        
        $msg="Leave updated Successfully";
        
    }
    else{
$msg="Approval Error";
    }

}

// code for action taken on leave
if(isset($_POST['actingSign']))
{ 

$actingdescription=$_POST['actingdescription'];
$actingstatus=$_POST['actingstatus'];   
$actstsmsg='';
    
$actingremarkdate=date('Y-m-d G:i:s ',strtotime("now"));
$sqlac="update tblleaves set ActingRemark=:actingdescription,ActingStatus=:actingstatus,ActingRemarkDate=:actingadmremarkdate where id=:acdid";
$queryac = $dbh->prepare($sqlac);
$queryac->bindParam(':actingdescription',$actingdescription,PDO::PARAM_STR);
$queryac->bindParam(':actingstatus',$actingstatus,PDO::PARAM_STR);
$queryac->bindParam(':actingadmremarkdate',$actingremarkdate,PDO::PARAM_STR);
$queryac->bindParam(':acdid',$acdid,PDO::PARAM_STR);
$queryac->execute();
    if($sqlac){
        $actemp=mysqli_query($conn,"select * from tblleaves where id='$acdid'");
        $actemprow=mysqli_fetch_array($actemp);
        $actempNIC=$actemprow['NIC'];
      
        $actempDETAIL=mysqli_query($conn,"select * from tblemployees where NIC='$actempNIC'");
        $actrowemp=mysqli_fetch_array($actempDETAIL);
        $actempName=$actrowemp['FirstName'];
        $actempphone=$actrowemp['Phonenumber'];
        
        if($actingstatus==1){
            $actstsmsg='Sign';
        }else if($actingstatus==2){
            $actstsmsg='Not Sign';
        }
        else if($actingstatus==3){
            $actstsmsg='Please Call for Sign State';
        }
        $appsms='Your Leave was '.$actstsmsg.' - '.$actingdescription; 
        $session=createSession('',$smsuser,$smspwd,'');
        $appsts=sendMessages($session,'GA MATALE',$appsms,array($appempphone),0); // 1 for promotional messages, 0 for normal message 
        closeSession($session);
        
        $msg="Acting Sign Successfully";
        
    }
    else{
$msg="Acting Sign Error";
    }
}
    // code for action taken on leave
if(isset($_POST['supervicingSign']))
{ 

$supdescription=$_POST['supervicingdescription'];
$supstatus=$_POST['supervicingstatus'];   

$supremarkdate=date('Y-m-d G:i:s ', strtotime("now"));
$sqlsup="update tblleaves set SupervicerRemark=:supdescription,SupervicerStatus=:supstatus,SupervicerRemarkDate=:supremarkdate where id=:supdid";
$querysup = $dbh->prepare($sqlsup);
$querysup->bindParam(':supdescription',$supdescription,PDO::PARAM_STR);
$querysup->bindParam(':supstatus',$supstatus,PDO::PARAM_STR);
$querysup->bindParam(':supremarkdate',$supremarkdate,PDO::PARAM_STR);
$querysup->bindParam(':supdid',$supdid,PDO::PARAM_STR);
$querysup->execute();
$msg="Supervicer Sign Successfully";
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
        <title>Leave Details - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
            <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        
        <style>
    .table td{
    	padding: 0.5rem !important;
       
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
                           <h4 class="mt-4 ">Leave Details</h4>
                       
                        <div class="card mb-4">
<!--                            <div class="card-header"><i class="fas fa-table mr-1"></i>DataTable Example</div>-->
                            <div class="card-body">
                                <div class="table-responsive">
                                       <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                 
                                        <tbody>
                                        <?php 
$lid=intval($_GET['leaveid']);
$Lnic=$_GET['NIC'];
  $numDaysCA=0;
    $numDaysME=0;
    $numDaysOTH=0;
    
$sqlnic ="SELECT * from tblleaves where NIC=:Lnic and LeaveType='Casual' and YEAR(FromDate)=YEAR(CURDATE()) and Status=1";  
    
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

    $sqlnicme ="SELECT * from tblleaves where NIC=:Lnic and LeaveType='Medical' and YEAR(FromDate)=YEAR(CURDATE()) and Status=1";  
    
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
   
    $sqlnicOTH ="SELECT * from tblleaves where NIC=:Lnic and LeaveType<>'Casual'and LeaveType<>'Medical' and YEAR(FromDate)=YEAR(CURDATE()) and Status=1";  
    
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
    
//$sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblemployees.NIC,tblemployees.EmpId,tblemployees.id,tblemployees.Gender,tblemployees.ImgFile,tblemployees.DateofAppointment, tblemployees.Phonenumber,tblemployees.EmailId,tblemployees.roleId,tblemployees.supervise, tblemployees.designation,tblleaves.LeaveType,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Description,tblleaves.PostingDate,tblleaves.leave_days, tblleaves.Status,tblleaves.ActingStatus,tblleaves.SupervicerStatus,tblleaves.AdminRemark,tblleaves.AdminRemarkDate,tblleaves.acting_empID from tblleaves ,tblemployees where tblleaves.NIC=tblemployees.NIC and tblleaves.id=:lid";
$sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblemployees.NIC,tblemployees.EmpId,tblemployees.id,tblemployees.Gender,tblemployees.ImgFile,tblemployees.DateofAppointment,tblemployees.Phonenumber,tblemployees.EmailId,tblemployees.roleId,tblemployees.supervise,tblemployees.designation,tblleaves.LeaveType,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Description,tblleaves.PostingDate,tblleaves.leave_days,tblleaves.Status,tblleaves.ActingStatus,tblleaves.SupervicerStatus,tblleaves.AdminRemark,tblleaves.AdminRemarkDate,tblleaves.acting_empID from tblleaves join tblemployees on tblleaves.NIC=tblemployees.NIC where tblleaves.id=:lid";
$query = $dbh -> prepare($sql);
$query->bindParam(':lid',$lid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
    
  $OWNEMPID='';  
    
if($query->rowCount() > 0)
{
foreach($results as $result)
{   
    
   $OWNEMPID=$result->NIC;
      ?>  

                                        <tr>
                                            <td rowspan="4"> <img src="../assets/profile_images/<?php echo htmlentities($result->ImgFile);  ?>" id="output"  width="100px" height="100px"/></td>
                                            <td style="font-size:13px;"> <b>Employe Name :</b></td>
                                              <td><a href="leavesemployees.php?empid=<?php echo htmlentities($result->NIC);?>" target="_blank">
                                                <?php echo htmlentities($result->FirstName); ?>(<?php echo htmlentities($result->EmpId);?>)</a></td>
                                              <td style="font-size:13px;" rowspan="2" ><b>Leave Taken <br>in Current Year :</b></td>
                                            <td rowspan="2" >
                                                <table width="100%">
                                                
                                                <tr>
                                                    <td>අ/C</td>
                                                    <td>වි/V</td>
                                                    <td>වෙ/O</td>
                                                </tr>
                                                <tr>
                                                    <td> <?php echo $numDaysCA;?></td>
                                                    <td> <?php echo $numDaysME;?></td>
                                                    <td> <?php echo $numDaysOTH;?></td>
                                                   
                                                </tr>
                                                
                                                </table></td>
                                              <td style="font-size:13px;"><b>First Appoint. Date:</b></td>
                                              <td><?php echo htmlentities($result->DateofAppointment);?></td>
                                          </tr>

                                          <tr>
                                             <td style="font-size:13px;" ><b>Designation :</b></td>
                                            <td><?php echo htmlentities($result->designation);?></td>
                                              
                                              <td style="font-size:13px;"><b>Date of Commencing Leave:</b></td>
                                            <td > <?php echo htmlentities($result->FromDate);?></td>
<!--
                                            <td>&nbsp;</td>
                                             <td>&nbsp;</td>
-->
                                        </tr>

  <tr>
                                             <td style="font-size:13px;"><b>Leave Type :</b></td>
                                            <td><?php echo htmlentities($result->LeaveType);?></td>
                                             <td style="font-size:13px;"><b>Number of Days<br>Leave Applied for :</b></td>
                                            <td><?php echo htmlentities($result->leave_days);?></td>
                                            <td style="font-size:13px;"><b>Date of Resuming Duties</b></td>
                                           <td><?php echo htmlentities($result->ToDate);?></td>
                                        </tr>

<tr>
                                             <td style="font-size:13px;"><b>Reason for Leave: </b></td>
                                            <td colspan="3"><?php echo htmlentities($result->Description);?></td>
                                           <td style="font-size:13px;"><b>Posting Date</b></td>
                                           <td colspan="2"><?php echo htmlentities($result->PostingDate);?></td>
                                        </tr>
                                            

<tr>
<td style="font-size:13px;"><b>Acting:</b></td>
<td colspan="3">
    
    <?php
    $acting=$result->acting_empID;
 
        $queryemp=mysqli_query($conn,"select * from tblemployees where EmpId='$acting'"); 
        $fech_rowdemp=mysqli_fetch_array($queryemp);
    echo $fech_rowdemp['FirstName'];
    
     ?>


</td>
    
    <td style="font-size:13px;"><b>Supervicer :</b></td>
<td colspan="2">
    <?php 
     $supervice=$result->supervise;
    $querysup=mysqli_query($conn,"select * from tblemployees where EmpId='$supervice'"); 
    $fech_rowdsup=mysqli_fetch_array($querysup);
    echo $fech_rowdsup['FirstName'];
    
    ?>


</td>
                                            </tr>
                                            <tr>
<td style="font-size:13px;"><b>Acting Status :</b></td>
<td colspan="3">
    
    <?php
   
    $ActingStatus=$result->ActingStatus;
                                            if($ActingStatus==1){
                                             ?>
    <span style="color: green"><b>Sign</b></span>
                                                 <?php } if($ActingStatus==2)  { ?>
    <span style="color: red"><b>Not Sign</b></span>
                                                 <?php }if($ActingStatus==3)  { ?>
    <span style="color: orange"><b>Please Call for Sign</b></span>
    <?php } if($ActingStatus==0)  { ?> <span style="color: blue"><b>waiting for Acting Signature</b></span>
                                                <?php } ?>


</td>
    
    <td style="font-size:13px;"><b>Supervicer Status :</b></td>
<td colspan="3"><?php $SupervicerStatus=$result->SupervicerStatus;
  
                                            if($SupervicerStatus==1){
                                             ?>
    <span style="color: green"><b>Sign</b></span>
                                                 <?php } if($SupervicerStatus==2)  { ?>
    <span style="color: red"><b>Not Sign</b></span>
                                                 <?php }if($SupervicerStatus==3)  { ?>
    <span style="color: orange"><b>Please Call for Sign</b></span>
                                                 <?php } if($SupervicerStatus==0)  { ?>
    <span style="color: blue"><b>waiting for supervicer Signature</b></span>
 <?php } ?>


</td>
</tr>
                                            <tr>
<td style="font-size:13px;"><b>leave Status :</b></td>
<td colspan="6">
    <?php $stats=$result->Status;
    
                                    if($stats==1){
                                             ?>
    <span style="color: green"><b>Approved</b></span>
                                                 <?php } if($stats==2)  { ?>
    <span style="color: red"><b>Not Approved</b></span>
                                                 <?php }if($stats==3)  { ?>
    <span style="color: orange"><b>Please Call for Approval</b></span>
                                                 <?php } if($stats==0)  { ?>
    <span style="color: blue"><b>waiting for approval</b></span>
 <?php } ?>


</td>
</tr>

<tr>
<td style="font-size:13px;"><b>Head Of Deparment Remark: </b></td>
<td colspan="6"><?php
if($result->AdminRemark==""){
  echo "";  
}
else{
echo htmlentities($result->AdminRemark);
}
?></td>
 </tr>

 <tr>
<td style="font-size:13px;"><b>Remark Date : </b></td>
<td colspan="6"><?php
if($result->AdminRemarkDate==""){
  echo "NA";  
}
else{
echo htmlentities($result->AdminRemarkDate);
}
?></td>
 </tr>
                                        
                               <?php $cnt++;
} }
                                            
                                            ?>
                                        <tr>
                   

<?php 
    $nic=$_SESSION['alogin'];
    $roleId=$_SESSION['roleId'];
    $sql2 = "SELECT perId,perModule,perRoleId,NIC from tblpermission where NIC=:nic";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':nic',$nic,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);   
          
        
if($query2->rowCount() > 0)
{
        foreach($results2 as $result2)
    
        { 
           
          $userPer=$result2->perId;
          $perModule=$result2->perModule;
          $pernic=$result2->NIC;
          
    
             if($perModule==7 && $userPer==1 && $pernic!=$OWNEMPID ){
                 

//                       if($stats==0)&& ($stats==0 || $stats==3)
//{

?>
                           
                                            <td colspan="5">
                                                <div class="container">
 
  <!-- Trigger the modal with a button -->
  <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#myModal">Take&nbsp;Action</button>
<form name="adminaction" method="post">
  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          
          <h4 class="modal-title">Leave take action</h4>
            <button type="button" class="close btn btn-danger btn-xs" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <p>
          <select class="form-control" name="status" >
                                            <option value="">Choose your option</option>
                                            <option value="1">Approved</option>
                                            <option value="2">Not Approved</option>
                                            <option value="3">Please Call for Approval</option>
                                        </select></p>
                                        <p><textarea id="textarea1" name="description" class="form-control" name="description" placeholder="Description" length="500" maxlength="500" ></textarea></p>
        </div>
        <div class="modal-footer">
          <input type="submit" class="btn btn-info " name="update" value="Submit">
        </div>
      </div>
      
    </div>
  </div>
    </form>
</div>

</td>
                                
     <?php                    
             }
             }
}
 
            if($roleId>5 && $roleId!=11 && ($stats==0 || $stats==3) && $_SESSION['alogin']!=$OWNEMPID){
                
                
                
                ?>
                                           
                                                                  <td colspan="5">
                                                <div class="container">
 
  <!-- Trigger the modal with a button -->
  <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#myModal1">Acting&nbsp;Sign</button>
<form name="adminaction" method="post">
  <!-- Modal -->
  <div class="modal fade" id="myModal1" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          
          <h4 class="modal-title">Acting take action</h4>
            <button type="button" class="close btn btn-danger btn-xs" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <p>
          <select class="form-control" name="actingstatus" required="">
                                            <option value="">Choose your option</option>
                                            <option value="1">Sign</option>
                                            <option value="2">Not Sign</option>
                                            <option value="3">Please Call for Sign</option>
                                        </select></p>
                                        <p><textarea id="textarea1" name="actingdescription" class="form-control" name="actingdescription" placeholder="Description" length="500" maxlength="500" ></textarea></p>
        </div>
        <div class="modal-footer">
          <input type="submit" class="btn btn-info " name="actingSign" value="Submit">
        </div>
      </div>
      
    </div>
  </div>
    </form>
</div>

</td>                      
                                            
           <?php                                 
            }
    
    
                   if(($roleId<6 && $roleId>2 || $roleId==12) && ($stats==0 || $stats==3) && $_SESSION['alogin']!=$OWNEMPID){
                ?>
                                                                  <td colspan="5">
                                                <div class="container">
 
  <!-- Trigger the modal with a button -->
  <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#myModal2">Supervicer&nbsp;Sign</button>
<form name="adminaction" method="post">
  <!-- Modal -->
  <div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          
          <h4 class="modal-title">Supervicer take action</h4>
            <button type="button" class="close btn btn-danger btn-xs" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <p>
          <select class="form-control" name="supervicingstatus" required="">
                                            <option value="">Choose your option</option>
                                            <option value="1">Sign</option>
                                            <option value="2">Not Sign</option>
                                            <option value="3">Please Call for Sign</option>
                                        </select></p>
                                        <p><textarea id="textarea1" name="supervicingdescription" class="form-control" name="supervicingdescription" placeholder="Description" length="500" maxlength="500" ></textarea></p>
        </div>
        <div class="modal-footer">
          <input type="submit" class="btn btn-info" name="supervicingSign" value="Submit">
        </div>
      </div>
      
    </div>
  </div>
    </form>
</div>

</td>                      
                                                                             
           <?php                                 
                }
        
?>                            
                                       
                                            </tr>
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