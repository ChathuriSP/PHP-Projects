<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$text1="";
$order_id=0;
if(isset($_POST['signin']))
{
$uname=$_POST['username'];
$password=md5($_POST['password']);
$sql ="SELECT UserName,Password FROM admin WHERE UserName=:uname and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':uname', $uname, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0)
{
$_SESSION['alogin']=$_POST['username'];
echo "<script type='text/javascript'> document.location = 'changepassword.php'; </script>";
} else{
  
  echo "<script>alert('Invalid Details');</script>";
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

<!--		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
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

	.table-res{ font-size: 13px;}
.pb-4, .py-4{
padding-bottom: 0.75rem!important;
    font-size: small;
    padding-top: 0.75rem!important;
}
	

        
            .form-row {
                    padding-bottom:10px;}
			 .form-control {font-size: 0.8rem;}		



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
                      <h4 class="mt-4">Store Management</h4>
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
				   <button type="button" style=" background-color: #990000; border: none; width:125px; height:30px;" class="btn btn-primary btn-sm"><a href="stock_book.php" style=" color:#FFFFFF;">Stock Book </a></button>
                        </div>           </div>
	<br>
 <!----> <div class="container"> <div class="card-body">
                            <div class="row"><div class="card mb-4">
							<div class="col">
                             
    
                            <div class="card-body">
                                <div class="table-responsive">
								   <table class="table table-bordered table-responsive" id="dataTable" width="100%" cellspacing="0">
                                       
                                      <thead>
                                        <tr class="table-active">
                                            <th>Department Name</th>
                                            <th>Order ID</th>
                                            <th>Ordered Date</th>
                                            <th>Status</th>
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
     $ORDID=$result->order_id;
	 $issue_date=$result->issue_date;
	 
$DID=$result->dept_id ;        
$sql2 = "SELECT * from tbldepartments where DepartmentCode=:DID";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':DID',$DID,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{	 
$department = $result2->DepartmentName;	 
	 

      ?>  
<tr>
                                            
											<td><?php echo $department;?></td>
                                            <td style="background-color:#f4ddf5">
                                         
											<a href="all_orders.php?order_id=<?php echo $ORDID;?>"  ><?php echo htmlentities($result->dept_id)?><?php echo htmlentities($result->order_id)?> </a>											</td>
											
                                            <td><?php echo htmlentities($result->ordered_date);?></td>
                                            <?php 
                                                    $status=$result->status;
													$issue_status=$result->issue_status; 
                                                if ($status==1 and $issue_status==0 ){
                                                     ?>
                                                <td style="background-color:#bef5d7">
                                                
                                                 Approved   </td>
                                                <?php
                                                } ?>
    
												<?php 
                                                    $status=$result->status;
													$issue_status=$result->issue_status; 
                                                if ($status==1 and $issue_status==1 ){
                                                     ?>
                                                <td style="background-color:#9cc3f8">
                                                
                                                 Issued  </td>
												
												<?php
                                                } ?>
    
												<?php 
                                                    $status=$result->status;
													$issue_status=$result->issue_status; 
                                                if ($status==0 and $issue_status==0 ){
                                                     ?>
                                                <td style="background-color:#f8e9a6;">
                                                 Waiting for Approval   </td>
                                                <?php }
                                                ?>
                                        </tr>
                                         <?php $cnt++;} } }?>
                                    </tbody>
                                </table>
 </div>
                                </div>
                            </div>
                        </div>
<!---->

 <!----------->
                            <div class="col">
                                <div class="card mb-4">
                                    <div class="card-body">
							<div class="table-responsive" style="width:100%;">
							<div class="card-body" id="GFG">
<!---->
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
    
                                                    $status=$result4->status;
													$issue_status=$result4->issue_status; 
                                                if ($status==1 and $issue_status==1 ){
                                                 $color='#9cc3f8';
                                                    $text='Issued Item List';
												
                                                } 
    
												
                                                    $status=$result4->status;
													$issue_status=$result4->issue_status; 
                                                if ($status==0 and $issue_status==0 ){
                                               $color='#f8e9a6';
                                                    $text='Waiting for Approval Item List';
                                                 }
												 ?>
												 <div class="card-header" style="background-color:<?php echo $color;?>">
												 <i class="fas fa-table mr-1"></i>
												 <center><b><u><?php  echo $text;?></u></b></center>
												 <br>Order ID : &nbsp;<?php echo htmlentities($result4->dept_id); echo $_GET['order_id'];?>
												 <br>Department Name : &nbsp;<?php echo htmlentities($result5->DepartmentName);?>
												 <br> Issued Date : &nbsp;<?php echo htmlentities($result4->issue_date); ?><br><br></div>
                                                     
                                                  
                                <?php
                                                   
}
}
} ?> 


<!---->							
								<div class="table-res">
                              <form method="post" action="" name="">
									 <table class="table table-bordered" width="100%" cellspacing="0" id="dataTable" border="1px" >
                                      <thead>
                                        <tr class="table-active" >
                                            <th>Sr no</th>
                                            <th>Item Name</th>
                                            <th>Order Qty</th>
                                            <th>Approved Qty</th>
											<th>Issued Qty</th>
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
    $total_qty=$result2->total_qty;
	$buffer_stock=$result2->buffer_stock;
	$view_total=$total_qty - $buffer_stock;
}
 
 
    
?>
<tr>
                                            <td > <?php echo  htmlentities($cnt);?></td>
                                            <td ><?php echo $item;?></td>
                                            
                                            <td ><?php echo htmlentities($resultor->order_quantity);?></td>
                                            <td ><?php echo htmlentities($resultor->approved_quantity);?></td>
											<td ><?php echo htmlentities($resultor->issue_quantity);?></td>
                                            
                                        </tr>

<?php
$cnt++;
}
 } }
                                        
?>
                                    </tbody>
                                </table></form>
                                </div></div>
								<!--button-->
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
 
    
												
                                                    $status=$result5->status;
													 
                                                if ($status==1 and $issue_status==1 ){
                                               
                                                 $text1='<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print  Issued Item List</button>';
                                                 }
												 ?>
												 <div><b>Comment :</b>&nbsp;&nbsp;<?php echo htmlentities($result5->comment);?> </div> <br>
												 <div><?php echo $text1; ?>  </div>
                                                     
                                                  
                                <?php
                                                   
}
}
} ?>							

                                       <!-- <button name="add" type="submit" class="btn btn-sm btn-primary" > Approved</button>-->
                                
                                    
                                    
                                </div>
</div>

                            </div>
                        
						
						
					

                                </div></div>

                        </div></div>
                        </div>
                </main>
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
                    </div></div>
        
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
		
		<script>
		function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=3508, width=2480'); 
            a.document.write('<html>'); 
            a.document.write('<body>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
		
		
		
		
    </body>
</html>
<?php } ?> 