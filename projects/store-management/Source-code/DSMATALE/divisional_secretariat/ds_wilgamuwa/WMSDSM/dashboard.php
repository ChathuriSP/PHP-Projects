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
        <title>Dashboard - SB Admin</title>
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
$sqlemp = "SELECT FirstName,EmpId,Department,roleId from  tblemployees where NIC=:eidemp";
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
  
    //====================================GA DASHBOARD======================
    if($Emprole==1){
      ////----today leaves-------------------------  
         $queryleave=mysqli_query($conn,"select ID from tblleaves where date(ToDate)=CURDATE();");
$count_today_leavess=mysqli_num_rows($queryleave);
        
       ////----end today leaves-------------------------  
        
        ////----today visistors-------------------------  
         $query=mysqli_query($conn,"select ID from vms_meet where date(EnterDate)=CURDATE();");
$count_today_visitors=mysqli_num_rows($query);
        
       ////----end today visistors-------------------------  
        ////---------------------------------visitors Count -------------------------------------------- 
    
$empID=$_SESSION['alogin'];

    $suemp=mysqli_query($conn,"select * from tblemployees where NIC='$empID'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['EmpId'];
$EmpDep=$rowemp['Department'];
    
      
   $countVisit=0; 
$ret=mysqli_query($conn,"select vm.id,v.FullName,vm.ReasontoMeet,vm.EnterDate,vm.remark,vm.nic from vms_visitor as v,vms_meet as vm, tblsubject as s where vm.nic=v.nic and vm.sub_id=s.sub_id and s.emp_no='$EMP_CODE' order by vm.EnterDate DESC");
$num=mysqli_num_rows($ret);
    
if($num>0){
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    
    
        $countVisit=$countVisit+1;
  
    
$su=mysqli_query($conn,"select *from tblsubject where sub_id='".$row['sub_id']."'");
    $rowsub=mysqli_fetch_array($su);
$de=mysqli_query($conn,"select *from tbldepartments where id='".$row['dep_id']."'");
    $rowdep=mysqli_fetch_array($de);
    
}
//    echo $countVisit;
}

 
  ////---------------------------------End visitors Count-------------------------------------------- 
  ////--------------------------------- Letters Count-------------------------------------------- 
    $countLetters=0;
      $ret=mysqli_query($conn,"select * from  postal_letter_details where division='$EmpDep' and action_taken IS NULL order by created_date DESC");


                    $cnt=1;$clor='';
                    while ($rowxx=mysqli_fetch_array($ret)) {
                        $subID=$rowxx['subject'];

                            $querysss=mysqli_query($conn,"select * from tblsubject where id='$subID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                        
                         $EMPID=$fech_rowsss['emp_no'];

                        if($EMP_CODE==$EMPID){
                            $countLetters=$countLetters+1;
                        
                        }
                    }
                           
    
  ////---------------------------------End Letters Count-------------------------------------------- 
 
        ?>
     <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body"><a href="#" class="text-white stretched-link">Today Leaves</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                       <span class="small"> Leaves</span>
                                        <div class="text-white"> <?php echo $count_today_leavess;?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body"><a href="manage_visitors.php" class="text-white stretched-link">My Visitors</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <span class="small">New Visitors</span>
                                        <div class="text-white"> <?php echo $countVisit;?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body"><a href="Postal/myletters.php" class="text-white stretched-link">My Letters</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <span class="small">New Letters</span>
                                        <div class="text-white"> <?php echo $countLetters;?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Today Visitors</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                       <span class="small">Visitors</span>
                                        <div class="text-white"> <?php echo $count_today_visitors;?></div>
                                    </div>
                                </div>
                            </div>
                        </div> 

<!--==========================================================================================================================-->
                         <div class="row">
                          
                             <div class="col-sm-12">
<!--                                <h4 class="mt-2" align="center"> Divisional Job Completeness </h4>-->
                                <div class="card mb-4" >
                               
                                    <div class="card-body" >
                                         <div id="dual_x_div" style="width: 100%;height:250px"></div>
<!--                                       <canvas id="myBarChart"  style="width: 100%; height:250px"></canvas>-->
                         
                                    </div>
                                </div>
              
                                </div>
                        </div>
<!--==========================================================================================================================-->
                        <div class="row">
                            <div class="col-sm-4">
<!--                                <h4 class="mt-2" align="center"> Visitors Job Details </h4>-->
                                <div class="card mb-4" >
                                       
                                    <div class="card-body" style="background-color:#ede1cb" >
                               
                                         <div id="piechart_3d"></div>
                         
                                    </div>
                                </div>
              
                                </div>
                             <div class="col-sm-8">
<!--                                <h4 class="mt-2" align="center"> Visitors Satisfaction</h4>-->
                                <div class="card mb-4" >
             
                                    <div class="card-body" >
                                         <div id="barchart_material" style="width: 100%;"></div>
<!--                                       <canvas id="barchart_material" width="100%" height="40"></canvas>-->
                         
                                    </div>
                                </div>
              
                                </div>
                        </div>
<!--==========================================================================================================================-->
                          <div class="row">
                                <div class="col-sm-6">

                                    <div class="card mb-4">
                                        
                                          <div class="card-body">
                                              <h4>Leaves</h4>
                                                <div class="table-responsive">
                                    
                                                    <table class="table table-bordered"  width="100%" cellspacing="0" id='dataTable1'>
                                                        <thead>
                                                        <tr>
                                                            <th>Departments</th>    
                                                            <th>Today Leaves</th>    
                                                        </tr>
                                                        </thead>
                                                        
                                                         <tbody>
        <?php
        
         $retdletters11=mysqli_query($conn,"SELECT COUNT(tblleaves.id) AS count, tblemployees.Department FROM tblemployees,tblleaves where  tblemployees.NIC=tblleaves.NIC and date(tblleaves.ToDate)='2020-09-27' GROUP BY tblemployees.Department ORDER BY tblemployees.Department");
//         $retdletters11=mysqli_query($conn,"SELECT COUNT(tblleaves.id) AS count, tblemployees.Department FROM tblemployees,tblleaves where  tblemployees.NIC=tblleaves.NIC and date(tblleaves.ToDate)=CURDATE() GROUP BY tblemployees.Department ORDER BY tblemployees.Department");
         while($fech_rowletter11=mysqli_fetch_array($retdletters11)){
             $dep_id11=$fech_rowletter11['Department'];
                        $queryde11=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$dep_id11'");
                        $fech_rowde11=mysqli_fetch_array($queryde11);
        ?>                                                        
                                                            <tr>
                                                            <?php
                                                                if($dep_id11!=''){?>
                                                                <td>
                                                                <a class="modalLink" href="#LEAVEInfo"  data-id="<?php echo $dep_id11; ?>-LEAVE" data-toggle="modal">
                                                                    <?php echo $fech_rowde11['DepartmentName']; ?>
                                                                    </a>
                                                                </td>
                                                                <?php  }?>
                                                            <td><?php echo $fech_rowletter11['count']; ?></td>
                                                            </tr>        
        <?php
         }
        ?>
                                                        </tbody>
                                                        
                                                    
                                                     </table>
                                              </div>
                                        </div>
                                    </div>
                              </div>
                                <div class="col-sm-6">

                                    <div class="card mb-4">
                                        
                                          <div class="card-body">
                                              <h4>Letters</h4> 
                                              <div class="table-responsive">
                                    
                                                    <table class="table table-bordered"  width="100%" cellspacing="0" id='dataTable2'>
                                                        <thead>
                                                        <tr>
                                                            <th>Departments</th>    
                                                            <th>Today Letters</th>    
                                                        </tr>
                                                        </thead>
                                                        
                                                        <tbody>
        <?php
        
         $retdletters=mysqli_query($conn,"SELECT COUNT(id) AS count, division FROM postal_letter_details GROUP BY division ORDER BY division");
         while($fech_rowletter=mysqli_fetch_array($retdletters)){
             
              $dep_id=$fech_rowletter['division'];
                        $queryde=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$dep_id'");
                        $fech_rowde=mysqli_fetch_array($queryde);
        ?>                                                        
                                                            <tr>
                                                                <?php
                                                                if($dep_id!=''){?>
                                                                <td>
                                                                    <a class="modalLink" href="#LETTERInfo"  data-id="<?php echo $dep_id; ?>-LETTER" data-toggle="modal">
                                                                    <?php echo $fech_rowde['DepartmentName']; ?>
                                                                    </a>
                                                                </td>
                                                                <?php  }else{?>
                                                                <td>New Letters</td>
                                                                <?php  }?>
                                                            <td><?php echo $fech_rowletter['count']; ?></td>
                                                            </tr>        
        <?php
         }
        ?>
                                                        </tbody>
                                                    
                                                     </table>
                                              </div>
                                        </div>
                                    </div>
                              </div>
                        </div>
                           <!-- Modal -->
<div id="LEAVEInfo" class="modal fade">
    <div class="modal-dialog" style="max-width: 80%;">
        <div class="modal-content">
           
        </div>
    </div>
</div>  
      <div id="LETTERInfo" class="modal fade">
    <div class="modal-dialog" style="max-width: 90%;">
        <div class="modal-content">
           
        </div>
    </div>
</div>  
                        
<?php                        
    }
    ///==============================end GA DASHBOARD =======================================
    else{
    
    $Lnic=$_SESSION['alogin'];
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
  ////---------------------------------End Leave Count -------------------------------------------- 
  ////---------------------------------visitors Count -------------------------------------------- 
    
$empID=$_SESSION['alogin'];

    $suemp=mysqli_query($conn,"select * from tblemployees where NIC='$empID'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['EmpId'];
$EmpDep=$rowemp['Department'];
    
      
   $countVisit=0; 
$ret=mysqli_query($conn,"select vm.id,v.FullName,vm.ReasontoMeet,vm.EnterDate,vm.remark,vm.nic from vms_visitor as v,vms_meet as vm, tblsubject as s where vm.nic=v.nic and vm.sub_id=s.sub_id and s.emp_no='$EMP_CODE' order by vm.EnterDate DESC");
$num=mysqli_num_rows($ret);
    
if($num>0){
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    
    
        $countVisit=$countVisit+1;
  
    
$su=mysqli_query($conn,"select *from tblsubject where sub_id='".$row['sub_id']."'");
    $rowsub=mysqli_fetch_array($su);
$de=mysqli_query($conn,"select *from tbldepartments where id='".$row['dep_id']."'");
    $rowdep=mysqli_fetch_array($de);
    
}
//    echo $countVisit;
}

 
  ////---------------------------------End visitors Count-------------------------------------------- 
  ////--------------------------------- Letters Count-------------------------------------------- 
    $countLetters=0;
      $ret=mysqli_query($conn,"select * from  postal_letter_details where division='$EmpDep' and action_taken IS NULL order by created_date DESC");


                    $cnt=1;$clor='';
                    while ($rowxx=mysqli_fetch_array($ret)) {
                        $subID=$rowxx['subject'];

                            $querysss=mysqli_query($conn,"select * from tblsubject where id='$subID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                        
                         $EMPID=$fech_rowsss['emp_no'];

                        if($EMP_CODE==$EMPID){
                            $countLetters=$countLetters+1;
                        
                        }
                    }
                           
    
  ////---------------------------------End Letters Count-------------------------------------------- 
  ////--------------------------------- Acting Waiting Count-------------------------------------------- 
    
    $status=0;
    $callstatus=3;
$sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblemployees.NIC,tblemployees.EmpId,tblemployees.id,tblleaves.LeaveType,tblleaves.leave_days,tblleaves.ActingStatus,tblleaves.PostingDate,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Status,tblleaves.Description from tblleaves join tblemployees on tblleaves.NIC=tblemployees.NIC where (tblleaves.ActingStatus=:status or tblleaves.ActingStatus=:callstatus) and tblleaves.acting_empID=:EMP_CODE order by lid desc";
$query = $dbh -> prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':callstatus',$callstatus,PDO::PARAM_STR);
$query->bindParam(':EMP_CODE',$EMP_CODE,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$CountActing=0;
if($query->rowCount() > 0)
{
foreach($results as $result)
{            
      $CountActing=$CountActing+1;
}
    
}
  ////---------------------------------End Acting Waiting Count-------------------------------------------- 
 
    ?>
                
            
         
<!--
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
-->
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body"><a href="Leave/manageleave.php" class="text-white stretched-link">My Leave</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                       <span class="small">Casual</span>
                                        <div class="text-white"> <?php echo $numDaysCA;?></div>
                                       <span class="small">Medical</span>
                                        <div class="text-white"><?php echo $numDaysME;?></div>
                                       <span class="small">Other</span>
                                        <div class="text-white"><?php echo $numDaysOTH;?></div>
                                      
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body"><a href="manage_visitors.php" class="text-white stretched-link">My Visitors</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <span class="small">New Visitors</span>
                                        <div class="text-white"> <?php echo $countVisit;?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body"><a href="Postal/myletters.php" class="text-white stretched-link">My Letters</a> <i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <span class="small">New Letters</span>
                                        <div class="text-white"> <?php echo $countLetters;?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Waiting Acting Signature</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                       <span class="small">Acting Sign</span>
                                        <div class="text-white"> <?php echo $CountActing;?></div>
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
//     $valCountSub=0;
//       $sqldepvs =mysqli_query($conn,"SELECT COUNT(id) AS COMPLETE,dep_id FROM vms_meet WHERE job='Completed' and YEAR(EnterDate)=YEAR(CURDATE()) GROUP BY dep_id"); 
//      while($fech_depch=mysqli_fetch_array($sqldepvs)){
//           $valCountSub=$fech_depch['COMPLETE'];
//                $d_id=$fech_depch['dep_id'];
//                $sqld =mysqli_query($conn,"SELECT DepartmentShortName FROM tbldepartments WHERE id='$d_id'"); 
//                $fech_d=mysqli_fetch_array($sqld);
//          
//          
//            echo "['".$fech_d['DepartmentShortName']."', ".$valCountSub."],";
////          echo "'".$fech_d['DepartmentShortName']."',";
//      }
        ?>
            <?php   
    $valCountSub=0;
    $valCountPending=0;
 
    
           
                $retchartS=mysqli_query($conn,"select COUNT(nic) as competejob from vms_meet where job='Completed'  order by id DESC");
//                $retchartS=mysqli_query($conn,"select COUNT(id) as competejob from vms_meet where MONTH(EnterDate)=MONTH(CURDATE()) and job='Completed'  order by id DESC");
           
            $contpending=mysqli_fetch_array($retchartS);
            $valCountPending=$contpending['competejob'];
     echo "['Completed', ".$valCountPending."],";
          
                $retchartP=mysqli_query($conn,"select COUNT(id) as notcompletejob from vms_meet where job='Not Completed'  order by id DESC");
//                $retchartP=mysqli_query($conn,"select COUNT(id) as notcompletejob from vms_meet where MONTH(EnterDate)=MONTH(CURDATE()) and job='Not Completed'  order by id DESC");
           
            $contsub=mysqli_fetch_array($retchartP);
            $valCountSub=$contsub['notcompletejob'];
    echo "['Not Completed', ".$valCountSub."]";
           
        ?>
        ]);

        var options = {
          title: '<?php echo 'Job Completeness - '.date("F Y"); ?>',
          is3D: false,
            colors:['#db4610','#62b0f4']
           
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
        chart.draw(data, options);
      }
    </script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Month', 'Excellent', 'Good ', 'Bad'],
            <?php 
   for($i=1;$i<=12;$i++){
       
                                                    switch ($i) {
                                                                case 1:
                                                                    $ad_monthtopic='Jan';
                                                                    break;
                                                                case 2:
                                                                        $ad_monthtopic='Feb';
                                                                        break;
                                                                case 3:
                                                                        $ad_monthtopic='Mar';
                                                                        break;
                                                                case 4:
                                                                        $ad_monthtopic='April';
                                                                        break;
                                                                case 5:
                                                                        $ad_monthtopic='May';
                                                                        break;
                                                                case 6:
                                                                        $ad_monthtopic='June';
                                                                        break;
                                                                case 7:
                                                                        $ad_monthtopic='July';
                                                                        break;
                                                                case 8:
                                                                        $ad_monthtopic='Aug';
                                                                        break;
                                                                case 9:
                                                                        $ad_monthtopic='Sep';
                                                                        break;
                                                                case 10:
                                                                        $ad_monthtopic='Oct';
                                                                        break;
                                                                case 11:
                                                                        $ad_monthtopic='Nov';
                                                                        break;
                                                                case 12:
                                                                        $ad_monthtopic='Dec';
                                                                        break;                                                                                                
                                                                    }   
      $sqlnicchart1 =mysqli_query($conn,"SELECT COUNT(nic) as EX from vms_meet where YEAR(EnterDate)=YEAR(CURDATE()) and MONTH(EnterDate)='$i' and service='Excellent'");  
        $fech_allLeave1=mysqli_fetch_array($sqlnicchart1);
    $sqlnicchart2 =mysqli_query($conn,"SELECT COUNT(nic) as GO from vms_meet where YEAR(EnterDate)=YEAR(CURDATE()) and MONTH(EnterDate)='$i' and service='Good'");  
        $fech_allLeave2=mysqli_fetch_array($sqlnicchart2);
    $sqlnicchart3 =mysqli_query($conn,"SELECT COUNT(nic) as BA from vms_meet where YEAR(EnterDate)=YEAR(CURDATE()) and MONTH(EnterDate)='$i' and service='Bad'");  
        $fech_allLeave3=mysqli_fetch_array($sqlnicchart3);
       
      echo "['".$ad_monthtopic."',".$fech_allLeave1['EX'].",".$fech_allLeave2['GO'].",".$fech_allLeave3['BA']."],";
   } ?>   
        ]);

        var options = {
          chart: {
            title: 'Vistors satisfaction',
           
          },
          bars: 'vertical', // Required for Material Bar Charts.
            colors:['#0275d8','#17914f','#e80d37']
        };

        var chart = new google.charts.Bar(document.getElementById('barchart_material'));

        chart.draw(data, google.charts.Bar.convertOptions(options));
      }
    </script>
   

         <script type="text/javascript">
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawStuff);

      function drawStuff() {
        var data = new google.visualization.arrayToDataTable([
          ['Galaxy', 'Completed', 'Jobs'],
            <?php
       $sqldepvs =mysqli_query($conn,"SELECT COUNT(nic) AS jobs,dep_id from vms_meet WHERE YEAR(EnterDate)=YEAR(CURDATE()) GROUP BY dep_id"); 
      while($fech_depch=mysqli_fetch_array($sqldepvs)){
          
                $d_id=$fech_depch['dep_id'];
                $sqld =mysqli_query($conn,"SELECT DepartmentShortName FROM tbldepartments WHERE id='$d_id'"); 
                $fech_d=mysqli_fetch_array($sqld);
                $dep_name=$fech_d['DepartmentShortName'];
                $jobs=$fech_depch['jobs'];
              
                $sqldepcomplete=mysqli_query($conn,"SELECT COUNT(nic) AS COMPLETE,dep_id from vms_meet WHERE dep_id='$d_id' AND job='Completed' AND YEAR(EnterDate)=YEAR(CURDATE()) GROUP BY dep_id");
                $fech_com=mysqli_fetch_array($sqldepcomplete);
                $complte=$fech_com['COMPLETE'];
          
          echo "['".$dep_name."',".$complte.",".$jobs."],";
      }
    
    ?>
        ]);

        var options = {
//          width: 800,
            colors:['#0286d8','#e59e00'],
          chart: {
            title: '<?php echo 'Job Completeness - '.date("Y"); ?>'
  
          },
          bars: 'vertical', // Required for Material Bar Charts.

        };

      var chart = new google.charts.Bar(document.getElementById('dual_x_div'));
      chart.draw(data, options);
    };
    </script>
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
          $sqlnicchart =mysqli_query($conn,"SELECT SUM(leave_days) as allLeave from tblleaves where NIC='$Lnic' and YEAR(FromDate)=YEAR(CURDATE()) and MONTH(FromDate)='$i' and Status=1");  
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