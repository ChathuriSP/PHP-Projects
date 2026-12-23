<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
$error="";
$msg="";
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
    date_default_timezone_set('Asia/Colombo');
if(isset($_GET['del']))
{
$uom_id=$_GET['del'];
$sql = "delete from  tbl_leave  WHERE leave_id=:leave_id";
$query = $dbh->prepare($sql);
$query -> bindParam(':leave_id',$leave_id, PDO::PARAM_STR);
$query -> execute();
$msg="Leave Record Deleted";

}
$eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT * from  tblemployees where NIC=:eidemp";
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
            //$EmpDep=$resultemp->Department;
 }}

if(isset($_POST['add']))
{
$name=$_POST['name'];
$date_of_appo=$_POST['date_of_appo'];
$reg_no=$_POST['reg_no'];   
$FromDate=$_POST['FromDate'];   
$ToDate=$_POST['ToDate'];  
$leave_type=$_POST['leave_type'];   
$leave_days=$_POST['leave_days'];   
$reason=$_POST['reason'];
$medical_status=$_POST['medical_status'];   
$acting_des=$_POST['acting_des'];    
$PostingDate=date("Y-m-d h:i:sa");  


  $sqlr=mysqli_query($conn,"INSERT INTO tbl_leave(name,date_of_appo,reg_no,FromDate,ToDate,leave_type,leave_days,medical_status,acting_des,PostingDate,reason,leave_status) value('$name','$date_of_appo','$reg_no','$FromDate','$ToDate','$leave_type','$leave_days','$medical_status','$acting_des','$PostingDate','$reason','0')");
  


    if ($sqlr) {
	
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
    }
//header('Location:add_records.php');
mysqli_close($conn);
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
        <title>WMS - Leaves</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>
		
		<script>
    $(document).ready(function(){
        $("#modalbtn").click(function(){
            $("#myModal").modal('show');
        });
    });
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
 <?php include('includes/header.php');?>
 
		<!--sidebar-->
		
		<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php include('includes/sidebar.php');?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
					
                        <h4 class="mt-4">නිවාඩු කළමනාකරණය</h4>
						<div class="row">
						     <table align="right" width="100%" style="font-size: 10px;">
                                <tr>
								<td  width="72%"></td><td></td>
                                <td style="background-color:#82d382" width="2%"></td><td>Approved</td>
                                <td style="background-color:#ed4848" width="2%"></td><td>Not Approved</td>
                                <td style="background-color:#ebb34b" width="2%"></td><td>Please Call</td>
                                <td style="background-color:#9cb2e5" width="2%"></td><td>Waiting</td>
                                </tr>
                            </table>
</div>

                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
											<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

<div class=" card mb-4"><div class="btnpopup">
                         <div>
<!---------->
							<!--<button type="button" id="modalbtn" class="btn-sm btn btn-success" style="float: right; " data-toggle="modal">+ නිවාඩු ඉල්ලීම</button>-->
							<!-- Modal HTML -->

<!----->
</div>
							</div>
                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>අනු.අං.</th>
                                            <th>නම</th>
											<th>මුල් පත්වීම් දිනය</th>
											<th>ලි.ප. අංකය</th>
                                            <th>නිවාඩු ඉල්ලන දින (සිට)</th>
                                            <th>නිවාඩු ඉල්ලන දින (දක්වා)</th>
                                            <th>ඉල්ලුම් කරන නිවාඩු වර්ගය</th>
                                            <th>නිවාඩු දින ගණන</th>
<!--											<th>නිවාඩු ඉල්ලීමට හේතුව</th>
											<th>වෛද්‍ය සහතික ඉදිරිපත් කරන්නේද?</th>
											<th>වැඩ බැලීමට යොදා ඇති පිළිවෙල</th>
-->											<th>දිනය</th>
											<th>සටහන</th>
                                            <th></th>
                                        </tr>
                                    </thead>
									<tbody>
<?php $sql = "SELECT * from tbl_leave ORDER BY PostingDate DESC";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><a href="leaveDetails.php?leave_id=<?php echo htmlentities($result->leave_id);?>"><?php echo htmlentities($result->name);?></a></td>
                                            <td><?php echo htmlentities($result->date_of_appo);?></td>
                                            <td><?php echo htmlentities($result->reg_no);?></td>
                                            <td><?php echo htmlentities($result->FromDate);?></td>
                                            <td><?php echo htmlentities($result->ToDate);?></td>
                                            <td><?php echo htmlentities($result->leave_type);?></td>
                                            <td><?php echo htmlentities($result->leave_days);?></td>
											<!--<td><?php //echo htmlentities($result->reason);?></td>
                                            <td><?php //echo htmlentities($result->medical_status);?></td>
                                            <td><?php // echo htmlentities($result->acting_des);?></td>-->
                                            <td><?php echo htmlentities($result->PostingDate);?></td>
											   <?php 
                                                    $leave_status=$result->leave_status;
												?>	
                                 <?php if ($leave_status==0 ){  ?><td style="background-color:#9cb2e5"><span style="color: white">Waiting for Approval</span></td> <?php  } ?>
								<?php if ($leave_status==1 ){  ?><td style="background-color:#ebb34b"><span style="color: white">Please Call for Approval</span></td> <?php  } ?>
								<?php if ($leave_status==2 ){  ?><td style="background-color:#82d382"><span style="color: white">Approved </span></td> <?php  } ?>
								<?php if ($leave_status==3 ){  ?><td style="background-color:#ed4848"><span style="color: white">Not Approved</span></td> <?php  } ?>
    
												

                                            <td><a href="editleave.php?leave_id=<?php echo htmlentities($result->leave_id);?>"><img src="assets/img/edit.png"/></a>
											<a  href="leaves.php?del=<?php echo htmlentities($result->leave_id);?>" onClick="return confirm('Do you want to delete?');"> <img src="assets/img/delete.png"/></a>
											</td>
                                        </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
                            </div>
                                </div></div></div></div>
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