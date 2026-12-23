<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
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
        <title>WMS - Inventory Book</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
		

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
    <style id = "table_style" type="text/css">
        body
        {
            font-family: Arial;
            font-size: 10pt;
        }
        table
        {
            border: 1px solid #ccc;
            border-collapse: collapse;
        }
        table th
        {
            background-color: #F7F7F7;
            color: #333;
            font-weight: bold;
        }
        table th, table td
        {
            padding: 5px;
            border: 1px solid #ccc;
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
                        <h4 class="mt-4">Inventory Book</h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">


<div class=" card mb-4"><div class="btnpopup">
                         <div>

<!---------->
							<em>Click on Item name to view stock details.<br>
							Enter the item name on the search bar to view item details separately.</em>
							
</div>
							</div>
                            <div class="card-body" >
							
                                <div class="table-responsive table-bordered" style="width:100%;">
 <div id="GFG" >
								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" border="1px" >
								  
                                      <thead>
                                        <tr class="table-active">
											 <th>Sr no</th>
                                            <th>Date</th>
											<th>Item Name</th>
											<th>Received / Issued</th>
                                         <th>Received Voucher No</th>
										 <th>From whom received</th>
										 
										 <th>Issued Voucher No</th>
                                       <th>How disposed of</th>
									   <th>Reason to Remove</th>
									   <th>Received Quantity</th>
									   <th>Issued Quantity</th>
									   <th>Removed Quantity</th>
									   <th>Total Quantity</th>
                                            

										   
                                        </tr>
                                    </thead>
									
									<tbody>
<?php $sql2 = "SELECT * from inv_stock";
$query2 = $dbh -> prepare($sql2);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query2->rowCount() > 0)
{
foreach($results2 as $result2)
{          
$item_id = $result2->item_id;
     ?>  
<tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
											<td><?php echo htmlentities($result2->date);?></td>
											<?php											
$sql4 = "SELECT * from inv_item WHERE item_id=:item_id";
$query4 = $dbh -> prepare($sql4);
$query4->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
foreach($results4 as $result4)
{
$item_name = $result4->item_name;
$serial_No = $result4->serial_No;
}											
 ?>  											
											
                                            <td><a href="view_stock_item_details.php?item_id=<?php echo htmlentities($result4->item_id);?>"><?php echo htmlentities($result4->item_name);?> &nbsp;(<?php echo htmlentities($result4->serial_No);?>)</a></td>
											<?php
											 $r_qty=$result2->r_qty;
													$issue_qty=$result2->issue_qty; 
													$remove_qty=$result2->remove_qty; 
													
                                                if ($r_qty > 0 and $issue_qty==0 and $remove_qty==0 ){?>
                                                 
                                                   <td style="background-color: #88F0F9;">
                                                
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
												
											
											
											<td> <?php echo htmlentities($result2->received_voucher_no);?></td>
												 <td > <?php echo htmlentities($result2->received_from);?></td>
												 <td> <?php echo htmlentities($result2->issued_voucher_no);?></td>
												 <td> <?php echo htmlentities($result2->issued_to);?></td>
												 <td> <?php echo htmlentities($result2->remark);?></td>
												 <td><?php echo htmlentities($result2->r_qty);?></td>
												 <td><?php echo htmlentities($result2->issue_qty);?></td>
												 <td><?php echo htmlentities($result2->remove_qty);?></td>
												 <td><?php echo htmlentities($result2->total_qty);?></td>
                                        </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
									
                                </table></div>
                                    </div>
                                   <!-- <button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button>-->
                                </div></div>
								<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button>
								<!--<input type="button" onclick="PrintTable();" value="Print" />-->
                                        </div></div></div>
                        </div>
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
        
        
       
      		<script>
		function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=3508, width=2480'); 
            a.document.write('<html>'); 
            a.document.write('<body ><center> <h3><u>බඩු වට්ටෝරු පොත<br>INVENTORY BOOK</u></h3></center><br> <br>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
    <script type="text/javascript">
//        function PrintTable() {
//            var printWindow = window.open('', '', 'height=200,width=400');
//            printWindow.document.write('<html><head><title>Table Contents</title>');
//
//            //Print the Table CSS.
//            var table_style = document.getElementById("table_style").innerHTML;
//            printWindow.document.write('<style type = "text/css">');
//            printWindow.document.write(table_style);
//            printWindow.document.write('</style>');
//            printWindow.document.write('</head>');
//
//            //Print the DIV contents ie. the HTML Table.
//            printWindow.document.write('<body>');
//            var divContents = document.getElementById("dvContents").innerHTML;
//            printWindow.document.write(divContents);
//            printWindow.document.write('</body><center> <h3><u>බඩු වට්ටෝරු පොත<br>INVENTORY BOOK</u></h3></center><br> <br>');
//
//            printWindow.document.write('</html>');
//            printWindow.document.close();
//            printWindow.print();
//        }
    </script>
        
    </body>
</html>
<?php // } ?> 