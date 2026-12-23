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
$uom_name=$_POST['uom_name'];
$uom_id=$_POST['uom_id'];
$description=$_POST['description']; 

$sql="INSERT INTO tblstores_uom(uom_name,uom_id,description) VALUES(:uom_name,:uom_id,:description)";
$query = $dbh->prepare($sql);

$query->bindParam(':uom_name',$uom_name,PDO::PARAM_STR);
$query->bindParam(':uom_id',$uom_id,PDO::PARAM_STR);
$query->bindParam(':description',$description,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msg="Unit of messure added Successfully";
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
                        <h3 class="mt-4">Add Unit Of Messure</h3>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                               <div class="input-field col-md-6">
												   <div class="form-group"><label class="small mb-1" for="uom_id">View Unit Of Messure</label><br>
													<select  name="uom_id" autocomplete="off" class="form-control" readonly>
													<option value="">Unit Of Messure</option>
													<?php $sql = "SELECT uom_id,uom_name from tblstores_uom";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->uom_id);?>"><?php echo htmlentities($result->uom_name);?></option>
													<?php }} ?>
													</select>
												</div></div>
											   <div class="col-md-6"><br></div>
											   
											    <div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="uom_name">Add New Unit Of Messure Name</label>
													<input class="form-control py-4" id="uom_name" name="uom_name" type="text" placeholder="Enter UOM Name" required />
													</div>
                                                </div>
												
												<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="description">Description</label>
													<input class="form-control py-4 validate" id="description" name="description" type="text" placeholder="Enter Description" />
													</div>
												</div>
												
                                            </div>
											
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-primary btn-block">ADD</button>
											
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