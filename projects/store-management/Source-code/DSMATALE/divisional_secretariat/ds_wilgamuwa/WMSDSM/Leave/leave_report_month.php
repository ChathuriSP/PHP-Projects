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
$Year=$_POST['Lyear'];
$Month=$_POST['Lmonth'];
$Division=$_POST['divison'];
    
    switch ($Month) {
case '01':
    $month = 'January';
    break;
case '02':
    $month = 'February';
    break;

case '03':
    $month = 'March';
    break;
case '04':
    $month = 'April';
    break;
case '05':
    $month = 'May';
    break;
case '06':
    $month = 'June';
    break;
case '07':
    $month = 'July';
    break;
case '08':
    $month = 'August';
    break;
case '09':
    $month = 'September';
    break;
case '10':
    $month = 'October';
    break;
case '11':
    $month = 'November';
    break;
case '12':
    $month = 'December';
    break;
default:
    $month = 'Not a valid month!';

    break;
}
    
//$DepName='';
$sqldep = "SELECT * from  tbldepartments where DepartmentCode=:Division";
$querydep = $dbh -> prepare($sqldep);
$querydep->bindParam(':Division',$Division,PDO::PARAM_STR);
$querydep->execute();
$resultsdep=$querydep->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querydep->rowCount() > 0)
{
foreach($resultsdep as $resultdep)
{               
            $DepName=$resultdep->DepartmentName;
                               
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
        <title>Leaves - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>
 
       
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
            .hide
  {
     display:none;
  }
</style>
        <script> 
        function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=760, width=1200'); 
            a.document.write('<html>'); 
            a.document.write('<body >  <h5 class="mt-4 " align="center"> <?php echo $DepName;?> Leaves Report - <?php echo $month.'&nbsp&nbsp'.$Year;  ?> </h5>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
    </script>
    </head>
    <body class="sb-nav-fixed">
   
       
            <div id="layoutSidenav_content">
                           <main>
<!------------------------------------------------Leaves-------------------------------------------------------------------->  
                    <div class="container-fluid">
                          

                            <div class="card-body">
                    <div align="right">
                          
                       <input type="button" class="btn btn-primary" value="Print Report" onclick="printDiv()"> 
                             <h5 class="mt-4 " align="center"> <?php echo $DepName; ?> Leaves Report - <?php echo $month.'&nbsp&nbsp'.$Year;  ?> </h5>
                       
                            </div>
                                <div class="table-responsive" id="GFG">
                                     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <table class="table table-striped table-bordered" cellspacing="0" width="100%" border="1">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            
<!--                                                <th>#</th>-->
                                            <td><b>Employee</b></td>
                                            <td><b>Leave Type</b></td>
                                            <td><b>Days</b> </td>
                                             
                                            <td><b>Date of <br>Commencing Leave</b></td>
                                            <td><b>Date of <br>Recuming Duties</b></td>
                                            
                                             <td><b>Description</b></td>
<!--                                             <th>Posting Date</th>-->
                                            <td><b>Approval</b></td>
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php 
    

	
    $sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblleaves.NIC,tblemployees.EmpId,tblemployees.id,tblleaves.LeaveType,tblleaves.leave_days,tblleaves.PostingDate,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Status,tblleaves.Description from tblleaves join tblemployees on tblleaves.NIC=tblemployees.NIC where YEAR(tblleaves.FromDate)=:Year and MONTH(tblleaves.FromDate)=:Month  and tblemployees.Department=:Division order by lid desc";
$query = $dbh -> prepare($sql);
$query -> bindParam(':Year',$Year, PDO::PARAM_STR);
$query -> bindParam(':Month',$Month, PDO::PARAM_STR);
$query -> bindParam(':Division',$Division, PDO::PARAM_STR);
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
                                               <td><?php echo htmlentities($result->FirstName." ".$result->LastName);?>(<?php echo htmlentities($result->EmpId);?>)</td>
                                              <td> <?php echo htmlentities($result->LeaveType);?></td>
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
                                                 <span style="color: black">Approved</span>
                                                 <?php } if($stats==2)  {  ?>
                                                <span style="color: black">Not Approved</span>
                                                 <?php }if($stats==3)  {  ?>
                                                <span style="color: black">Please Call for Approval</span>
                                                 <?php } if($stats==0)  { ?>
                                                 <span style="color: black">waiting for approval</span>
                                           
                                                 <?php } ?>



                                             </td>

                                   
                                    </tr>
                                         <?php $cnt++;} }?>
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        
                    </div>         
                               
             <!-------------------------------/Leaves--------------------------------------->                    
    
  
                </main>
 <!------ Footer------->               
             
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
  
    </body>
</html>
<?php } ?>