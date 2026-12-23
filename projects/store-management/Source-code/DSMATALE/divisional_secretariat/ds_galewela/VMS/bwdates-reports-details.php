<?php
session_start();
error_reporting(0);
include('includes/config.php');
 include('includes/connectiondb.php');
mysqli_set_charset($con,"utf8");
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
        <title>Visitors Details- VMS</title>
        <link href="css/styles.css" rel="stylesheet" />
                            <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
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
                     <?php
$fdate=$_POST['fromdate'];
$tdate=$_POST['todate'];
    
$whomtomeet=$_POST['whomtomeet'];
$department=$_POST['department'];

   
    
?>        
            </div>
            <div id="layoutSidenav_content">
               <main>
                    <div class="container-fluid">
                        <h4 class="mt-4 ">Visitors Info</h4>
                       
                         <div class="card mb-4">
                          <div class="col-lg-12">
                              <div class="card-body">
                                  <div class="table-responsive">


  
                                    <table  class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                         <thead>
                                        
                                            <tr>
                  <th>S.NO</th>
            <th>NIC</th>
                  <th>Full Name</th>
              
              <th>Department</th>
              <th>Whom to Meet</th>
              <th>ReasontoMeet</th>
              <th>EnterDate</th>
              <th>Remark</th>
              
                 
                </tr>
                                        
                                        </thead>
                                       <?php

    
    if( !empty($fdate) && !empty($tdate) && $whomtomeet!=0 ) {
        $ret=mysqli_query($con,"select *from vms_visitor as v,vms_meet as vm where v.nic=vm.nic and vm.sub_id='$whomtomeet' and date(vm.EnterDate) between '$fdate' and '$tdate' ");
    }
    else if( !empty($fdate) && !empty($tdate) && deptartment!=0 ) {
         $ret=mysqli_query($con,"select *from vms_visitor as v ,vms_meet as vm where v.nic=vm.nic and vm.dep_id='$department'and date(vm.EnterDate) between '$fdate' and '$tdate' ");
    }
    
    else if( !empty($fdate) && !empty($tdate) && $whomtomeet!=0 && deptartment!=0) {
         $ret=mysqli_query($con,"select * from vms_visitor as v ,vms_meet as vm where v.nic=vm.nic and vm.dep_id='$department' and vm.sub_id='$whomtomeet' and date(vm.EnterDate) between '$fdate' and '$tdate' ");
    }
    else if( !empty($fdate) && !empty($tdate)) {
        $ret=mysqli_query($con,"select *from vms_visitor as v,vms_meet as vm where v.nic=vm.nic and date(vm.EnterDate) between '$fdate' and '$tdate'");
    }
    else if($whomtomeet!=0 && deptartment!=0) {
        $ret=mysqli_query($con,"select * from vms_visitor as v ,vms_meet as vm where v.nic=vm.nic and vm.dep_id='$department' and vm.sub_id='$whomtomeet'");
    }
   
    else{
        $ret=mysqli_query($con,"select * from vms_visitor as v ,vms_meet as vm where v.nic=vm.nic and vm.dep_id='$department' or vm.sub_id='$whomtomeet' or date(vm.EnterDate) between '$fdate' and '$tdate'");
    }
    
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    
$su=mysqli_query($con,"select *from tblsubject where sub_id='".$row['sub_id']."'");
    $rowsub=mysqli_fetch_array($su);
$de=mysqli_query($con,"select *from tbldepartments where id='".$row['dep_id']."'");
    $rowdep=mysqli_fetch_array($de);


                                       
?>
              
                <tr>
                  <td><?php echo $cnt;?></td>
                    <td><?php  echo $row['nic'];?></td>
                  <td><?php  echo $row['FullName'];?></td>
                  <td><?php  echo $rowdep['DepartmentName'];?></td>
                  <td><?php  echo $rowsub['sub_name'];?></td>
                <td><?php  echo $row['ReasontoMeet'];?></td>
                  <td><?php  echo $row['EnterDate'];?></td>
                   <?php  if($row['remark']==''){   ?>
                            <td  style="background-color:#f2675b"><?php echo $row['remark']; ?>
                            </td>
                    
                            <?php   }else{ ?>
                                <td style="background-color:#bfc7f4"><?php  echo $row['remark']; ?></td> 
                            <?php }?>
            
                </tr>
                <?php 
$cnt=$cnt+1;
}?>
                                    </table>
                                    </div>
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