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
if(isset($_POST['update']))
{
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
 
$leave_id=intval($_GET['leave_id']); 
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
  

//$sqlu="update tbl_leave set name=:name,date_of_appo=:date_of_appo,reg_no=:reg_no,FromDate=:FromDate,ToDate=:ToDate,leave_type=:leave_type,leave_days=:leave_days,reason=:reason,medical_status=:medical_status,acting_des=:acting_des where leave_id=:leave_id";
//$query = $dbh->prepare($sqlu);
//$query->bindParam(':name',$name,PDO::PARAM_STR);
//$query->bindParam(':date_of_appo',$date_of_appo,PDO::PARAM_STR);
//$query->bindParam(':reg_no',$reg_no,PDO::PARAM_STR);
//$query->bindParam(':FromDate',$FromDate,PDO::PARAM_STR);
//$query->bindParam(':ToDate',$ToDate,PDO::PARAM_STR);
//$query->bindParam(':leave_type',$leave_type,PDO::PARAM_STR);
//$query->bindParam(':leave_days',$leave_days,PDO::PARAM_STR);
//$query->bindParam(':reason',$reason,PDO::PARAM_STR);
//$query->bindParam(':medical_status',$medical_status,PDO::PARAM_STR);
//$query->bindParam(':acting_des',$acting_des,PDO::PARAM_STR);
//
//
//$query->execute();

$sqlu=mysqli_query($conn,"update tbl_leave set name='$name',date_of_appo='$date_of_appo',reg_no='$reg_no',FromDate='$FromDate',ToDate='$ToDate',leave_type='$leave_type',leave_days='$leave_days',reason='$reason',medical_status='$medical_status',acting_des='$acting_des'  where leave_id='$leave_id'");     


if($sqlu)
{
$msg="වාර්තාව සාර්ථකව යාවත්කාලීන කරන ලදී";
}
else 
{
$error="කරුණාකර නැවත උත්සාහ කරන්න";
}
//mysqli_close($conn);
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
                        <h4 class="mt-4">Update Leaves (නිවාඩු යාවත්කාලීන කිරීම)<a href="leaves.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
				<div class=" card mb-4" style="background-color:#ffc1075c;">
                            <div class="card-body">

<?php 
$leave_id=intval($_GET['leave_id']);
$sql = "SELECT * from tbl_leave WHERE leave_id=:leave_id";
$query = $dbh -> prepare($sql);
$query-> bindParam(':leave_id',$leave_id, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?> 

                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                                <div class="col-md-6">
                                                    <div class="form-group">
													<label class="small mb-1" for="name">නම</label>
													<input class="form-control py-4" id="name" readonly name="name" type="text" required value="<?php echo htmlentities($result->name);?>"/>
													</div>
                                                </div>
												

												
                                                <div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="date_of_appo">මුල් පත්වීම් දිනය</label>
													<input class="form-control py-4 validate" id="date_of_appo" name="date_of_appo" readonly type="date" value="<?php echo htmlentities($result->date_of_appo);?>" required/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="reg_no">ලි.ප. අංකය</label>
													<input class="form-control py-4 validate" id="reg_no" name="reg_no" type="text" value="<?php echo htmlentities($result->reg_no);?>" required/>
													</div>
                                                </div>
											</div>
											<div class="form-row">
                                                    <div class="col-md-12"><label class="small mb-1">නිවාඩු ඉල්ලන දින :</label></div>
													
													<div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="FromDate">සිට</label>
													<input class="form-control py-4 validate" id="FromDate" name="FromDate"  type="date" value="<?php echo htmlentities($result->FromDate);?>" required/>
													</div></div>
													<div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="ToDate">දක්වා</label>
													<input class="form-control py-4 validate" id="ToDate" name="ToDate"  type="date" value="<?php echo htmlentities($result->ToDate);?>" required/>
</div>
													
                                                </div>

												<div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="leave_type">ඉල්ලුම් කරන නිවාඩු වර්ගය</label>
													<select  name="leave_type" autocomplete="off" class="form-control " required >
													<option value="<?php echo htmlentities($result->leave_type);?>"><?php echo htmlentities($result->leave_type);?></option>
													<option value="0">-</option>
													<?php $sql1 = "SELECT * from tbl_leavetype";
													$query1 = $dbh -> prepare($sql1);
													$query1->execute();
													$results1=$query1->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query1->rowCount() > 0)
													{
													foreach($results1 as $result1)
													{   ?>                                            
													<option value="<?php echo htmlentities($result1->leave_type);?>"><?php echo htmlentities($result1->leave_type);?></option>
													<?php }} ?>
													</select>
													</div>
												</div>
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="leave_days">නිවාඩු දින ගණන</label>
													<input class="form-control py-4 validate" id="leave_days" name="leave_days" type="text" value="<?php echo htmlentities($result->leave_days);?>" required/>
													</div>
                                                </div>
												
											</div>

											<div class="form-row">
																							 
												 <div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="reason">නිවාඩු ඉල්ලීමට හේතුව</label>
													<input class="form-control py-4 validate" id="reason" name="reason" type="text" value="<?php echo htmlentities($result->reason);?>" required/>
													</div>
                                                </div>
												
												<div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="medical_status">වෛද්‍ය සහතික ඉදිරිපත් කරන්නේද?</label>
													<input class="form-control py-4 validate" id="medical_status" name="medical_status" type="text" value="<?php echo htmlentities($result->medical_status);?>" required/>
													</div>
                                                </div>
												<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="acting_des">වැඩ බැලීමට යොදා ඇති පිළිවෙල</label>
													<input class="form-control py-4 validate" id="acting_des" name="acting_des" type="text" value="<?php echo htmlentities($result->acting_des);?>" required/>
													</div>
                                                </div>
												
											</div>
												
											<?php }}?>
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-primary ">Update</button>
											                              </div>
											
                                        </form>
                                </div></div>
                                </div>
                            </div></div></div>
                        
							
                       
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