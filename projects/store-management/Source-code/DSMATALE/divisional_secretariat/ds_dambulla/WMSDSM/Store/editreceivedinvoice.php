<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['update']))
{
$received_item_id=intval($_GET['received_item_id']); 
$item_id=$_POST['item_id'];
$supplier_id=$_POST['supplier_id'];
$invoice_no=$_POST['invoice_no'];   
$received_date=$_POST['received_date'];   
$quantity=$_POST['quantity'];  
$rate=$_POST['rate'];  

$sql="update tblstores_receive_items set invoice_no=:invoice_no,received_date=:received_date,quantity=:quantity,rate=:rate where received_item_id=:received_item_id";
$query = $dbh->prepare($sql);

$query->bindParam(':invoice_no',$invoice_no,PDO::PARAM_STR);
$query->bindParam(':received_date',$received_date,PDO::PARAM_STR);
$query->bindParam(':quantity',$quantity,PDO::PARAM_STR);
$query->bindParam(':rate',$rate,PDO::PARAM_STR);
$query->bindParam(':received_item_id',$received_item_id,PDO::PARAM_STR);
$query->execute();
$msg="Invoice record updated Successfully";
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
                        <h4 class="mt-4">Update Invoice<a href="managereceiveinvoice.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

<?php 
$received_item_id=intval($_GET['received_item_id']);
$sql = "SELECT * from tblstores_receive_items WHERE received_item_id=:received_item_id";
$query = $dbh -> prepare($sql);
$query-> bindParam(':received_item_id',$received_item_id, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{   

$itemID=$result->item_id ;        
$sql2 = "SELECT * from tblstores_items where item_id=:itemID";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':itemID',$itemID,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$item = $result2->item_name;
}

$supplierID=$result->supplier_id;        
$sql3 = "SELECT supplier_id,supplier_name from tblstores_suppliers where supplier_id=:supplierID";
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':supplierID',$supplierID,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{
$supplier = $result3->supplier_name;
}
            ?> 

                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                                <div class="col-md-6">
                                                    <div class="form-group">
													<label class="small mb-1" for="item_id">Item Name</label>
													<input class="form-control py-4" id="item_id" readonly name="item_id" type="text" required value="<?php echo $item;?>"/>
													</div>
                                                </div>
												 
												 <div class="col-md-6">
                                                    <div class="form-group">
													<label class="small mb-1" for="supplier_id">Supplier Name</label>
													<input class="form-control py-4" id="supplier_id" readonly name="supplier_id" type="text" required value="<?php echo $supplier;?>"/>
													</div>
                                                </div>
												
												<div class="col-md-6">
                                                    <div class="form-group">
													<label class="small mb-1" for="invoice_no">Invoice Number</label>
													<input class="form-control py-4" id="invoice_no" name="invoice_no" type="text" required value="<?php echo htmlentities($result->invoice_no);?>"/>
													</div>
                                                </div>
												
													<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="received_date">Received Date</label>
													<input class="form-control py-4" id="received_date" type="date" readonly name="received_date" value="<?php echo htmlentities($result->received_date);?>"  />
													</div>
												</div>
												
												<div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="quantity">Quantity</label>
													<input class="form-control py-4 validate" id="quantity" name="quantity" type="text" value="<?php echo htmlentities($result->quantity);?>" required/>
													</div>
                                                </div>
												
												<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="phone">Rate</label>
													<input class="form-control py-4 validate" id="rate" name="rate" type="text" value="<?php echo htmlentities($result->rate);?>" />
													</div>
												</div>
												
                                            </div>
											<?php }}?>
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-sm btn-primary ">Update</button>
											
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