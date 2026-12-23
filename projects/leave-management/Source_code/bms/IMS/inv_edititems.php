<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
$cat_name="";

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['update']))
{
$item_id=intval($_GET['item_id']); 
$item_name=$_POST['item_name'];
$price=$_POST['price'];
  
$date=$_POST['date']; 
$serial_No=$_POST['serial_No'];


$sql="update inv_item set item_name=:item_name,price=:price,serial_No=:serial_No,date=:date where item_id=:item_id";
$query = $dbh->prepare($sql);
$query->bindParam(':item_name',$item_name,PDO::PARAM_STR);
$query->bindParam(':price',$price,PDO::PARAM_STR);
$query->bindParam(':serial_No',$serial_No,PDO::PARAM_STR);
$query->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query->bindParam(':date',$date,PDO::PARAM_STR);
$query->execute();


$msg="Record updated Successfully";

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
        <title>IMS - SSB</title>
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
                        <h4 class="mt-4">Edit Item<a href="inv_managereceiveitems.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<?php 
$item_id=intval($_GET['item_id']);
$sql = "SELECT * from inv_item WHERE item_id=:item_id";
$query = $dbh -> prepare($sql);
$query-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{  
 $cat_id = $result->cat_id;   
 
$sql2 = "SELECT * from inv_sub_item where item_id=:item_id";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$sub_item_name = $result2->sub_item_name;
$sub_serial_No = $result2->sub_serial_No;
}
	
	
	 ?> 

                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                                <div class="col-md-6">
                                                    <div class="form-group">
													<label class="small mb-1" for="item_name">Item Name</label>
													<input class="form-control py-4" id="item_name" readonly name="item_name" type="text" required value="<?php echo htmlentities($result->item_name);?>"/>
													</div>
                                                </div>
												

												
                                                <div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="serial_No">Serial Number</label>
										<input class="form-control py-4 " id="serial_No" name="serial_No"  type="text" value="<?php echo htmlentities($result->serial_No);?>" />
													</div>
                                                </div>
												
												<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="price">Price (Rs.)</label>
													<input class="form-control py-4" id="price" name="price" type="text" value="<?php echo htmlentities($result->price);?>" />
													</div>
												</div>
                                            	<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="date">Purchase Date</label>
													<input class="form-control py-4" id="date" name="date" type="date" value="<?php echo htmlentities($result->date);?>" />
													</div>
												</div>
                                        
												</div>
										    
                                         
											<?php }}?>
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-primary ">Update</button>
											
											</div>
											
                                        </form>
                            </div>
                                    </div>
                                </div>
                            </div>
                        
							
                       
                </main>
				
 <!------ Footer------->               
              <?php
    include('includes/footer.php');
    
    ?>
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
		

		
    </body>
</html>
<?php } ?> 