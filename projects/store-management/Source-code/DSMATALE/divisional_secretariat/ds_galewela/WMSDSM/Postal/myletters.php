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

    
 if(isset($_POST['action'])) {
   $lettrid=$_GET['letterid'];
     $LETTERID=explode("-",$lettrid);
$lid=$LETTERID[0];
$Identiy=$LETTERID[1];
          

if($Identiy=='F'){
     $action=$_POST['actionfile'];

       $query2=mysqli_query($conn,"UPDATE postal_letter_details SET action_file='$action' WHERE id='$lid'");
}if($Identiy=='T'){
     $action=$_POST['temporaryaction'];

       $query2=mysqli_query($conn,"UPDATE postal_letter_details SET tempory_action='$action' WHERE id='$lid'");
}if($Identiy=='A'){
         $action=$_POST['actiontaken'];
            $filetemp=$_FILES['answer']['tmp_name'];
                      $filename=$_FILES['answer']['name'];
                      $filetype=$_FILES['answer']['type'];
                      $filepath='uploadAnswers/'.$filename;
                      move_uploaded_file($filetemp, $filepath);



    if(!empty($filename)){
     $query2=mysqli_query($conn,"UPDATE postal_letter_details SET action_taken='$action',answer_file='$filename' WHERE id='$lid'");

        }
        else{
          $query2=mysqli_query($conn,"UPDATE postal_letter_details SET action_taken='$action' WHERE id='$lid'");

        }
       
}
    if ($query2) {
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
        header('Location:myletters.php');
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
    }

 } 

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
                           <h4 class="mt-4 ">My Letters</h4>
                         
                         <?php if($Emprole < 5 || $Emprole==12 || $Emprole==11){ ?>
                        <div class="bs-example">
                            <a href="myletters.php" class="btn btn-sm btn-info">My Letters</a> 
                            <a href="all_letters.php"  class="btn btn-sm btn-primary" >All Letters</a>
                        </div>
                        <?php   }  ?>
                        <div class="card mb-4">
<!--                            <div class="card-header"><i class="fas fa-table mr-1"></i>DataTable Example</div>-->
                            <div class="card-body">
                                <div class="table-responsive">
                                      <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>


                                        <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
   <th>අනු අංකය</th>
                <th> ලිපියේ දිනය</th>
              
              <th>ලියාපදිංචි අංකය</th>
              <th> යොමු අංකය</th>
              
              <th>මාතෘකාව</th>
              <th>ලැබුනේ කොහෙන්ද?</th>
              <th> ලැබුණු දිනය</th>
<!--              <th> ලිපිය</th>-->
              <th> බලන්න</th>
              <th> බාගතකරන්න</th>
                                                  <th> නියෝගය</th>
              <th> පිලිතුර යැවූ ගොනුව</th>
              <th> තාවකාලික පිලිතුර</th>
              <th> අවසන් පිලිතුර</th>
<!--              <th> ක්‍රියාව</th>-->
              
             
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php


                    $ret=mysqli_query($conn,"select * from  postal_letter_details where division='$EmpDep' order by created_date DESC");


                    $cnt=1;$clor='';
                    while ($row=mysqli_fetch_array($ret)) {
                        $subID=$row['subject'];

                            $querysss=mysqli_query($conn,"select * from tblsubject where id='$subID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                        
                         $EMPID=$fech_rowsss['emp_no'];

                        if($EmpID==$EMPID){
                        if(!empty($row['action_taken'])){
                            $clor='#91d0c8';
                        }
                            else{
                                $clor='none';
                            }
                        
                            ?>
                                
              
                <tr style="background-color:<?php echo $clor; ?>">
                  <td><?php echo $cnt;?></td>
                  <td><?php echo $row['l_date']; ?></td>
                  <td><?php echo $row['l_reg_no']; ?></td>
                  <td><?php echo $row['l_my_no']; ?></td>
                  <td><?php echo $row['l_topic']; ?></td>
                  <td><?php echo $row['l_from']; ?></td>
                  <td><?php echo $row['l_recieve_date']; ?></td>
<!--                  <td><?php // echo $row['l_file']; ?></td>-->
                    <td><a href="Letters/<?php echo $row['l_file']; ?>" target="_blank">View</a></td>
                    <td><a href="<?php echo $row['l_file_path']; ?>" download>Download</a></td>
                     <td>
                       <?php echo $row['order_action']; ?></td>
                    <?php
                     if(!empty($row['action_file'])){
                         ?>
                            <td><?php echo $row['action_file']; ?></td>
                    
                    <?php
                         }
                            else{
                                ?>
                    
                     <td><a class="modalLink badge badge-dark" href="#myModalActionFlie"  data-id="<?php echo $row['id'];?>-F" data-toggle="modal">Action File </a></td>
                               <?php
                            }
                    ?>
                   
                    
                    <?php
                     if(!empty($row['tempory_action'])){
                         ?>
                            <td><?php echo $row['tempory_action']; ?></td>
                    
                    <?php
                         }
                            else{
                                ?>
                    
                     <td><a class="modalLink badge badge-warning" href="#myModalTemporyAction"  data-id="<?php echo $row['id'];?>-T" data-toggle="modal">Tempory Action </a></td>
                               <?php
                            }
                    ?>
                   
                    
                    <?php
                     if(!empty($row['action_taken']) || !empty($row['answer_file'])){
                         ?>
                            <td><?php echo $row['action_taken'];
                                 if(!empty($row['answer_file'])){
                                ?> 
                                
                                <br><a href="uploadAnswers/<?php echo $row['answer_file']; ?>" target="_blank">View Answer</a></td>
                 
                    <?php
                                 }
                         }
                            else{
                                ?>
                    
                     <td><a class="modalLink badge badge-success" href="#myModalLetterAction"  data-id="<?php echo $row['id'];?>-A" data-toggle="modal">Final Action </a></td>
                               <?php
                            }
                    ?>
                   
                    
                    
                 
                
                </tr>
                <?php 
                    $cnt=$cnt+1;
                   }}?>
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
    
  <!-- Modal -->
                <div id="myModalActionFlie" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
           
        </div>
    </div>
</div>
    <!-- Modal2 -->
                <div id="myModalTemporyAction" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
           
        </div>
    </div>
</div>
    <!-- Modal3 -->
                <div id="myModalLetterAction" class="modal fade">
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
    </body>
    <script type="text/javascript">
            
$('.modalLink').click(function(){
    var lid=$(this).attr('data-id');
   
    $.ajax({url:"action_taken.php?lid="+lid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
     <script type="application/javascript">
                               var loadFile = function(event) {
                                    var image = document.getElementById('output');
                                    image.src = URL.createObjectURL(event.target.files[0]);
                                };
                            </script>
</html>
<?php } ?>