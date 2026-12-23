<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
$supplier_id=0;
$item_id=0;
$total_qty=0;
$reorder_level=0;
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['add']))
{
$supplier_id=$_POST['supplier_id'];
$item_id=$_POST['item_id'];   
$total_qty=$_POST['total_qty'];   
$reorder_level=$_POST['reorder_level'];   
$reorder_quantity=$_POST['reorder_quantity'];   

$sql = "SELECT * from tblstores_items ";
$query = $dbh->prepare($sql);

$query->bindParam(':supplier_id',$supplier_id,PDO::PARAM_STR);
$query->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query->bindParam(':total_qty',$total_qty,PDO::PARAM_STR);
$query->bindParam(':reorder_level',$reorder_level,PDO::PARAM_STR);
$query->bindParam(':reorder_quantity',$reorder_quantity,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msg="Purchase Orders record added Successfully";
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
	.table-res{ font-size: 13px;}
.pb-4, .py-4{
padding-bottom: 0.75rem!important;
    font-size: small;
    padding-top: 0.75rem!important;
}
	
	 .card{
            border: #ffffff;
                        }
        
            .form-row {
                    padding-bottom:10px;}
			 .form-control {font-size: 0.8rem;}		
	
</style>

    </head>
    <body class="sb-nav-fixed">
 <?php  include('includes/header.php');?>
 
		<!--sidebar-->
		
		<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php include('includes/sidebar.php');?>
            </div>
		
			
			
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h4 class="mt-4">Purchase Orders</h4>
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

                                    <div class="card-body" >

										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4">
    
                            <div class="card-body">
                                <div class="table-res">
 <form method="post" action="order_for_purchase-print.php" name="additems" id="example-form" > 
 
 <div class="form-row">
											
												<div class="input-field col-md-4">
												   <div class="form-group"><label class=" mb-1" for="supplier_id">Supplier Name</label><br>
													<select  name="supplier_id" autocomplete="off" class="form-control " required >
													<option value="">Supplier Name</option>
													<?php $sql = "SELECT supplier_id,supplier_name from tblstores_suppliers";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->supplier_id);?>"><?php echo htmlentities($result->supplier_name);?></option>
													<?php }} ?>
													</select>
												</div></div></div>
								   <table class="table table-bordered"  width="100%" cellspacing="0" id="printTable" border="1px">
								   
                                      <thead>
                                        <tr class="table-active">
                                            <th width="5%">Sr no</th>
                                            <th>Item Name</th>
											<th>Available Qty</th>
											<th>Reorder Level</th>
                                            <th>Reorder Qty</th>
                                           <th>Select</th>
                                        </tr>
                                    </thead>
									
									<tbody>
                                       
<?php $sql = "SELECT * from tblstores_items ";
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
$reorder_quantity=$result2->reorder_quantity;

$total_qty=$result2->total_qty;
$reorder_level=$result2->reorder_level;
	$buffer_stock=$result2->buffer_stock;
	$view_total=$total_qty - $buffer_stock;
	
}

 if ( $view_total<=$reorder_level){

         ?> 
<tr>
											<td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo $item;?>
											<input id="item_name" type="text" name="item_id[]" value="<?php echo htmlentities($result2->item_id);?>" hidden/>
											</td>
											<td ><?php echo $view_total;?>
											<input id="view_total" type="text" name="view_total[]" value="<?php echo htmlentities($result2->view_total);?>" hidden/>

											</td>
											<td ><?php echo $reorder_level;?>
											<input id="reorder_level" type="text" name="reorder_level[]" value="<?php echo htmlentities($result2->reorder_level);?>" hidden/>

											</td>
											<td >
											 
											 <?php
    $reorder_qty=$result->reorder_quantity;
    if($reorder_qty>0){
        ?>
                                           <input id="reorder_quantity" type="text" name="reorder_quantity[]" value="<?php echo htmlentities($result->reorder_quantity); ?>" >
          <?php
    }
    else{
         echo'<input id="reorder_quantity" type="reorder_quantity" name="reorder_quantity[]" value="'.$result->reorder_quantity.'" >';
    }
    ?>
											
											</td>
                                            
								
								<!---->
								
	<!--checkbox-->
	
	<td align="center">
<input type="checkbox" name="select[]" value="<?php echo htmlentities($result->item_id); ?>" />	

	</td>
	
	<!--end-->							
								
								
												
                                        </tr>
                                         <?php $cnt++;} }}?>
                                    </tbody>
									
                                </table>
								<div class="form-group mt-4 mb-0">
											<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">ADD</button>
											
											</div>
								
								
								
</form>
			  </div>
                                </div>
								
                            </div>
						<!--<button class="btn btn-sm" onClick="javascript:window.print();" style="float:right; background-color:#71A0F9; color:#ffffff;">Print Purchas Orders</button> -->
						<!--<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print Purchas Orders</button>-->
						
						

						
						
                        </div>
  <!----------->
                            </div>
							</div>      
                         
                            </div>
                        </main></div>
                        </div>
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
            
        
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
		
<!--		<script>
		function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=3508, width=2480'); 
            a.document.write('<html>'); 
            a.document.write('<body ><center> <h3><u>Purchase Orders</u></h3></center><br> <br>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
-->		
		
    </body>
</html>
<?php  } ?> 