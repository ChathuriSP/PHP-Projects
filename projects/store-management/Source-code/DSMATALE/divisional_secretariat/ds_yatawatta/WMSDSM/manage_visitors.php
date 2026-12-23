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

//$eid=intval($_GET['empid']);
//$sql = "SELECT FirstName,EmpId from  tblemployees where NIC=:eid";
//$query = $dbh -> prepare($sql);
//$query->bindParam(':eid',$eid,PDO::PARAM_STR);
//$query->execute();
//$results=$query->fetchAll(PDO::FETCH_OBJ);
//$cnt=1;
//if($query->rowCount() > 0)
//{
//foreach($results as $result)
//{               
//            $EmpName=$result->FirstName;
//            $EmpID=$result->EmpId;
//                               
//                        }}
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
                           <h4 class="mt-4 ">Your Visitors Info</h4>
                         <div class="bs-example">
                              <?php
                            $role=$_SESSION['roleId'];
                            if($role<5){
                            ?>
                            <a href="all_visitors.php" class="btn btn-sm btn-info">All Visitors</a> 
                             
                              <?php
                            }
                            ?>
                                                        
                          <table align="right" width="28%" style="font-size: 10px;">
                                <tr>
                                <td style="background-color:#f2675b" width="7%"></td><td>Add Your Remark</td>
                               
                                </tr>
                            </table>
                             <br>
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


                                              <th>ReasontoMeet</th>
                                              <th>EnterDate</th>
                                              <th>Remark</th>
                                            </tr>
                                        </thead>
                                         <tbody>
                                         <?php

$empID=$_SESSION['alogin'];

    $suemp=mysqli_query($conn,"select * from tblemployees where NIC='$empID'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['EmpId'];
    
      
    
$ret=mysqli_query($conn,"select vm.id,v.FullName,vm.ReasontoMeet,vm.EnterDate,vm.remark,vm.nic from vms_visitor as v,vms_meet as vm, tblsubject as s where vm.nic=v.nic and vm.sub_id=s.sub_id and s.emp_no='$EMP_CODE' order by vm.EnterDate DESC");
$num=mysqli_num_rows($ret);
    
if($num>0){
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    
$su=mysqli_query($conn,"select *from tblsubject where sub_id='".$row['sub_id']."'");
    $rowsub=mysqli_fetch_array($su);
$de=mysqli_query($conn,"select *from tbldepartments where id='".$row['dep_id']."'");
    $rowdep=mysqli_fetch_array($de);

?>

              
                <tr data-row-id="<?php echo $row['id'];?>" >
                  <td><?php echo $cnt;?></td>
                    <td><a href="visiter_details.php?editid=<?php echo $row['id'];?>"><?php  echo $row['nic'];?></a></td>
                  <td><?php  echo $row['FullName'];?></td>
                  
                <td><?php  echo $row['ReasontoMeet'];?></td>
                  <td><?php  echo $row['EnterDate'];?></td>
                    
                    <?php  if($row['remark']==''){   ?>
                            <td  style="background-color:#f2675b"><?php echo $row['remark']; ?>
                            </td>
                    
                            <?php   }else{ ?>
                                <td style="background-color:#bfc7f4"><?php  echo $row['remark']; ?></td> 
                            <?php }?>
                   
<!--                     <td><a href="visiter_details.php?editid=<?php //echo $row['nic'];?>"><i class="fa fa-edit fa-1x"></i></a></td>-->
             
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
         <script type="text/javascript">
$(document).ready(function(){
  $('td.editable-col').on('focusout', function() {
    data = {};
    data['val'] = $(this).text();
    data['id'] = $(this).parent('tr').attr('data-row-id');
    data['index'] = $(this).attr('col-index');
      if($(this).attr('oldVal') === data['val']){
    return false;
      }
    $.ajax({   
          
          type: "POST",  
          url: "visitor_remark.php",  
          cache:false,  
          data: data,
          dataType: "json",       
          success: function(response)  
          {   
            //$("#loading").hide();
            if(response.status) {
              $("#msg").removeClass('alert-danger');
              $("#msg").addClass('alert-success').html(response.msg);
            } else {
              $("#msg").removeClass('alert-success');
              $("#msg").addClass('alert-danger').html(response.msg);
            }
          }   
        });
  });
});

</script>
    </body>
</html>
<?php } ?>