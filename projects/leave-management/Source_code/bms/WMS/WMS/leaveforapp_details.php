<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$sql_dir=0;
$error="";
$msg="";
$remark_date="";
//$rep_status="";
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['add']))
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
 }}}
 //  Approval
  if(isset($_POST['addl']))
{
 $today=date('Y-m-d H:s:m');
$leave_id=intval($_GET['leave_id']);
$leave_status=$_POST['leave_status']; 
$principal_remark=$_POST['leave_status']; 
 	$sql_app="UPDATE tbl_leave SET remark_date='$today',leave_status='$leave_status',principal_remark='$principal_remark' WHERE leave_id='$leave_id'";
	if($leave_status > 0){
	$res= mysqli_query($conn, $sql_app) or die(mysqli_error());
	}
if($res)
{
    
$msg="වාර්තාව සාර්ථකව යාවත්කාලීන කරන ලදී";
}
else 
{
$error="කරුණාකර නැවත උත්සාහ කරන්න";
}  }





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
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
<!--		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<!--<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>-->
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
		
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
                        <h4 class="mt-4">නිවාඩු විස්තරය</h4>
						<a class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" onClick="history.back()" >Back</a></h4>
	<!---->					
		                     <div class="row">
			 <div class="card-body">
				   
				    <!--<button type="button" style=" background-color: #6567C9; border: none;  height:30px;" class="btn btn-primary btn-sm"><a href="rep_employee_issued_details.php" style=" color:#FFFFFF;">Employee Inventory Details </a></button>-->
				
                        </div>           </div>
	<!---->					
				<div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4" style="background-color:#FFFF99;" id="GFG">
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
{  

  ?> 

                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											 <div class="col-md-12">
											 <table>
											 <tbody>
												 <tr>
													 <td width="50%;"><label class=" mb-1" for="dept_id"><b>නම </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="cat_id"><b>මුල් පත්වීම් දිනය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->date_of_appo);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="item_name"><b>ලි.ප. අංකය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->reg_no);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="brand"><b>නිවාඩු ඉල්ලන දින </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->FromDate);?></td><td><b>&nbsp;සිට</b>&nbsp;&nbsp;&nbsp;<?php echo htmlentities($result->ToDate);?>&nbsp;&nbsp;දක්වා</td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="model"><b>ඉල්ලුම් කරන නිවාඩු වර්ගය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->leave_type);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="serial_No"><b>නිවාඩු දින ගණන </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->leave_days);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="price"><b>නිවාඩු ඉල්ලීමට හේතුව </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->reason);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="warranty"><b>වෛද්‍ය සහතික ඉදිරිපත් කරන්නේද? </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->medical_status);?> </td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="warranty"><b>වැඩ බැලීමට යොදා ඇති පිළිවෙල</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->acting_des);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="warranty"><b>දිනය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->PostingDate);?></td>
												 </tr>
											 </tbody>
											 </table>
												
                                            	</div>
											
                                            </div><?php }}?><br>
<!------waiting--->
											<?php
								 $leave_status=$result->leave_status;
									if ( $leave_status==0 ){
								?>
											
											
											<div class="form-group">
											<hr>
											<b>නිවාඩු අනුමත සටහන : </b><br><br>
									<input type="radio" id="leave_status" name="leave_status" value="2" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="3" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Not Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="1" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Please Call </label>
									
									<br><br>
									
                                            <div class="form-row col-md-12">
                                              
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="principal_remark">සටහන :</label>

												<input class="form-control " id="principal_remark" name="principal_remark" type="text" placeholder="" />

													</div>
                                                </div>
									
											
<!--										<button   type="submit" name="approve" onClick="return valid();" id="approve" class="btn btn-sm btn-success">Approved</button>
										<button   type="submit" name="notapprove" onClick="return valid();" id="notapprove" class="btn btn-sm btn-danger">Not Approved</button>
										<button   type="submit" name="call" onClick="return valid();" id="call" class="btn btn-sm btn-warning">Please Call</button>-->	
										
										<br><input type="submit" name="addl"  id="addl" class="btn btn-primary btn-sm" value="වාර්ථාව එකතු කරන්න">
										</div>
										<?php } ?>
