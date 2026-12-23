<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$sql_dir=0;
$error="";
$msg="";
$rep_status="";
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['add']))
{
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
        <title>Dashboard - PDS - DS Office Admin</title>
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
                        <h4 class="mt-4">Manage Inventory Repairs</h4>
						
	<!---->					
		                     <div class="row">
			 <div class="card-body">
				   
				    <button type="button" style=" background-color: #6567C9; border: none;  height:30px;" class="btn btn-primary btn-sm"><a href="rep_employee_issued_details.php" style=" color:#FFFFFF;">Employee Inventory Details </a></button>
				
                        </div>           </div>
	<!---->					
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




</div>
							</div>
                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
                                            <th>Item Name</th>
                                            <th>Employee Name</th>
                                            <th>Department Name</th>
											<th>Status</th>

                                            <th>Action</th>
                                        </tr>
                                    </thead>
									<tbody>
<?php 

$sql = "SELECT * from inv_issue_item";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{  
 
$itemID=$result->item_id ;  
    
$sql2 = "SELECT * from inv_item where item_id=:itemID";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':itemID',$itemID,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$item = $result2->item_name;
$serial_No = $result2->serial_No;
}

$DID=$result->dept_id;        
$sql3 = "SELECT * from tbldepartments where id=:DID";
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':DID',$DID,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{
$department = $result3->DepartmentName;
}

$EId=$result->EmpId;        
$sql4 = "SELECT * from tblemployees where EmpId=:EId";
$query4 = $dbh -> prepare($sql4);
$query4->bindParam(':EId',$EId,PDO::PARAM_STR);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
foreach($results4 as $result4)
{
$emp = $result4->FirstName;

}

$sql6 = "SELECT * from inv_repair where item_id=:itemID";
$query6 = $dbh -> prepare($sql6);
$query6->bindParam(':itemID',$itemID,PDO::PARAM_STR);
//$query6->bindParam(':rep_id',$rep_id,PDO::PARAM_STR);

$query6->execute();
$results6=$query6->fetchAll(PDO::FETCH_OBJ);
foreach($results6 as $result6)
{
$rep_status=$result6->rep_status;
$rep_id=$result6->rep_id;

if ( $rep_status>=1 and $rep_status<4 ){




             ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
											<td><a href="inv_view_item_details.php?item_id=<?php echo htmlentities($result->item_id);?>"><?php echo $item;?>&nbsp;(<?php echo $serial_No;?>)</a></td>
											<td><?php echo $emp;?></td>
											<td><?php echo $department;?></td>
											
											
                                                
                                                
											
											<?php 
                                                   
                                                if ($rep_status==1 ){
                                                     ?>
                                                <td style="background-color:#bef5d7">
                                                
                                                 Waiting for response  
												 <input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												 </td>
                                                <?php
                                                } ?>
    
												<?php 
													
                                                if ($rep_status==2){
                                                     ?>
                                                <td style="background-color: #C98ACA;">
                                                
                                                 Attend for job by IT Uint 
												 <input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												 </td>
												
												<?php
                                                } ?>
												
												<?php 
													
                                                if ($rep_status==3){
                                                     ?>
                                                <td style="background-color:#9cc3f8">
                                                
                                                 Attend for job by Stores 
												 <input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												 </td>
												
												<?php
                                                } ?>
    
												<?php 
                                                    
                                                if ($rep_status==4){
                                                     ?>
                                                <td style="background-color:#f8e9a6;">
                                                 Completed  
												 <input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result3->item_id);?>" hidden/>
												 </td>
                                                <?php }
                                                ?>
											
											
											

                                            <td><a href="rep_repair_status.php?item_id=<?php echo htmlentities($result->item_id);?>"><i class="material-icons">mode_edit</i></a>
											
											</td>
                                        </tr>
                                         <?php $cnt++;}}} }?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
                            </div>
                        </div>
							
                      </div></div></div>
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