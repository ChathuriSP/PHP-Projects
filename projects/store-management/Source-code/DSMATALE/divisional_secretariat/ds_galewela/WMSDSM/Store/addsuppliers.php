<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['add']))
{
$supplier_name=$_POST['supplier_name'];
$supplier_address=$_POST['supplier_address'];
$phone=$_POST['phone'];   
$mobile=$_POST['mobile'];   
$email=$_POST['email'];   
$created_date=$_POST['created_date'];   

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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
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
                        <h3 class="mt-4">Add Supplier</h3>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                                <div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="supplier_name">Supplier Name</label>
													<input class="form-control py-4" id="supplier_name" name="supplier_name" type="text" placeholder="Enter Supplier Name" required />
													</div>
                                                </div>
												

												
                                                <div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="email">Email</label>
													<input class="form-control py-4 validate" id="email" name="email" type="text" placeholder="Enter Email" required/>
													</div>
                                                </div>
												<div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="supplier_address">Supplier Address</label>
													<input class="form-control py-4 validate" id="supplier_address" name="supplier_address" type="text" placeholder="Enter Address" required/>
													</div>
                                                </div>
												
												<div class="col-md-4">
													<div class="form-group"><label class="small mb-1" for="phone">Land Phone Number</label>
													<input class="form-control py-4 validate" id="phone" name="phone" type="text" placeholder="Enter Land Phone Number" />
													</div>
												</div>
                                            	<div class="col-md-4">
													<div class="form-group"><label class="small mb-1" for="mobile">Mobile Number</label>
													<input class="form-control py-4 validate" id="mobile" name="mobile" type="text" placeholder="Enter Reorder Quantity" required />
													</div>
												</div>
                                           <div class="col-md-4">
													<div class="form-group"><label class="small mb-1" for="created_date">Date</label>
													<input class="form-control py-4" id="created_date" type="date" name="created_date" placeholder="Enter Date" required/>
													</div>
												</div>
												
                                            </div>
											
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary btn-block">ADD</button>
											
											</div>
											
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