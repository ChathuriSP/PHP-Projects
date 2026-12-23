<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
date_default_timezone_set("Asia/Bangkok");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
$CURDATE=date("Y");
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
        <title>WMS - Inventory Item Details</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
<!--		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
		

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
                        <h4 class="mt-4">Inventory Item Details <a href="inventory_details.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body" id="GFG">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<?php 
$total=0;
$item_id=intval($_GET['item_id']);

          ?> 
		  
		  <?php $sql = "SELECT * from inv_item WHERE item_id=:item_id";
$query = $dbh -> prepare($sql);
$query-> bindParam(':item_id',$item_id, PDO::PARAM_STR);

$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{    
$item_id = $result->item_id;
$item_name = $result->item_name;
$serial_No = $result->serial_No;
$price = $result->price;
$total_qty = $result->total_qty;
           											
//$sql4 = "SELECT * from inv_stock WHERE item_id=:item_id";
//$query4 = $dbh -> prepare($sql4);
//$query4->bindParam(':item_id',$item_id,PDO::PARAM_STR);
//$query4->execute();
//$results4=$query4->fetchAll(PDO::FETCH_OBJ);
//foreach($results4 as $result4)
//{
//$total_qty = $result4->total_qty;
//
//}		
//
//$sql2 = "SELECT * from inv_item WHERE item_id=:item_id";
//$query2 = $dbh -> prepare($sql2);
//$query2->bindParam(':item_id',$item_id,PDO::PARAM_STR);
//$query2->execute();
//$results2=$query2->fetchAll(PDO::FETCH_OBJ);
//foreach($results2 as $result2)
//{
//$item_name = $result2->item_name;
//$serial_No = $result2->serial_No;
//$price = $result2->price;
//}									
 ?> 


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                                <div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="item_name"><b>Item Name :</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->item_name);?>
													<!--<input class="form-control py-4" id="item_name" readonly name="item_name" type="text" value="<?php //echo htmlentities($result->item_name);?>" />-->
													</div>
                                                </div>
												
												<div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="description"><b>Seriol Number:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->serial_No);?>
													
													</div>
												</div>
												
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="buffer_stock"><b>Price:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->price);?>
													
													</div></div>
													<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="buffer_stock"><b>Total Quantity:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->total_qty);?>
													
													</div></div>
												
												
												
											
                                            </div>
											<?php }}?>
                                            <div class="form-group mt-4 mb-0">
											<!--<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-primary btn-block">Update</button>-->
											
											</div>
										
											
                                        </form>
										
										<div class=" card mb-4"><div class="btnpopup">
                         <div>
<!---------->


</div>
							</div>
                            <div class="card-body">
							<div class="table-res">
                                <div class="table-responsive">

								   
								   <table class="table table-bordered"  width="100%" cellspacing="0" id="printTable" border="1px">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
											<th>Received / Issued</th>
                                            <th>Date</th>
                                            <th>Received From / Issued To</th>
											<th> Invoice No.</th>
											<th>Received Qty</th>
											<th>Issued Qty</th>
											<th>Removed Qty</th>
											<th>Balance</th>
                                            
                                        </tr>
                                    </thead>
									<tbody>
										

<?php
$CURDATE=date("Y");
$CURDATE=$CURDATE-1;
$item_id=intval($_GET['item_id']);
 $sql1 = "SELECT * from inv_stock WHERE item_id=:item_id and YEAR(date)='$CURDATE' ORDER BY date ASC";
$query1 = $dbh -> prepare($sql1);
$query1-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query1->execute();
$results1=$query1->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
$total_qty1=0;

