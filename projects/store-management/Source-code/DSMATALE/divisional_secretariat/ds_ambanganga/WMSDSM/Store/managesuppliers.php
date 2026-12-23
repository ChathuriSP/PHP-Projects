<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
    date_default_timezone_set('Asia/Colombo');
if(isset($_GET['del']))
{
$supplier_id=$_GET['del'];
$sql = "delete from  tblstores_suppliers  WHERE supplier_id=:supplier_id";
$query = $dbh->prepare($sql);
$query -> bindParam(':supplier_id',$supplier_id, PDO::PARAM_STR);
$query -> execute();
$msg="Supplier record deleted";

}

if(isset($_POST['add']))
{
$supplier_name=$_POST['supplier_name'];
$supplier_address=$_POST['supplier_address'];
$phone=$_POST['phone'];   
$mobile=$_POST['mobile'];   
$email=$_POST['email'];   
$created_date=date("Y-m-d h:i:sa");   

$sql="INSERT INTO tblstores_suppliers(supplier_name,supplier_address,phone,mobile,email,created_date) VALUES(:supplier_name,:supplier_address,:phone,:mobile,:email,:created_date)";
$query = $dbh->prepare($sql);

$query->bindParam(':supplier_name',$supplier_name,PDO::PARAM_STR);
$query->bindParam(':supplier_address',$supplier_address,PDO::PARAM_STR);
$query->bindParam(':phone',$phone,PDO::PARAM_STR);
$query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':created_date',$created_date,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msg="Supplier record added Successfully";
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
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
<!--		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<!--		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>-->
		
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
					
                        <h4 class="mt-4">Manage Suppliers</h4>
							<!---->					
		                     <div class="row">
			 <div class="card-body">
                 
				    <button type="button" class="btn btn-primary btn-sm" style="width:100px; height:30px;"><a href="managecategories.php" style=" color:#FFFFFF;">Categories </a></button>
				   <button type="button" class="btn btn-warning btn-sm" style="width:125px; height:30px;"><a href="manageuom.php" style=" color:#FFFFFF;">Unit of Measure</a></button>
				   <button type="button" class="btn btn-success btn-sm" style="width:100px; height:30px;"><a href="managesuppliers.php" style=" color:#FFFFFF;">Supplier </a></button>
				   <button type="button" class="btn btn-danger btn-sm" style="width:100px; height:30px;"><a href="managereceiveitems.php" style=" color:#FFFFFF;">Items</a></button>
				  
				   <button type="button" style=" background-color: #9999FF; border: none; width:100px; height:30px;" class="btn btn-primary btn-sm"><a href="managereceiveinvoice.php" style=" color:#FFFFFF;">Invoice </a></button>
               
				   <button type="button" style=" background-color: #FF9999; border: none; width:125px; height:30px; "  class="btn btn-primary btn-sm"><a href="order_for_purchase.php" style=" color:#FFFFFF;">Purchase Order </a></button>
				   
				    <button type="button" style=" background-color: #996600; border: none; width:125px; height:30px;" class="btn btn-primary btn-sm"><a href="index.php" style=" color:#FFFFFF;">Issue Orders </a></button>
				
				   <button type="button" style=" background-color: #4D4D4D; border: none; width:125px; height:30px;" class="btn btn-primary btn-sm"><a href="all_orders.php?order_id=0" style=" color:#FFFFFF;">All Orders </a></button>
				   <button type="button" style=" background-color: #990000; border: none; width:100px; height:30px;" class="btn btn-primary btn-sm"><a href="stock_book.php" style=" color:#FFFFFF;">Stock Book </a></button>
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
							<button type="button" id="modalbtn" class="btn-sm btn btn-success" style="float: right; " data-toggle="modal">+ Add Supplier</button>
							<!-- Modal HTML -->
   <!-- Modal HTML -->
    <div id="myModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Supplier</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
				
                <div class="modal-body">
										<div class="col">
                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row col-md-12">
                                              
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="supplier_name">Supplier Name</label>
												<input class="form-control py-4" id="supplier_name" name="supplier_name" type="text" placeholder="Enter Supplier Name" required />
													</div>
                                                </div>
												
												
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="email">Email</label>
													<input class="form-control py-4 validate" id="email" name="email" type="text" placeholder="Enter Email" required/>
													</div>
                                                </div>
												<div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="supplier_address">Supplier Address</label>
													<input class="form-control py-4" id="supplier_address" name="supplier_address" type="text" placeholder="Enter Address" required/>
													</div>
                                                </div>
												
												<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="phone">Land Phone Number</label>
													<input class="form-control py-4" id="phone" name="phone" type="text" placeholder="Enter Land Phone Number" />
													</div>
												</div>
                                            	<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="mobile">Mobile Number</label>
													<input class="form-control py-4" id="mobile" name="mobile" type="text" placeholder="Enter Reorder Quantity" required />
													</div>
												</div>
											</form>
											<div class="form-group">
											
										<button   type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary">ADD</button>
											</div></div>
											</div></div></div> </div></div>
<!----->
</div>
							</div>
                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
                                            <th>Supplier Name</th>
                                            <th>Supplier Address</th>
                                            <th>Land Phone Number</th>
                                            <th>Mobile Number</th>
                                            <th>Email</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
									<tbody>
<?php $sql = "SELECT supplier_id,supplier_name,supplier_address,phone,mobile,email,created_date from tblstores_suppliers";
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
                                            <td><?php echo htmlentities($result->supplier_name);?></td>
                                            <td><?php echo htmlentities($result->supplier_address);?></td>
                                            <td><?php echo htmlentities($result->phone);?></td>
                                            <td><?php echo htmlentities($result->mobile);?></td>
                                            <td><?php echo htmlentities($result->email);?></td>
                                            <td><?php echo htmlentities($result->created_date);?></td>
                                            <td><a href="editsuppliers.php?supplier_id=<?php echo htmlentities($result->supplier_id);?>"><i class="material-icons">mode_edit</i></a></td>
                                        </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
                                </table>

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