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
if(isset($_GET['lettr']))
{
$lettr=intval($_GET['lettr']);
    $isRead=2;
    $query3=mysqli_query($conn,"UPDATE postal_letter_details SET division='',isRead='$isRead' WHERE id='$lettr'");
    
    }
    
 if(isset($_POST['subject'])) {
     $lid=intval($_GET['letterid']);    
        $isRead=1;
     $Sub=$_POST['subject'];

       $query2=mysqli_query($conn,"UPDATE postal_letter_details SET subject='$Sub',isRead='$isRead' WHERE id='$lid'");

    if ($query2) {
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
        header('Location:division_letters.php');
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
    }

 } 

$eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT FirstName,EmpId,Department from  tblemployees where NIC=:eidemp";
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
                               
                        }} 
    $sqldep = "SELECT * from  tbldepartments where DepartmentCode=:EmpDep";
$querydep = $dbh -> prepare($sqldep);
$querydep->bindParam(':EmpDep',$EmpDep,PDO::PARAM_STR);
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
                           <h4 class="mt-4 "> Letters - <?php echo $DepName; ?></h4>
                        
                       <div align="right">
                            <a href="postal_management.php" role="button" class="btn btn-sm btn-danger">New Letters</a>
                        <a href="all_letters.php" role="button" class="btn btn-sm btn-success">All Letters</a>
                            </div>
                        <div class="bs-example">
<!--
                            <a href="leaves.php" class="btn btn-sm btn-info">All Leaves</a> 
                             
                            <a href="leave_for_approval.php"  class="btn btn-sm btn-primary" >For Aprroval</a>
                            <table align="right" width="28%" style="font-size: 10px;">
                                <tr>
                                <td style="background-color:#82d382" width="7%"></td><td>Approved</td>
                                <td style="background-color:#ed4848" width="7%"></td><td>Not Approved</td>
                                <td style="background-color:#ebb34b" width="7%"></td><td>Please Call</td>
                                <td style="background-color:#9cb2e5" width="7%"></td><td>Waiting</td>
                                </tr>
                            </table>
-->
                        </div>
                       
                        <div class="card mb-4">
<!--                            <div class="card-header"><i class="fas fa-table mr-1"></i>DataTable Example</div>-->
                            <div class="card-body">
                                <div class="table-responsive">
                                      <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<!--                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">-->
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
              <th> විෂය තෝරන්න</th>
              <th> නැවත යවන්න</th>
             
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php


                    $ret=mysqli_query($conn,"select * from  postal_letter_details where division='$EmpDep' order by id DESC");


                    $cnt=1;
                    while ($row=mysqli_fetch_array($ret)) {
    

                        ?>
              
                <tr>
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
                    <form action="division_letters.php?letterid=<?php echo $row['id'];?>" method="post" name="subject">
                      
                        <select id="subject" name="subject" placeholder="Subject" class="form-control" onchange="this.form.submit()">
                             
                           <?php
                        if(!empty($row['subject'])){
                            $sID=$row['subject'];
                            $querysss=mysqli_query($conn,"select * from tblsubject where id='$sID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                            ?>
                                    <option value="<?php echo $fech_rowsss['id']; ?>"><?php echo $fech_rowsss['sub_name']; ?></option>
                            <?php
                        }
                        else{
                            ?>
                             <option value="0">Subject</option>
                            <?php
                        }
                        
                        ?>
                            
                                                        <option value="0">Subject</option>
                                                         <?php
                                                        $subde=mysqli_query($conn,"select * from  tbldepartments where DepartmentCode='$EmpDep'");
                                                        $fechSub=mysqli_fetch_array($subde);
                                                                $depID=$fechSub['id'];

                                                            $query=mysqli_query($conn,"select * from tblsubject where dep_id='$depID'");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['id'].'">'.$fech_row['sub_name'].'</option>';
                                                            } 
                                                        ?>
                                                    </select>
                        
                        </form>
                    </td>
                   
                    
                    
                  <td><a href="division_letters.php?lettr=<?php echo $row['id'];?>" class="badge badge-primary">Resend</a></td>
                
                </tr>
                <?php 
                    $cnt=$cnt+1;
                    }?>
                                          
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