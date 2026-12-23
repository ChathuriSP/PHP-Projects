<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
$item_id=0;
$rep_status="";

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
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
			$_SESSION['EmpID']=$EmpID;
            $EmpDep=$resultemp->Department;
 }}

    ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - PDS - DS Office Admin</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
		<style>
	 .btnpopup{ margin: 5px;
    }
	
	 .table td{	    padding: 0rem; padding-left:0.2rem;
		}
	
	 .table th{	    padding: 0.25rem;}
		
	
	
	.btn-group-lg>.btn, .btn-lg{
	padding: 0.25rem 0.5rem; 
	font-size: 1rem;
	}
	.table-responsive{ font-size: 13px;}
	
	
	.pb-4, .py-4{
padding-bottom: 0.75rem!important;
    font-size: small;
    padding-top: 0.75rem!important;
}
.form-control{
font-size :small;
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
                        <h4 class="mt-4">Employee Inventory Details
						<!--<a href="employee_issued_details.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>-->
						<a class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" onClick="history.back()" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<?php 
$EmpId=$EmpID;
//$EmpId=intval($_GET['EmpId']);
$sql = "SELECT * from tblemployees where EmpId=:EmpId";
$query = $dbh -> prepare($sql);
$query->bindParam(':EmpId',$EmpId,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{
$employee = $result->FirstName;
$EmpId = $result->EmpId;
$Department = $result->Department;


$sql1 = "SELECT * from inv_issue_item WHERE EmpId=:EmpId";
$query1 = $dbh -> prepare($sql1);
$query1-> bindParam(':EmpId',$EmpId, PDO::PARAM_STR);
$query1->execute();
$results1=$query1->fetchAll(PDO::FETCH_OBJ);
foreach($results1 as $result1)
{     
$item_id = $result1->item_id;
$dept_id = $result1->dept_id;
}

$sql2 = "SELECT * from tbldepartments where DepartmentCode=:Department";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':Department',$Department,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$department = $result2->DepartmentName;
}

     ?> 


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											 <div class="col-md-12">
											 <table>
											 <tbody style="font-size: small;">
												 
												 <tr>
													 <td><label class=" mb-1" for="EmpId"><b>Employee Name </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo $employee;?></td>
												 </tr>
												 <tr>
													 <td width="50%;"><label class=" mb-1" for="dept_id"><b>Department </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo $department;?></td>
												 </tr>
											 </tbody>
											 </table>
												
                                            	</div>
											
                                            </div>
											<?php }}?>
<!---->						
<div class=" card mb-4" >
							<div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
                                            <th>Item Name</th>
											<th>Serial Number</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
									<tbody>
<?php 
//$EmpId=intval($_GET['EmpId']);
$EmpId=$EmpID;


$sql5 = "SELECT * from inv_issue_item WHERE EmpId=:EmpId";
$query5 = $dbh -> prepare($sql5);
$query5-> bindParam(':EmpId',$EmpId, PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
foreach($results5 as $result5)
{     
$item_id = $result5->item_id;
$rep_status= $result5->rep_status;


$sql3 = "SELECT * from inv_item where item_id=:item_id";
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{
$item_name = $result3->item_name;
$serial_No = $result3->serial_No;
}
$remark_status=$result3->remark_status;       
if ( $remark_status==1 ){


//$sql6 = "SELECT * from inv_repair where item_id=:item_id";
//$query6 = $dbh -> prepare($sql6);
//$query6->bindParam(':item_id',$item_id,PDO::PARAM_STR);
//$query6->execute();
//$results6=$query6->fetchAll(PDO::FETCH_OBJ);
//foreach($results6 as $result6)
//{
//$rep_status= $result6->rep_status;







          ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><a href="rep_view_item_details.php?item_id=<?php echo htmlentities($result5->item_id);?>"><?php echo $item_name;?>
											<input id="item_name" type="text" name="item_id[]" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
											 </a></td>
                                            <td><?php echo $serial_No;?>
											<input id="serial_No" type="text" name="serial_No[]" value="<?php echo htmlentities($result3->serial_No);?>" hidden/>
											</td>
											
											<?php 
                                                   
													//$remark_status=$result->remark_status;
                                                if ($rep_status==0 ){
                                                     ?>
                                                <td style="background-color:#FFFFFF;">
                                                
                                                Repair not added yet
												<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												</td>
                                                <?php
                                                } ?>
    
												<?php 
                                                    //$remark_status=$result->remark_status;
													
                                                if ($rep_status==1){
                                                     ?>
                                                <td style="background-color:#bef5d7;">
                                                
                                                 Waiting for response 
												 <input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												  </td>
												
												<?php
                                                } ?>
    
												<?php 
                                                    
													
                                                if ($rep_status==2){
                                                     ?>
                                               <td style="background-color:#C98ACA;">
                                                 Attend for job by IT Unit  
												<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												 </td>
                                                <?php  }
                                                ?>
												<?php 
                                                    
													//$remark_status=$result->remark_status;
                                                if ($rep_status==3){
                                                     ?>
                                                <td style="background-color:#9cc3f8;">
                                                 Attend for job by Stores   
												 <input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												 </td>
                                                <?php }
                                                ?>
												<?php 
                                                    
													//$remark_status=$result->remark_status;
                                                if ($rep_status==4){
                                                     ?>
                                                <td style="background-color:#f8e9a6;">
                                                Completed  
												<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												 </td>
                                                <?php }
                                                ?>
											
											
                                        </tr>
                                         <?php $cnt++;}} //}?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
</div>
<!---->											
                                            <!--<div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-sm" style="background-color: #249348; font-size:13px; padding:inherit; color:#FFFFFF;" >Return</button>
											
											</div>-->
											
                                        </form>
										
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                </main>
				<div><br></div>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2019</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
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