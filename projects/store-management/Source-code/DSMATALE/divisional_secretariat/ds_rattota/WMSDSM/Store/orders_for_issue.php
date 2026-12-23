<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$sql_dir=0;
$error="";
$msg="";
$res=0;
$order_id=0;
$item_id=0;
$total=0;
$total_rquantity=0;
$buffer_stock=0;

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
    
$issue_quantity_array=$_POST['issue_quantity'];
	$item_id_array=$_POST['item_id'];
    $orderID=$_POST['orderID'];
        $today=date('Y-m-d H:s:m');
		$dept_id_array=$_POST['dept_id'];

	 $item_length=count($item_id_array);
	for ($i=0;$i<=$item_length-1;$i++){
		$issue_quantity=mysqli_real_escape_string($conn,$issue_quantity_array[$i]);
		$item_id=mysqli_real_escape_string($conn,$item_id_array[$i]);
		$dept_id=mysqli_real_escape_string($conn,$dept_id_array[$i]);

       
	$sql_dir="UPDATE tblstores_order_items SET issue_quantity='$issue_quantity' WHERE order_id='$orderID' and item_id='$item_id'";
	if($issue_quantity >= 0){
	$res= mysqli_query($conn, $sql_dir) or die(mysqli_error());
	}
	
	$sql_o="select * from tblstores_order where order_id='$orderID'";
	$res_o= mysqli_query($conn, $sql_o) or die(mysqli_error());
	$row_o=mysqli_fetch_array($res_o);
	$o_dep=$row_o['dept_id'];
	
	$sql_d="select * from tbldepartments where DepartmentCode='$o_dep'";
	$res_d= mysqli_query($conn, $sql_d) or die(mysqli_error());
	$row_d=mysqli_fetch_array($res_d);
	$d_name=$row_d['DepartmentName'];
	
        $StockOID=$o_dep.$orderID;
	
	$sql_sb="INSERT INTO tblstores_stock_book(item_id,received_issued_date,issue_qty,received_issued_name,order_invoice_no) VALUES ('$item_id','$today','$issue_quantity','$d_name','$StockOID')";

	if($issue_quantity >= 0){
	$res= mysqli_query($conn, $sql_sb) or die(mysqli_error());
	}
	}

