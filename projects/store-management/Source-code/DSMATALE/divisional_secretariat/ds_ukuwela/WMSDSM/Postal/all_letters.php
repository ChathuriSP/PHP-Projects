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
      date_default_timezone_set('Asia/Colombo');
     $createdDate=date("Y-m-d");
    
 
    
    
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
                               
                        }}

    if(isset($_POST['action'])) {
   $lettrid=$_GET['letterid'];
//     $LETTERID=explode("-",$lettrid);
//$lid=$LETTERID[0];
//$Identiy=$LETTERID[1];
          

     $Orderaction=$_POST['orderforaction'];

       $query2=mysqli_query($conn,"UPDATE postal_letter_details SET order_action='$Orderaction-$EmpName' WHERE id='$lettrid'");

    if ($query2) {
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
        header('Location:all_letters.php');
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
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
        <title>Postal Management - WMS</title>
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
                           <h4 >Letters</h4>
                        <div class="bs-example">
                            
                          <?php  if($Emprole < 5 ){ ?>
                        
<!--                            <a href="myletters.php" class="btn btn-sm btn-info">My Letters</a> -->
                            <a href="myletters.php" class="btn btn-sm btn-info">My Letters</a> 
                            <a href="all_letters.php"  class="btn btn-sm btn-primary" >All Letters</a>
                        
                        <?php   }else if($Emprole==12){?>
                             <a href="division_letters.php" class="btn btn-sm btn-dark">Letters</a> 
                            <a href="postal_management.php" role="button" class="btn btn-sm btn-danger">New Letters</a>
   <?php }  ?>
                            </div>
              <?php if($Emprole==10 ){ ?>
                         <div align="right">
                            <a href="postal_management.php" role="button" class="btn btn-sm btn-danger">New Letters</a>
                      
                            </div>
                      
                        <?php }?>
                            <table align="center" width="28%" style="font-size: 12px;">
                                <tr>

                                <td style="background-color:#e81504" width="7%"></td><td>ඉතා හදිසියි </td>
                                
                                </tr>
                            </table>
                        <br>
                         <div class="card mb-4">
                        <div class="card-body">

                                <div class="table-responsive">
                                      <?php if($errorSub){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($errorSub); ?> </div><?php } 
                else if($msgSub){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msgSub); ?> </div><?php }?>
                                     <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">
                  <th>අනු අංකය</th>
                <th> ලිපියේ ලැබුණු දිනය</th>
              
              <th>ලියාපදිංචි අංකය</th>
              <th> යොමු අංකය</th>
              
              <th>මාතෘකාව</th>
              <th>ලැබුනේ කොහෙන්ද?</th>

              
              <th> බලන්න</th> 
                <th> අංශය</th> 
                <th> විෂය</th> 
                <th> විෂය නිලධාරී</th>
                                                  <th> නියෝගය</th>
            <th> පිලිතුර යැවූ ගොනුව</th>
              <th> තාවකාලික පිලිතුර</th>
              <th> අවසන් පිලිතුර</th>
                                      
             
            
              
                </tr>
                                        
                                        </thead>
                                       <?php


                    $ret=mysqli_query($conn,"select * from  postal_letter_details where division='$EmpDep' order by created_date DESC");


                    $cnt=1;
                    while ($row=mysqli_fetch_array($ret)) {
                        
                        $subID=$row['subject'];

                            $querysss=mysqli_query($conn,"select * from tblsubject where id='$subID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                        
                         $EMPID=$fech_rowsss['emp_no'];
                         $DEPID=$row['division'];

                            $queryeee=mysqli_query($conn,"select * from tblemployees where EmpId='$EMPID'");
                                    $fech_roweee=mysqli_fetch_array($queryeee);
                        
                            $queryDEP=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$DEPID'");
                                    $fech_rowDEP=mysqli_fetch_array($queryDEP);
                            $important=$row['important'];   
                        if($important=='important'){
                            $colorimp='#e81504';
                        }
                        else{
                             $colorimp='none';
                        } 
                        ?>
              
                <tr>
                  <td ><?php echo $cnt;?></td>
                  <td><?php echo $row['l_recieve_date']; ?></td>
                  <td><?php echo $row['l_reg_no']; ?></td>
                  <td><?php echo $row['l_my_no']; ?></td>
                  <td><?php echo $row['l_topic']; ?></td>
                  <td><?php echo $row['l_from']; ?></td>
<!--                  <td><?php //echo $row['l_recieve_date']; ?></td>-->
<!--                  <td><?php //echo $row['l_file']; ?></td>-->
                    <td style="background-color:<?php  echo $colorimp; ?>"><a href="Letters/<?php echo $row['l_file']; ?>" target="_blank"><font color="<?php  if($colorimp=='#e81504'){echo'white';} ?>">View</font></a></td>
<!--                    <td><a href="Letters/'<?php //echo $row['l_file']; ?>" download>Download</a></td>-->
                    <td><?php echo $fech_rowDEP['DepartmentShortName']; ?></td>
                    <td><?php echo $fech_rowsss['sub_name']; ?></td>
                    <td><?php echo $fech_roweee['FirstName']; ?></td>
                     <?php if($Emprole<5 || $Emprole=11){
                        $ORaction=$row['order_action'];
                            if($ORaction==''){
                    ?>  
                    
                    
                    
                    <td> <br><a class="modalLink badge badge-dark" href="#myModalActionFlie"  data-id="<?php echo $row['id'];?>-ORDER" data-toggle="modal">Order for Action </a></td>
                    
                    
                    <?php 
                                          }
                        else{
                            ?>
                    
                            <td><?php echo $row['order_action']; ?></td>
                    <?php
                        }}else{
                    ?>
                   <td>
                       <?php echo $row['order_action']; ?></td>
                    
                    <?php } ?>
                  
                    <td><?php echo $row['action_file']; ?></td>
                    <td><?php echo $row['tempory_action']; ?></td>
                    <td><?php echo $row['action_taken']; ?></td>
                     
                </tr>
                <?php 
                    $cnt=$cnt+1;
                    }?>
                                    </table>
                                </div>
                            </div>
                        </div>    
                    </div>
                </main>
          <!------------------model Orders for action --------->
                  <!-- Modal3 -->
                <div id="myModalActionFlie" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
           
        </div>
    </div>
</div>
                 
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
            
$('.modalLink').click(function(){
    var lid=$(this).attr('data-id');
   
    $.ajax({url:"action_taken.php?lid="+lid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
        
  <script>
                               var loadFile = function(event) {
                                    var image = document.getElementById('output');
                                    image.src = URL.createObjectURL(event.target.files[0]);
                                };
                            </script>
    </body>
</html>
<?php } ?>