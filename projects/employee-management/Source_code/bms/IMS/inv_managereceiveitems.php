<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_GET['del']))
{
$item_id=$_GET['del'];
$sql = "delete from  inv_item  WHERE item_id=:item_id";
$query = $dbh->prepare($sql);
$query -> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query -> execute();
$msg="Item record deleted";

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
        <title>IMS - SSB</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
<!--		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<!--<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>-->
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
		
		<script>
    $(document).ready(function(){
        $("#modalbtn").click(function(){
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
                        <h4 class="mt-4">Manage Items</h4>
						
	<!---->					
		                     <div class="row">
			 <div class="card-body">
                 
				  
				 
				    <button type="button" class="btn btn-primary btn-sm" style="width:100px; height:30px;"><a href="inv_managecategories.php" style=" color:#FFFFFF;">Categories </a></button>
				   <button type="button" class="btn btn-success btn-sm" style="width:100px; height:30px;"><a href="inv_managesuppliers.php" style=" color:#FFFFFF;">Supplier </a></button>
				   <button type="button" class="btn btn-danger btn-sm" style="width:100px; height:30px;"><a href="inv_managereceiveitems.php" style=" color:#FFFFFF;">Items</a></button>
				   <button type="button" style=" background-color: #FF33FF; border: none; width:100px; height:30px;" class="btn btn-primary btn-sm"><a href="inv_receiveditems.php" style=" color:#FFFFFF;">Received Items </a></button>
				   <button type="button" style=" background-color: #9999FF; border: none; width:100px; height:30px;" class="btn btn-primary btn-sm"><a href="inv_issueitems.php" style=" color:#FFFFFF;">Issue Items </a></button>
				   <button type="button" style=" background-color: #AC5959; border: none; height:30px;" class="btn btn-primary btn-sm"><a href="inv_instock_items.php" style=" color:#FFFFFF;">In Stock Items </a></button>
				   
				    <button type="button" style=" background-color: #CC33CC; border: none;  height:30px;" class="btn btn-primary btn-sm"><a href="issued_details.php" style=" color:#FFFFFF;">Inventory Details </a></button>
					<button type="button" style=" background-color: #E67815; border: none;  height:30px;" class="btn btn-primary btn-sm"><a href="inv_removed_item_list.php" style=" color:#FFFFFF;">Removed Inventory Items </a></button>
				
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
<a href="inv_additems.php" class="btn btn-success btn-sm active" role="button" aria-pressed="true" style="float:right;" >+ Add Items</a>



</div>
							</div>
                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
                                            <th>Item Name</th>
											<th>Serial No</th>
											<th>Price(Rs.)</th>
											<th>Received Date</th>

                                            <th>Action</th>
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

//$remark_status=$result->remark_status;
//if ( $remark_status==0 ){

$sql2 = "SELECT * from inv_stock where item_id=:item_id";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$remark_status = $result2->remark_status;
}



             ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo htmlentities($result->item_name);?></td>
                                           
											
                                            <td><?php echo htmlentities($result->serial_No);?></td>
                                         
                                            <td><?php echo htmlentities($result->price);?></td>
                                           <!-- <td><?php //echo htmlentities($result->warranty);?></td>-->
                                            <td><?php echo htmlentities($result->date);?></td>
											
											<!--<?php 
                                                   
													//$remark_status=$result2->remark_status;
                                                //if ($remark_status==0 ){
                                                     ?>
                                                <td style="background-color:#bef5d7">
                                                
                                                 In Stock   </td>
                                                <?php
                                               // } ?>
    
												<?php 
                                                 //   $remark_status=$result2->remark_status;
													
                                               // if ($remark_status==1){
                                                     ?>
                                                <td style="background-color:#9cc3f8">
                                                
                                                 Issued  </td>
												
												<?php
                                             //   } ?>
    
												<?php 
                                                    
											//		$remark_status=$result2->remark_status;
                                             //   if ($remark_status==2){
                                                     ?>
                                                <td style="background-color:#f8e9a6;">
                                                 Removed   </td>
                                                <?php //}
                                                ?>-->
											
											
											
											

                                            <td><a href="inv_edititems.php?item_id=<?php echo htmlentities($result->item_id);?>"><img src="assets/img/edit.png"/></a>
											<a  href="inv_managereceiveitems.php?del=<?php echo htmlentities($result->item_id);?>" onClick="return confirm('Do you want to delete?');"> <img src="assets/img/delete.png"/></a>
											
											</td>
                                        </tr>
                                         <?php $cnt++;}} //}?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
                            </div>
                        </div>
							
                      </div></div></div>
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
    </body>
</html>
