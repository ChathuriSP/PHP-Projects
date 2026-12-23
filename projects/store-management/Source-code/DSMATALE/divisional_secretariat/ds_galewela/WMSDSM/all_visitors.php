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
                        <h4 class="mt-4 ">Visitors Info</h4>
                          <div class="bs-example">
                              
                            <a href="all_visitors.php" class="btn btn-sm btn-info">All Visitors</a> 
                            <a href="manage_visitors.php" class="btn btn-sm btn-success">Your Visitors</a> 
                                                        
                         
                        </div>
                       
                         <div class="card mb-4">

                            <div class="card-body">
                                <div class="table-responsive">
                                     <?php if($msg){?><div id="msg" class="succWrap"><strong>SUCCESS</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>

                                        <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            
                       <th>#</th>
            <th>NIC</th>
                  <th>Full Name</th>
              
              <th>Department</th>
              <th>Subject</th>
              <th>Whom to Meet</th>
               
              <th>ReasontoMeet</th>
              
              <th>EnterDate</th>
              <th>Remark</th>
              <?php
                    if($_SESSION['cvmsaid']==2){
                        ?>
                   <th>Action</th>
                <?php
                    }
                    ?>
                </tr>
                                        
                                        </thead>
                                        
                                       <tbody>
                                         <?php
$ret=mysqli_query($conn,"select * from vms_visitor as v,vms_meet as vm, tblsubject as s where vm.nic=v.nic and vm.sub_id=s.sub_id  order by vm.EnterDate DESC");
$num=mysqli_num_rows($ret);
if($num>0){
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    
        $suemp=mysqli_query($conn,"select * from tblemployees where EmpId='".$row['emp_no']."'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['NIC'];
$EMP_Name=$rowemp['FirstName'];
    
    
$su=mysqli_query($conn,"select *from tblsubject where sub_id='".$row['sub_id']."'");
    $rowsub=mysqli_fetch_array($su);
$de=mysqli_query($conn,"select *from tbldepartments where id='".$row['dep_id']."'");
    $rowdep=mysqli_fetch_array($de);

?>

              
                <tr>
                  <td><?php echo $cnt;?></td>
                    <td><?php  echo $row['nic'];?></td>
                  <td><?php  echo $row['FullName'];?></td>
                  <td><?php  echo $rowdep['DepartmentName'];?></td>
                  <td><?php  echo $rowsub['sub_name'];?></td>
                  <td><?php  echo $EMP_Name;?></td>
                <td><?php  echo $row['ReasontoMeet'];?></td>
                  <td><?php  echo $row['EnterDate'];?></td>
                   <?php  if($row['remark']==''){   ?>
                            <td  style="background-color:#f2675b"><?php echo $row['remark']; ?>
                            </td>
                    
                            <?php   }else{ ?>
                                <td style="background-color:#bfc7f4"><?php  echo $row['remark']; ?></td> 
                            <?php }?>
                <?php
                    if($_SESSION['cvmsaid']==2){
                        ?>
                  <td><a href="visiter_details.php?editid=<?php echo $row['id'];?>"><i class="fa fa-edit fa-1x"></i></a></td>
                    
                    <?php
                    }
                    ?>
                </tr>
                 <?php
                $cnt=$cnt+1;
} } else { ?>
  <tr>
    <td colspan="8"> No record found against this search</td>

  </tr>
   
<?php } ?>
                                        
                                        </tbody>
                                              
                                    </table>
                                    </div>
                              </div>
                              
                            </div>
<!--
                        <div style="height: 100vh;"></div>
                        <div class="card mb-4"><div class="card-body">When scrolling, the navigation stays at the top of the page. This is the end of the static navigation demo.</div></div>
-->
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