if($query1->rowCount() > 0)
{
foreach($results1 as $result1)
{   

$r_date=$result1->date;
$r_date=date("Y",strtotime($r_date));

$received_qty1 = $result1->r_qty;
$issue_qty1 = $result1->issue_qty;
$remove_qty1 = $result1->remove_qty;
$total_qty1=($total_qty1+$received_qty1)-$issue_qty1 - $remove_qty1;
?>
<tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
											<?php
											 $received_qty=$result1->received_qty;
													$issue_qty=$result1->issue_qty; 
													$remove_qty1 = $result1->remove_qty;
													
                                                if ($received_qty > 0 and $issue_qty==0 and $remove_qty==0 ){?>
                                                 
                                                   <td style="background-color: #88F0F9">
                                                
                                                 Received  </td>
											
												<?php
                                                } 
                                                if ($r_qty==0 and $issue_qty>0 and $remove_qty==0){?>
                                                 
                                                   <td style="background-color: #D9A8CF;">
                                                
                                                 Issued  </td>
											
												<?php
                                                } 
												else if ($r_qty==0 and $issue_qty==0 and $remove_qty>0){?>
												
												<td style="background-color: #FF9966;">
                                                
                                                 Removed  </td>
												
												<?php
                                                }?>
											
											
                                            <td><?php echo htmlentities($result1->date);  ?></td>
                                            <td><?php echo htmlentities($result1->received_from);  ?><?php echo htmlentities($result1->issued_to);  ?><?php echo htmlentities($result1->remark);  ?></td>
                                            <td><?php echo htmlentities($result1->received_voucher_no);?><?php echo htmlentities($result1->issued_voucher_no);?></td>
											<td><?php echo htmlentities($result1->received_qty1);?></td>
                                            <td><?php echo htmlentities($result1->issue_qty1);?></td>
											<td><?php echo htmlentities($result1->remove_qty1);?></td>
                                            <td><?php echo $total_qty1;?></td>
                                        </tr>
<?php
}}
?>
										<tr>
                                            <td colspan="8"> Balance brought forward from <?php echo($CURDATE); ?></td>
											
											<td><?php echo $total_qty1; ?></td>
											
                                        </tr>
<?php
$CURDATE2=date("Y");

/*
$CURDATE=date("Y");
$item_id=intval($_GET['item_id']);*/
 $sql = "SELECT * from inv_stock WHERE item_id=:item_id  and YEAR(date)='$CURDATE2'  ORDER BY date ASC";
$query = $dbh -> prepare($sql);
$query-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
$total_qty=$total_qty1;

if($query->rowCount() > 0)
{
foreach($results as $result)
{            

$date=$result->date;
$date=date("Y",strtotime($date));
$r_qty = $result->r_qty;
$issue_qty = $result->issue_qty;
$remove_qty = $result->remove_qty;
$total_qty=(int)$total_qty+(int)$r_qty;

    						
 	$total_qty=$total_qty-(int)$issue_qty-(int)$remove_qty;	
							
  ?>
  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
											<?php
											 $r_qty=$result->r_qty;
													$remove_qty = $result->remove_qty;
													$issue_qty=$result->issue_qty; 
													
                                                if ($r_qty > 0 and $issue_qty==0 ){?>
                                                 
                                                   <td style="background-color: #88F0F9">
                                                
                                                 Received  </td>
											
												<?php
                                                } 
                                                else if ($r_qty==0 and $issue_qty>0 ){?>
                                                 
                                                   <td style="background-color: #D9A8CF">
                                                
                                                 Issued  </td>
											
												<?php
                                                } 
												else if ($r_qty==0 and $issue_qty==0 and $remove_qty>0){?>
												
												<td style="background-color: #FF9966;">
                                                
                                                 Removed  </td>
												
												<?php
                                                }?>
											
											
                                           <td><?php echo htmlentities($result->date);  ?></td>
                                            <td><?php echo htmlentities($result->received_from);  ?><?php echo htmlentities($result->issued_to);  ?><?php echo htmlentities($result->remark);  ?></td>
                                            <td><?php echo htmlentities($result->received_voucher_no);?><?php echo htmlentities($result->issued_voucher_no);?></td>
											<td><?php echo htmlentities($result->r_qty);?></td>
                                            <td><?php echo htmlentities($result->issue_qty);?></td>
											<td><?php echo htmlentities($result->remove_qty);?></td>
                                            <td><?php echo $total_qty;?></td>
                                        </tr>
										
									
                                         <?php $cnt++;}}?>
                                    </tbody>
                                </table>

                                    </div></div>
                                </div>
                            </div>
										
										
										
										
										
                                    </div>
                                <button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print Inventory Item Details</button>
                                
                                </div>
                            </div>
                        </div>
                       
                </main>
				<div><br></div>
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
		
				<script>
		function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=3508, width=2480'); 
            a.document.write('<html>'); 
            a.document.write('<body><center> <h3><u>Inventory Item Details</u></h3></center><br> <br>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
		
		
    </body>
</html>
<?php //} ?> 