<!----Please call--->										
										<?php
								 $leave_status=$result->leave_status;
									if ( $leave_status==1 ){
								?>
											
											
											<div class="form-group">
											<hr>
											<b>නිවාඩු අනුමත සටහන : </b><br><br>
									<input type="radio" id="leave_status" name="leave_status" value="2" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="3" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Not Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="1" checked="checked" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Please Call </label>
									
									<br><br>
									
                                            <div class="form-row col-md-12">
                                              
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="principal_remark">සටහන :</label>

												<input class="form-control " id="principal_remark" name="principal_remark" type="text" placeholder="" />

													</div>
                                                </div>
									
											
<!--										<button   type="submit" name="approve" onClick="return valid();" id="approve" class="btn btn-sm btn-success">Approved</button>
										<button   type="submit" name="notapprove" onClick="return valid();" id="notapprove" class="btn btn-sm btn-danger">Not Approved</button>
										<button   type="submit" name="call" onClick="return valid();" id="call" class="btn btn-sm btn-warning">Please Call</button>-->	
										
										<br><input type="submit" name="addl"  id="addl" class="btn btn-primary btn-sm" value="වාර්ථාව එකතු කරන්න">
										</div>
										<?php } ?>
<!------please call end--->	
<!--Approved-->
										<?php
								 $leave_status=$result->leave_status;
									if ( $leave_status==2 ){
								?>
											
											
											<div class="form-group">
											<hr>
											<b>නිවාඩු අනුමත සටහන : </b><br><br>
									<input type="radio" id="leave_status" name="leave_status" value="2" checked="checked"><label for="leave_status">&nbsp;&nbsp;&nbsp;Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="3" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Not Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="1"  ><label for="leave_status">&nbsp;&nbsp;&nbsp;Please Call </label>
									
									<br><br>
									
                                            <div class="form-row col-md-12">
                                              
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="principal_remark">සටහන :</label>

												<input class="form-control" id="principal_remark" name="principal_remark" type="text" placeholder="" />

													</div>
                                                </div>
										
										<br><input type="submit" name="addl"  id="addl" class="btn btn-primary btn-sm" value="වාර්ථාව එකතු කරන්න">
										</div>
										<?php } ?>

<!----End Approved----->
<!--Not Approved-->
										<?php
								 $leave_status=$result->leave_status;
									if ( $leave_status==3 ){
								?>
											
											
											<div class="form-group">
											<hr>
											<b>නිවාඩු අනුමත සටහන : </b><br><br>
									<input type="radio" id="leave_status" name="leave_status" value="2" ><label for="leave_status">&nbsp;&nbsp;&nbsp;Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="3" checked="checked"><label for="leave_status">&nbsp;&nbsp;&nbsp;Not Approved </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" id="leave_status" name="leave_status" value="1"  ><label for="leave_status">&nbsp;&nbsp;&nbsp;Please Call </label>
									
									<br><br>
									
                                            <div class="form-row col-md-12">
                                              
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="principal_remark">සටහන :</label>

												<input class="form-control" id="principal_remark" name="principal_remark" type="text" placeholder="" />

													</div>
                                                </div>
										
										<br><input type="submit" name="addl"  id="addl" class="btn btn-primary btn-sm" value="වාර්ථාව එකතු කරන්න">
										</div>
										<?php } ?>

<!----End Not Approved----->		
		
										</form>



                                </div>
                            </div>
							<!--<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button>-->
                        </div>
							
                    </div></div>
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
				<script>
		function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=3508, width=2480'); 
            a.document.write('<html>'); 
            a.document.write('<body ><center><img src="assets/img/bmslogo.png" width="125" height="150"><br><h2>ශ්‍රී සංඝමිත්තා බාලිකා ජාතික පාසල,  මාතලේ</h2> <h3><u>නිවාඩු විස්තරය</u></h3></center><br> <br>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
		
		
    </body>
</html>
<?php //} ?> 