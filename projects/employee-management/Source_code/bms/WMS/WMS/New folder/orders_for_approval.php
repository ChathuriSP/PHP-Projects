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
$approved_quantity=0;
$quantity=0;
$received_item_id=0;
$department=0;
$text1="";


if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['add']))
{

$approved_quantity_array=$_POST['app_quantity'];

	$item_id_array=$_POST['item_id'];
    $orderID=$_POST['order_id'];
    
    $today=date('Y-m-d H:s:m');
	 $item_length=count($item_id_array);
	for ($i=0;$i<=$item_length-1;$i++){
		$approved_quantity=mysqli_real_escape_string($conn,$approved_quantity_array[$i]);
		$item_id=mysqli_real_escape_string($conn,$item_id_array[$i]);

	//$sql_dir="UPDATE tblstores_order_items SET approved_quantity='$order_quantity',	order_quantity='$order_quantity' WHERE order_id='$orderID' and item_id='$item_id'";
	
	$sql_dir="UPDATE tblstores_order_items SET approved_quantity='$approved_quantity' WHERE order_id='$orderID' and item_id='$item_id'";

	if($approved_quantity >= 0){
	$res= mysqli_query($conn, $sql_dir) or die(mysqli_error());
	}
   
        
$sql3 = "SELECT * from tblstores_items where item_id=:item_id";
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{
$total1 = $result3->total_qty;
$buffer_stock=$result3->buffer_stock;
   
}
          
   $new_total1=$total1 - $approved_quantity;
        
  $sql_t=mysqli_query($conn,"UPDATE tblstores_items SET total_qty='$new_total1' where item_id='$item_id'");          
   

$sql4 = "SELECT * from tblstores_receive_items where item_id=:item_id order by received_date";
$query4 = $dbh -> prepare($sql4);
$query4->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
foreach($results4 as $result4)
{
$quantity = $result4->quantity;
$issue_qty = $result4->issue_qty;
$received_item_id= $result4->received_item_id;

 if ($quantity>=$approved_quantity){
$issue_qty=$quantity-$approved_quantity;

$sql_rq1=mysqli_query($conn,"UPDATE tblstores_receive_items SET issue_qty='$issue_qty' where received_item_id='$received_item_id'"); 	
break;
}

else if ($order_quantity>$quantity){
$issue_qty1=$quantity-$approved_quantity;
$sql_rq2=mysqli_query($conn,"UPDATE tblstores_receive_items SET issue_qty='$issue_qty1' where received_item_id='$received_item_id'"); 	
}

}
    }

if($res)
{
   
$sql_or=mysqli_query($conn,"UPDATE tblstores_order SET approved_date='$today',status='1' WHERE order_id='$orderID'");
    
$msg="Order Item Approved Successfully";
}
else 
{
$error="Something went wrong. Please try again";
}

}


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
                               
                        }} ?>
   
	
	<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>WMS - Stores</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
<!--				<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
		
		
		<script>
    $(document).ready(function(){
        $(".btn").click(function(){
            $("#myModal").modal('show');
        });
    });
</script>
<style>
/*    .btnpopup{ margin: 5px;
    }
	
	 .table td{	    padding: 0rem; padding-left:0.2rem;
		}
	
	 .table th{	    padding: 0.25rem;}
		
	
	
	.btn-group-lg>.btn, .btn-lg{
	padding: 0.25rem 0.5rem; 
	font-size: 1rem;
	}
	.table-responsive{ font-size: 13px;}
    
    
    }
*/	


</style>
<style>
    .table td{
    	padding: 0.2rem !important;
       
    }
    .table th{
    	padding: 0.25rem !important;
        
    }
    .table-responsive{
        font-size: 13px;
    }
    .bs-example{
    	margin: 20px;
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
                        <h4 class="mt-4">Orders for Approval</h4>
						 <!---->					
		                     <div class="row">
			 <div class="card-body">
                 
				
				
				   <button type="button" style=" background-color: #9999FF; border: none; width:125px; height:30px;" class="btn btn-primary btn-sm"><a href="all_order.php?order_id=0" style=" color:#FFFFFF;">All Orders </a></button>
				   <button type="button" style=" background-color: #990000; border: none; width:125px; height:30px;" class="btn btn-primary btn-sm"><a href="stock_book.php" style=" color:#FFFFFF;">Stock Book </a></button>
                        </div>           </div>
	<br>
 <!---->
						
						

                        <div class="container">
						
                        <div class="row">
						 <div class="col">

<!--                                    <div class="card-body">-->
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class="card mb-4">

                            <div class="card-body">
							  
                                <div class="table-responsive">
								<div>
							<em><b>Click on Order ID to view details.</b></em><br>
						</div>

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
     $ORDID=$result->order_id;
      ?>  
<tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td style="background-color:#f4ddf5">
                                         
											<a href="orders_for_approval.php?order_id=<?php echo $ORDID;?>"  ><?php echo htmlentities($result->dept_id)?><?php echo htmlentities($result->order_id)?> </a>
											</td>
											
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
                                         <?php $cnt++;} }?>
                                            
                                    </tbody>
                                </table>

                            </div>
                                    
                                </div>
                            </div>
                        </div>
                             
                           
                            
  <!----------->
                            <div class="col">
                                <div class="card mb-4">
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

