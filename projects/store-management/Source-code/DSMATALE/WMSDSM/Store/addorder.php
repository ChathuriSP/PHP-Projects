<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
include_once('../../sms/ESMSWS.php');
include_once('../../sms/pass.php');
mysqli_set_charset($conn,"utf8");
$sql_dir=0;
$error="";
$msg="";
$res=0;
$order_id=0;
$order_qty=0;
$itemID2=0;
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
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
if(isset($_POST['add']))
{
  
$sql="SELECT Max(order_id) as mid FROM tblstores_order";
$result = mysqli_query($conn,$sql);
 $maxno = mysqli_fetch_assoc($result);
  $maxid =$maxno['mid'];

$order_quantity_array=$_POST['order_quantity'];
	$item_id_array=$_POST['item_id'];
	$comment=$_POST['comment'];
	$order_id=$maxid+1;
	$sql_or=mysqli_query($conn,"INSERT INTO tblstores_order(order_id,dept_id,status,comment) VALUES('$order_id','$EmpDep','0','$comment')");	
    
    
	 $item_length=count($item_id_array);
	for ($i=0;$i<=$item_length-1;$i++){
		$order_quantity=mysqli_real_escape_string($conn,$order_quantity_array[$i]);
		$item_id=$item_id_array[$i];
		
	$sql_dir="INSERT INTO tblstores_order_items(order_id,item_id,order_quantity) VALUES('$order_id','$item_id','$order_quantity')";
	if($order_quantity > 0){
	$res= mysqli_query($conn, $sql_dir) or die(mysqli_error());
	}
	}


if($sql_dir)
{
    $mobile=Array();
     $supEEsearchsub=mysqli_query($conn,"select * from tblemployees where roleId='$supervisor'");
        while($supEErowsssub=mysqli_fetch_array($supEEsearchsub)){
            $mobile=$supEErowsssub['Phonenumber'];
        }
       
    
 $applysms='You have a request from '.$EmpDep.' division for order appaval.'; 

$session=createSession('',$smsuser,$smspwd,'');
$applysts=sendMessages($session,'GA MATALE',$applysms,array($mobile),0); // 1 for promotional messages, 0 for normal message 
$teststs=sendMessages($session,'GA MATALE',$applysms,array('0774896810'),0); // 1 for promotional messages, 0 for normal message 

closeSession($session);

              unset($_POST);
//    header("Location: ".$_SERVER['PHP_SELF']);
    
$msg="Order Item added Successfully";
    header("Location:orders.php");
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
		
				<!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
		
		
		
        <!--<link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
				        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>-->
		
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
 <?php  include('includes/header.php');?>
 
		<!--sidebar-->
		
		<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php include('includes/sidebar.php');?>
            </div>
			
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h4 class="mt-4">Add Order	</h4>
						
						<div class="container">
						
                        <div class="row">
                            <div class="col-lg-2">
                            </div>
						 <div class="col-lg-8" style="background-color:#d88807;">
<br>
                                <div class=" card mb-4">
                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

                  <form id="example-form" method="post" name="additems" >
				  			
							    <div class="table-responsive table-bordered" >
								 <div class="card-header"><i class="fas fa-table mr-1"></i>Add Orders</div>
									 <table class="table table-bordered" id="" cellspacing="0">
                                      <thead>
                                        <tr class="table-active">
                                            <th width="3%">Sr no</th>
                                            <th>Item Name</th>
											<th width="25%">Previous Order Quantity</th>
                                            <th width="10%">Quantity</th>
                                            <th width="10%">Rate</th>
                                            <th width="10%">Amount (Rs.)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
<?php 
    
    $sql = "SELECT * from tblstores_items";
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

$sql3 = "select * from tblstores_order_items where item_id=:itemID and order_id=(SELECT Max(order_id) FROM tblstores_order where dept_id=:EmpDep) ";  
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':itemID',$itemID,PDO::PARAM_STR);
$query3->bindParam(':EmpDep',$EmpDep,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{ 
  
 $order_qty=$result3->order_quantity; 
 $itemID2=$result3->item_id ;  
  
 
 }
	
      ?>  
<div class="form-group"><tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo $item;?></td>
                                            <td><?php if ($itemID2==$itemID){echo $order_qty;}?></td>
											
                                            <td><input id="order_quantity" type="text" name="order_quantity[]" onChange="seachVDetail(<?php echo htmlentities($result->item_id);?>,this.value);">
											<input id="itemid_<?php echo htmlentities($result->item_id);?>" type="text" name="item_id[]" value="<?php echo htmlentities($result->item_id);?>" hidden/></td>
                                            <td><?php 
                                            $receID=$result->item_id;
                                            $queryvi=mysqli_query($conn,"select * from tblstores_receive_items where item_id='$receID'");
                                        $fech_rowvi=mysqli_fetch_array($queryvi); echo $fech_rowvi['rate'];?> </td>
                                            <td class="txtCal"><div id="total_<?php echo htmlentities($result->item_id);?>" class="txtCal"></div></td>
   
                                        </tr>
                                        </div>
                                         <?php $cnt++;}} //}?>
                                    </tbody>
                                </table>
<!--<div><br/><span><b>Total Amount  :</b></span><b><span id="total_sum_value"></span></b> <br/><br/>	</div>-->
										</div>	<br>	
											<div style=" font-size: 13px;"><b>Comment :</b> <input class="form-control py-4" id="comment" name="comment" type="text" placeholder="Enter comment"/></div>	
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary ">ADD</button>
											
											<a href="orders.php" class="btn btn-secondary btn-sm active" role="button" aria-disabled="true" >CANCEL</a>
											</div>
											 
                                        </form></div></div></div>
                            <div class="col-lg-2">
                            </div>
</div>
<!-----end view order--->
</div>  </div>
                </main></div> </div>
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
<!--        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>-->
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
        
       <script>
     function seachVDetail(Item,quantity) {
   
        var id=document.getElementById('itemid_'+Item).value;
//        var qty=document.getElementById('order_quantity'+quantity).value;
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("total_"+Item).innerHTML = this.responseText;
//                document.getElementById("sup_address").value()=this.responseText;
            }
        };
        xmlhttp.open("GET","searchAmount.php?Itemid="+id+"&qty="+quantity,true);
        xmlhttp.send();
    }
         

</script> 
        
    </body>
</html>
<?php } ?> 