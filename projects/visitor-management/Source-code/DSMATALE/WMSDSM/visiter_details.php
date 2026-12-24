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
    
    if(isset($_POST['submit']))
  {

        $outDate=date("Y-m-d h:s:m");
$eid=$_GET['editid'];
 
$remark=$_POST['remark'];
 $query=mysqli_query($conn,"update vms_meet set remark='$remark',outtime='$outDate' where  id='$eid'");
 

    if ($query) {
    $msg="Visitors Remark has been Updated.";
  }
  else
    {
      $msg="Something Went Wrong. Please try again";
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
        <title>Visitors Details- VMS</title>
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
                        <h4 class="mt-4 ">Visitors Info</h4>
                       
                        
                          <div class="col-lg-12">
                              <div class="card-body">
                                    
                                            <p style="font-size:12px; color:red" align="center"> <?php if($msg){
        echo $msg;}?></p>
                                         <?php
 $eid=$_GET['editid'];
$ret=mysqli_query($conn,"select v.FullName,v.nic,v.MobileNumber,v.Address,vm.dep_id,vm.sub_id,vm.ReasontoMeet,vm.EnterDate,vm.remark
 from vms_visitor as v,vms_meet as vm where vm.nic=v.nic and vm.id='$eid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
$su=mysqli_query($conn,"select *from tblsubject where sub_id='".$row['sub_id']."'");
    $rowsub=mysqli_fetch_array($su);
$de=mysqli_query($conn,"select *from tbldepartments where id='".$row['dep_id']."'");
    $rowdep=mysqli_fetch_array($de);
   ?>
                                  <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <tr>
                                                <th width="15%">NIC</th>
    <td><?php  echo $row['nic'];?></td>
    <th width="15%">Full Name</th>
    <td><?php  echo $row['FullName'];?></td>
    
  </tr>
 
  <tr>
    <th>Mobile Number</th>
    <td><?php  echo $row['MobileNumber'];?></td>
      <th>Address</th>
    <td><?php  echo $row['Address'];?></td>
  </tr>

<tr>
    <th>Deptartment</th>
    <td><?php  echo $rowdep['DepartmentName'];?></td>
    <th>Whom to Meet</th>
    <td><?php  echo $rowsub['sub_name'];?></td>
  </tr>
 
  <tr>
    <th>Reason to Meet</th>
    <td colspan="4"><?php  echo $row['ReasontoMeet'];?></td>
  </tr>
  <tr>
    
      
<?php if($row['remark']==""){ ?>
    <form method="post">
    
    <th>Outing Remark :</th>
    <td colspan="4">
        Vistor Entring Time : <?php  echo $row['EnterDate'];?>
    <textarea name="remark" placeholder="Enter Your Remark" rows="4" cols="14" class="form-control wd-450" required="true"></textarea></td>
                                 
 <tr align="center">
    <td colspan="4" ><button type="submit" name="submit" class="btn btn-primary" >Update</button></td>
  </tr>
                                        </form>
               <?php } else { ?>


    <th>Outing Remark </th>
    <td colspan="4">Vistor Entring Time : <?php  echo $row['EnterDate'];?><br>
        <?php echo $row['remark']; ?></td>
  



<!--
<th>Out Time</th>
<td><?php// echo $row['outtime']; ?>  </td> 
-->
<?php } ?>

  </tr>


</table>                        
      <?php }  ?>                        </div>
                              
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