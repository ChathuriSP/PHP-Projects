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
        <title>WMS - Inventory details</title>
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
        $("#modalb").click(function(){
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
                        <h4 class="mt-4">Inventory Details</h4>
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
							<em>Click on Item name to view stock details.</em>
							
</div>
							</div>
                            <div class="card-body" id="GFG">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="" width="100%" cellspacing="0" border="1px">
                                      <thead>
                                        <tr class="table-active">
                                            <th>අනු. අංකය</th>
                                            <th>ද්‍රව්‍ය <br> ARTICLE</th>
                                         <th>කොටස හා අංකය <BR> SECTION AND NUMBER</th>
										<th>ලැජරය අනුව ශේෂය<br>BALANCE AS SHOWN PER LEDGER</th>
										<th>සත්‍ය ශේෂය<br>ACTUAL BALANCE ON HAND</th>
										<th>අතිරික්ත<br>SURPLUS</th>
										<th>ඌනය<br>DEFICIENCY</th>
										 <th>කිවයුතු කරුණු<BR>REMARKS</th>
                                       
                                        </tr>
                                    </thead>
									
									<tbody>
<?php $sql = "SELECT * from inv_item";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{    
$item_id = $result->item_id;
 $item_name = $result->item_name;
//$serial_No = $result->serial_No;
          											
$sql4 = "SELECT * from inv_stock WHERE item_id=:item_id";
$query4 = $dbh -> prepare($sql4);
$query4->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
foreach($results4 as $result4)
{
$total_qty = $result4->total_qty;
$r_qty = $result4->r_qty;
$issue_qty = $result4->issue_qty;

}		

$sql2 = "SELECT * from inv_item WHERE item_id=:item_id";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$item_name = $result2->item_name;
$serial_No = $result2->serial_No;
}

if ($total_qty > 0 ) {									
 ?>  
<tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><a href="view_stock_item_details.php?item_id=<?php echo htmlentities($result->item_id);?>"><?php echo htmlentities($result->item_name);?></a></td>
                                           <td><?php echo htmlentities($result->item_id);?></td>
										    <td><?php echo htmlentities($result4->total_qty);?></td>
											 <td><?php echo htmlentities($result4->total_qty);?></td>
                                            <td><?php //echo htmlentities($result2->serial_No);?></td>
                                            
                                            <td><?php //echo htmlentities($result4->total_qty);?></td>
                                            <td></td>
											
                                        </tr>
                                         <?php $cnt++;} }}?>
                                    </tbody>
                                </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div><button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button></div>
                </main></div></div></div>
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
            a.document.write('<body ><center> <h3><u>ආණ්ඩුවේ ද්‍රව්‍ය පිළිබඳ වාර්ෂික දෙපාර්තුමේන්තු සමීක්ෂණය (858 වැනි මු.රෙ.)<br>Annual Departmental Servey of Government Property(F.R. 858)</u></h3></center><br> <br>'); 
			a.document.write('දෙපාර්තුමේන්තුව <br> Department  <br><br>');
			
            a.document.write(divContents)
			a.document.write('<br><br>සමීක්ෂණ මණ්ඩලයේ සාමාජිකයන්ගේ අත්සන් <br> Signature of members of the Board of Survey <br><br>');
			a.document.write('<center>........................................................................................................... අමාත්‍යංශයේ ලේකම්ගේ තීරණය ලිවීම සඳහා මේ කොටස හිස්ව තැබිය යුතුය.858 (V) වැනි මු.රෙ.<br><br></center>');
			a.document.write('<center>This space should be reserved for the decision of the secretary of the Ministry of .......................................................................................................... F.R. 858(V)</center>');
			a.document.write('');; 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
    </body>
</html>
<?php // } ?> 