//$DID5=$result4->dept_id ;        
//$sql5 = "SELECT * from tbldepartments where DepartmentCode=:DID5";
//$query5 = $dbh -> prepare($sql5);
//$query5->bindParam(':DID5',$DID5,PDO::PARAM_STR);
//$query5->execute();
//$results5=$query5->fetchAll(PDO::FETCH_OBJ);
//foreach($results5 as $result5)
//{	 
//$department = $result5->DepartmentName;	  
 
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
												
												 <br> Issued Date : &nbsp;<?php echo htmlentities($result4->issue_date); ?><br><br></div>
												 
												 
												 
												 
												 
												 <!--<div class="card-header" style="background-color:<?php //echo $color; ?>"><i class="fas fa-table mr-1"></i>ORDER ID : &nbsp;<?php //echo htmlentities($result4->dept_id); echo $_GET['order_id'];echo '&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp'; echo $text; ?>  </div>-->
                                                     
                                                  
                                <?php
                                                   
} }
}
//} ?> 

                                <form method="post" action="" name="">
									 <table class="table table-bordered" id="dataTable" cellspacing="0" >
                                      <thead>
                                        <tr class="table-active" >
                                            <th>Sr no</th>
                                            <th>Item Name</th>
                                            <th>Available Qty</th>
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
    $total_qty=$result2->total_qty;
	$buffer_stock=$result2->buffer_stock;
	$view_total=$total_qty ;
	
}
    
?>
<tr>
                                            <td > <?php echo htmlentities($cnt);?></td>
                                            <td ><?php echo $item;?></td>
										
											
                                            <td><?php echo $view_total;?>
											
											<div  </div>
											</td>
                                            <td ><?php echo htmlentities($resultor->order_quantity);?></td>
                                            <td>
                                                <?php
    $APQty=$resultor->approved_quantity;
    if($APQty>0){
        ?>
                                                <input id="app_quantity" type="text" name="app_quantity[]" value="<?php echo htmlentities($resultor->approved_quantity); ?>" >
          <?php
    }
    else{
         echo'<input id="app_quantity" type="text" name="app_quantity[]" value="'.$resultor->order_quantity.'" >';
    }
    ?>
                                                
                                                
                                                
								<input id="order_quantity" type="text" name="item_id[]" value="<?php echo htmlentities($resultor->item_id);?>" hidden/>
											<input  type="text" name="order_id" value="<?php  echo $oid;?>" hidden/>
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
													$issue_status=$result5->issue_status; 
                                                if ($status==0 and $issue_status==0 ){											
											
											
											
											if ($total_qty==0) { echo '<br> <p style="color:#FF0000;"> There are not enough quantity to Approve item.Please check Available Quantity.</p>' ;} 
											?>
											<?php } }}} ?> 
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
 
    
												
                                                    $status=$result5->status;
													$issue_status=$result5->issue_status; 
                                                if ($status==0 and $issue_status==0 ){
                                               
                                                    $text1='<button name="add" type="submit" class="btn btn-sm btn-primary" > Approved</button>';
                                                 }
												 ?>
												 <br><div><b>Comment :</b>&nbsp;&nbsp;<?php echo htmlentities($result5->comment);?> </div> <br>
												 <div><i class="fas fa-table mr-1"></i><?php echo $text1; ?>  </div>
                                                     
                                                  
                                <?php
                                                   
}
}
} ?> 
                                        <!--<button name="add" type="submit" class="btn btn-sm btn-primary" > Approved</button>-->
                                </form>
                                


                                         
                                    </div>
                                    
                                </div>
</div>

                            </div>
						
<!-----end view order--->
							</div>      
   <!----------->                         
                             
                        </div></div>
                        </main>
						
 <!------ Footer------->               
              <?php
    include('includes/footer.php');
    
    ?>
						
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