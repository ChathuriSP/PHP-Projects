<?php
session_start();
//error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
$rep_id="";
$rep_status=0;
$item_id=0;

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
    

if(isset($_POST['add']))
{
//$rep_id=$_POST['rep_id'];
$fault=$_POST['fault'];
$req_date=date("Y/m/d"); 
$item_id=intval($_GET['item_id']);  
$EmpID=$_POST['EmpId'];

$sql="INSERT INTO inv_repair(fault,req_date,item_id,EmpId) VALUES(:fault,:req_date,:item_id,:EmpID)";
$query = $dbh->prepare($sql);

$query->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query->bindParam(':EmpID',$EmpID,PDO::PARAM_STR);
$query->bindParam(':fault',$fault,PDO::PARAM_STR);
$query->bindParam(':req_date',$req_date,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();


$sql5 = "SELECT * from inv_repair where item_id=:item_id";
$query5 = $dbh -> prepare($sql5);
$query5->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
foreach($results5 as $result5)
{
$item_id = $result5->item_id;
$rep_id = $result5->rep_id;
   
}      

  $sql_r=mysqli_query($conn,"UPDATE inv_repair SET rep_status='1' where item_id='$item_id' and rep_id='$rep_id' ");   
  $sql_r1=mysqli_query($conn,"UPDATE inv_issue_item SET rep_status='1' where item_id='$item_id'");   


$sql_his="INSERT INTO inv_rep_history(fault,item_id,EmpId,rep_id,date) VALUES(:fault,:item_id,:EmpID,:rep_id,:req_date)";
$query7 = $dbh->prepare($sql_his);
$query7->bindParam(':rep_id',$rep_id,PDO::PARAM_STR);
$query7->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query7->bindParam(':EmpID',$EmpID,PDO::PARAM_STR);
$query7->bindParam(':fault',$fault,PDO::PARAM_STR);
$query7->bindParam(':req_date',$req_date,PDO::PARAM_STR);

$query7->execute();
$lastInsertId = $dbh->lastInsertId();

if($lastInsertId)
{


$msg="Repair added Successfully";
}
else 
{
$error="Something went wrong. Please try again";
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
                        <h4 class="mt-4">Update Items 
						<a href="rep_e_employee_inv_details.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
						<!--<a class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" onClick="history.back()" >Back</a></h4>-->
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body" style="background-color: #9FE7EC;">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<?php 
$item_id=intval($_GET['item_id']);
$sql = "SELECT * from inv_item WHERE item_id=:item_id";
$query = $dbh -> prepare($sql);
$query-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{             
$item_id=$result->item_id;   
$cat_id=$result->cat_id;  


$sql5 = "SELECT * from inv_catagory where cat_id=:cat_id";
$query5 = $dbh -> prepare($sql5);
$query5->bindParam(':cat_id',$cat_id,PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
foreach($results5 as $result5)
{
$category = $result5->cat_name;
}





  ?> 


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                               <div class="col-md-12">
											 <table>
											 <tbody style="font-size: small;">
												 
												 <tr>
													 <td width="50%;"><label class=" mb-1" for="cat_id"><b>Category </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo $category;?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="item_name"><b>Item Name </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->item_name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="brand"><b>Brand </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->brand);?></td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="model"><b>Model </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->model);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="serial_No"><b>Serial Number </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->serial_No);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="price"><b>Price (Rs.) </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->price);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="warranty"><b>Purchase Date </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->date);?> </td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="warranty"><b>Warranty</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->warranty);?></td>
												 </tr>
											 </tbody>
											 </table>
												
                                            	
											
                                            </div>
											<?php //}}?>
<!---->						

							<div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="" width="75%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
                                            <th>Sub Item Serial Number</th>
                                            <th>Sub Item Name</th>
                                        </tr>
                                    </thead>
									<tbody>
<?php 
$item_id=intval($_GET['item_id']);
$sql2 = "SELECT * from inv_sub_item WHERE item_id=:item_id";
$query2 = $dbh -> prepare($sql2);
$query2-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query2->rowCount() > 0)
{
foreach($results2 as $result2)
{               ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo htmlentities($result2->sub_serial_No);?></td>
                                            <td><?php echo htmlentities($result2->sub_item_name);?></td>
                                        </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
                                </table>
						<hr style=" display: block; height: 1px; border: 0; border-top: 1px solid #000; margin: 1em 0; padding: 10px;" />
   <?php 
  //$EmpID=$resultemp->EmpId;
$item_id=intval($_GET['item_id']);
$sql4 = "SELECT * from inv_item WHERE item_id=:item_id";
$query4 = $dbh -> prepare($sql4);
$query4-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results4 as $result4)
{             
$item_id=$result4->item_id;   

$sql3 = "SELECT * from inv_issue_item WHERE item_id=:item_id";
$query3 = $dbh -> prepare($sql3);
$query3-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{             
  
$EmpId=$result3->EmpId;   
								
                                 //$rep_status=$result->rep_status;
//													
//                                  if ($rep_status==1){
                                   ?>
								   <div class="col-md-12">
									<b>Fault : </b><br>
									<input class="form-control py-4" id="fault" name="fault" type="text" placeholder="Enter Fault"/>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result3->EmpId);?>" hidden/>
									
								
								</div>
								

                                    </div>
                                                </div></div>

<!---->											
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-primary">Update</button>
											
                                                </div>
											<?php }}}}} ?>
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