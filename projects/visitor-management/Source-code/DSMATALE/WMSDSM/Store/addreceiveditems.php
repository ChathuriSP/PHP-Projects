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
$item_name=$_POST['item_name'];
$description=$_POST['description'];   
$uom_id=$_POST['uom_id'];   
$category_id=$_POST['category_id'];  
$buffer_stock=$_POST['buffer_stock'];  
$reorder_quantity=$_POST['reorder_quantity']; 
$reorder_level=$_POST['reorder_level']; 
$date=$_POST['date']; 

$sql="INSERT INTO tblstores_items(item_name,description,uom_id,category_id,buffer_stock,reorder_quantity,reorder_level,date) VALUES(:item_name,:description,:uom_id,:category_id,:buffer_stock,:reorder_quantity,:reorder_level,:date)";
$query = $dbh->prepare($sql);

$query->bindParam(':item_name',$item_name,PDO::PARAM_STR);
$query->bindParam(':description',$description,PDO::PARAM_STR);
$query->bindParam(':category_id',$category_id,PDO::PARAM_STR);
$query->bindParam(':uom_id',$uom_id,PDO::PARAM_STR);
$query->bindParam(':buffer_stock',$buffer_stock,PDO::PARAM_STR);
$query->bindParam(':reorder_quantity',$reorder_quantity,PDO::PARAM_STR);
$query->bindParam(':reorder_level',$reorder_level,PDO::PARAM_STR);
$query->bindParam(':date',$date,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msg="Item added Successfully";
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
                        <h3 class="mt-4">Add Items</h3>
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
                                                    <div class="form-group"><label class="small mb-1" for="item_name">Item Name</label>
													<input class="form-control py-4" id="item_name" name="item_name" type="text" placeholder="Enter Item Name" required />
													</div>
                                                </div>
												
												<div class="input-field col-md-3">
												   <div class="form-group"><label class="small mb-1" for="uom_id">Unit Of Messure</label><br>
													<select  name="uom_id" autocomplete="off" class="form-control " required >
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

												<div class="input-field col-md-3">
												   <div class="form-group"><label class="small mb-1" for="category_id">Category</label><br>
												<select  name="category_id" autocomplete="off"  class="form-control" required>
													<option value="">Category</option>
													<?php $sql = "SELECT category_id, category_name from tblstores_categories";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->category_id);?>"><?php echo htmlentities($result->category_name);?></option>
													<?php }} ?>
													</select>
												</div></div>	
												
												<div class="col-md-12">
													<div class="form-group"><label class="small mb-1" for="description">Description</label>
													<input class="form-control py-4 validate" id="description" name="description" type="text" placeholder="Enter description" />
													</div>
												</div>
												
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="buffer_stock">Buffer Stock</label>
													<input class="form-control py-4 validate" id="buffer_stock" name="buffer_stock" type="text" placeholder="Enter Buffer Stock" required/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="reorder_level">Reorder Level</label>
													<input class="form-control py-4 validate" id="reorder_level" name="reorder_level" type="text" placeholder="Enter Reorder Level" required/>
													</div>
                                                </div>
                                            	<div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="reorder_quantity">Reorder Quantity</label>
													<input class="form-control py-4 validate" id="reorder_quantity" name="reorder_quantity" type="text" placeholder="Enter Reorder Quantity" required />
													</div>
												</div>
                                           <div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="date">Date</label>
													<input class="form-control py-4" id="date" type="date" name="date" placeholder="Enter date" required/>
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