if($res)
{
    $sql_or=mysqli_query($conn,"UPDATE tblstores_order SET issue_date='$today',status='1',issue_status='1' WHERE order_id='$orderID'");
	
  
$msg="Order Item Issued Successfully";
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
		
		<script>
    $(document).ready(function(){
        $(".btn").click(function(){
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
	.card-body{
            
            padding : 0.5rem;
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
                        <h4 class="mt-4">Orders</h4>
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
				   <button type="button" style=" background-color: #990000; border: none; width:125px; height:30px;" class="btn btn-primary btn-sm"><a href="stock_book.php" style=" color:#FFFFFF;">Stock Book </a></button>
                        </div>           </div>
                        <br>
 <!---->                       
                        <div class="container">
						
                        <div class="row">
						 <div class="col">

										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4">
    <div class="btnpopup">
                         <div>

</div>
							</div>
                            <div class="card-body">
                                <div class="table-responsive">
  
								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>
                                        <tr class="table-active">
                                            <th  >Sr no</th>
                                            <th >Order ID</th>
                                            <th  >Ordered Date</th>
                                            <th  >Status</th>
                                        </tr>
                                    </thead>
									<tbody>
                                       
<?php $sql = "SELECT * from tblstores_order ORDER BY order_id DESC";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{    

$status=$result->status; 
$issue_status=$result->issue_status;
if ($status==1 and $issue_status==0 ){

     $ORDID=$result->order_id;
      ?>  
<tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td style="background-color:#f4ddf5">
                                         
											<a href="orders_for_issue.php?order_id=<?php echo $ORDID;?>" ><?php echo htmlentities($result->dept_id)?><?php echo htmlentities($result->order_id)?> </a>
											</td>
											
                                            <td><?php echo htmlentities($result->ordered_date);?></td>
                                            <?php 
                                                    $status=$result->status; 
                                                if ($status==1){
                                                     ?>
                                                <td style="background-color:#bef5d7">
                                                
                                                 Approved
                                                </td>
                                                <?php
                                                } 
                                                ?>
                                        </tr>
                                         <?php $cnt++;}} }?>
                                            
                                    </tbody>
                                </table>

                            </div>
                                    
                                </div>
                            </div>
                        </div>
                            
  <!----------->
                            <div class="col">
                                <div class=" card mb-4">
                                    <div class="card-body">
							<div class="table-responsive table-bordered" style="width:100%;">
							
							
 <?php if(isset($_GET['order_id']))
{ 
$oid=$_GET['order_id'];
 $sql4 = "SELECT * from tblstores_order where order_id=:oid";
$query4 = $dbh -> prepare($sql4);
$query4->bindParam(':oid',$oid,PDO::PARAM_STR);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query4->rowCount() > 0)
{
foreach($results4 as $result4)
{   
$DID5=$result4->dept_id ;        
$sql5 = "SELECT * from tbldepartments where DepartmentCode=:DID5";
$query5 = $dbh -> prepare($sql5);
$query5->bindParam(':DID5',$DID5,PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
foreach($results5 as $result5)
{	 
$department = $result5->DepartmentName;	  
 






                                                    $status=$result4->status;
													$issue_status=$result4->issue_status; 
													
                                                if ($status==1 and $issue_status==0 ){
                                                 $color='#bef5d7';
                                                    $text='Approved Item List';
                                                
                                                } 
    							
												?>
												
												<div class="card-header" style="background-color:<?php echo $color;?>">
												 <!--<i class="fas fa-table mr-1"></i>-->
												 <center><b><u><?php  echo $text;?></u></b></center>
												 <br>Order ID : &nbsp;<?php echo htmlentities($result4->dept_id); echo $_GET['order_id'];?>
												 <br>Department Name : &nbsp;<?php echo htmlentities($result5->DepartmentName);?>
												 <br> Issued Date : &nbsp;<?php echo htmlentities($result4->issue_date); ?><br><br></div>
							
							 <!--<div class="card-header" style="background-color:<?php //echo $color; ?>"><i class="fas fa-table mr-1"></i>ORDER ID : &nbsp;<?php //echo htmlentities($result4->dept_id); echo $_GET['order_id'];echo '&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp'; echo $text; ?>  </div>-->
                                                     
                                <?php
                                                   
}
}}
} ?> 

							
								 
                                <form method="post" action="" name="">
									 <table class="table table-bordered" id="dataTable" cellspacing="0" >
                                      <thead>
                                        <tr class="table-active" >
                                            <th>Sr no</th>
                                            <th>Item Name</th>
                                            <th>Order Qty</th>
                                            <th>Approve Qty</th>
											
                                        </tr>
                                    </thead>
									
									<tbody>
<?php 
if(isset($_GET['order_id']))
{
    $cnt=1;

$oid=$_GET['order_id'];
   $sqlor = "select * from tblstores_order_items where order_id=:oid";  
 
$queryor = $dbh -> prepare($sqlor);
$queryor->bindParam(':oid',$oid,PDO::PARAM_STR);
$queryor->execute();
$resultsor=$queryor->fetchAll(PDO::FETCH_OBJ);

if($queryor->rowCount() > 0)
{
foreach($resultsor as $resultor)
{ 
$itemID=$resultor->item_id ;        
$sql2 = "SELECT * from tblstores_items where item_id=:itemID";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':itemID',$itemID,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$item = $result2->item_name;
}
?>
<tr>
                                            <td > <?php echo htmlentities($cnt);?></td>
                                            <td ><?php echo $item;?></td>
                                            <td ><?php echo htmlentities($resultor->order_quantity);?></td>
											<td ><?php echo htmlentities($resultor->approved_quantity);?><!--</td>-->
                                            <!--<td>-->
                                                <input  type="text" name="issue_quantity[]" value="<?php echo htmlentities($resultor->approved_quantity);?>" hidden/>
											<input  type="text" name="item_id[]" value="<?php echo htmlentities($resultor->item_id);?>" hidden/>
											<input  type="text" name="orderID" value="<?php echo $oid;?>" hidden/>
    </td>
                                        </tr>

<?php
$cnt++;
}
 } }
                                        
?>
                                    </tbody>
                                </table>
	 <?php if(isset($_GET['order_id']))
{ 
$oid=$_GET['order_id'];
 $sql5 = "SELECT * from tblstores_order where order_id=:oid";
$query5 = $dbh -> prepare($sql5);
$query5->bindParam(':oid',$oid,PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query5->rowCount() > 0)
{
foreach($results5 as $result5)
{   
			?>									 <div><b>Comment :</b>&nbsp;&nbsp;<?php echo htmlentities($result5->comment);?> </div> <br>
                                <?php
                                                   
}
}
} ?>	
                                        <button name="add" type="submit" class="btn btn-sm btn-primary" > Issue</button>
                                </form>
                                
                                    </div>
                                </div>
</div>
                            </div>
<!-----end view order--->
							</div>      
   <!----------->                         
                             
                        </div></div>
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
    </body>
</html>
<?php } ?> 