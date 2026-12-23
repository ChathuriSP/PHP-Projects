<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_GET['del']))
{
$item_id=$_GET['del'];
$sql = "delete from  tblstores_receive_items  WHERE item_id=:item_id";
$query = $dbh->prepare($sql);
$query -> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query -> execute();
$msg="Receive item record deleted";

}

if(isset($_POST['add']))
{
$item_id=$_POST['item_id'];
$supplier_id=$_POST['supplier_id'];
$invoice_no=$_POST['invoice_no'];   
$received_date=$_POST['received_date'];   
$quantity=$_POST['quantity'];  
$rate=$_POST['rate'];  

$sql="INSERT INTO tblstores_receive_items (item_id,supplier_id,invoice_no,received_date,quantity,rate) VALUES(:item_id,:supplier_id,:invoice_no,:received_date,:quantity,:rate)";
$query = $dbh->prepare($sql);

$query->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query->bindParam(':supplier_id',$supplier_id,PDO::PARAM_STR);
$query->bindParam(':invoice_no',$invoice_no,PDO::PARAM_STR);
$query->bindParam(':received_date',$received_date,PDO::PARAM_STR);
$query->bindParam(':quantity',$quantity,PDO::PARAM_STR);
$query->bindParam(':rate',$rate,PDO::PARAM_STR);

$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msg="Invoice record added Successfully";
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
		
<!--				<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<!--<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>-->
		
	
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
                        <h4 class="mt-4">Manage Invoice	</h4>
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
							<a href="addreceiveinvoice.php" class="btn btn-success btn-sm active" role="button" aria-pressed="true" style="float:right;" >+ Add Invoice Details</a>
<!----->

</div>
							</div>
                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>
                                        <tr class="table-active">
                                             <th>Sr no</th>
                                            <th>Item Name</th>
                                      		<th>Supplier Name</th>
                                            <th>Invoice Number</th>
                                            <th>Quantity</th>
										    <th>Rate</th>
											<th>Received Date</th>
										    <th>Action</th>
                                        </tr>
                                    </thead>
									<tbody>
<?php $sql = "SELECT received_item_id,item_id,supplier_id,invoice_no,quantity,rate,received_date from tblstores_receive_items ";
$query = $dbh -> prepare($sql);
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
  
<tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo $item;?></td>
											<td><?php echo $supplier;?></td>
                                            <td ><?php echo htmlentities($result->invoice_no);?></td>
                                            <td><?php echo htmlentities($result->quantity);?></td>
                                            <td><?php echo htmlentities($result->rate);?></td>
                                            <td><?php echo htmlentities($result->received_date);?></td>
											<td><a href="editreceivedinvoice.php?received_item_id=<?php echo htmlentities($result->received_item_id);?>"><i class="material-icons">mode_edit</i></a>
											</td>
                                        </tr>
										
                                         <?php $cnt++;} }?>
										 
                                    </tbody>
                                </table>

                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                </main></div></div>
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
 