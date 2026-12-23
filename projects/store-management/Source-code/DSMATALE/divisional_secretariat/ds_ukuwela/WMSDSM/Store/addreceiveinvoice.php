<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
$sql_dir=0;
$error="";
$msg="";
$res=0;
$total=0;
$item_id=0;
$sql_t=0;

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['add']))
{
$supplier_id=$_POST['supplier_id'];
$invoice_no=$_POST['invoice_no'];   
$received_date=$_POST['received_date']; 

$item_id_arr=($_POST['item_id']);
$quantity_arr=($_POST['quantity']);  
$rate_arr=($_POST['rate']);  

 $item_length=count($item_id_arr);
	for ($i=0;$i<=$item_length-1;$i++){
		$quantity=mysqli_real_escape_string($conn,$quantity_arr[$i]);
		$item_id=$item_id_arr[$i];
		$rate=$rate_arr[$i];

$sql_dir="INSERT INTO tblstores_receive_items(item_id,supplier_id,invoice_no,received_date,quantity,rate) VALUES('$item_id','$supplier_id','$invoice_no','$received_date','$quantity','$rate')";
if($quantity > 0){
	$res= mysqli_query($conn, $sql_dir) or die(mysqli_error());
	}
	$sql_s="select * from tblstores_suppliers where supplier_id='$supplier_id'";
	$res_s= mysqli_query($conn, $sql_s) or die(mysqli_error());
	$row_s=mysqli_fetch_array($res_s);
	$s_name=$row_s['supplier_name'];
	

$sql_sb="INSERT INTO tblstores_stock_book(item_id,received_issued_date,received_qty,received_issued_name,order_invoice_no) VALUES ('$item_id','$received_date','$quantity','$s_name','$invoice_no')";
	if($quantity > 0){
	$res= mysqli_query($conn, $sql_sb) or die(mysqli_error());
	}
        
$sql2 = "SELECT * from tblstores_items where item_id=:item_id";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$total = $result2->total_qty;
   
}      
   $new_total=$total + $quantity;
  $sql_t=mysqli_query($conn,"UPDATE tblstores_items SET total_qty='$new_total' where item_id='$item_id'");   
     
   
   
   
        
	}

$lastInsertId = $dbh->lastInsertId();

if($res)
{
$msg="Invoice record added Successfully";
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
		<style>
        
            .card{
            border: #ffffff;
                        }
        
            .form-row {
                    padding-bottom:10px;
                     }
            .add-more , .remove-add-more { padding: 0;}
            
            .pb-4, .py-4 {
        padding-bottom : 0rem !important;
                padding-top : 0rem !important;}
            
            
                .form-control {font-size: 0.8rem;}
            
            
        </style>
	<!---->
		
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
                        <h4 class="mt-4">Add Invoice Details<a href="managereceiveinvoice.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

                                         <form id="example-form" method="post" name="additems" >
                                            <div class="form-row">
											
												<div class="input-field col-md-4">
												   <div class="form-group"><label class="small mb-1" for="supplier_id">Supplier Name</label><br>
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
												</div></div>
												
	<!---->
												  <div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="invoice_no">Invoice Number</label>
													<input class="form-control py-4" id="invoice_no" name="invoice_no" type="text" placeholder="Enter Invoice Number" required />
													</div>
                                                </div>

												 <div class="col-md-4">
													<div class="form-group"><label class="small mb-1" for="received_date">Received Date</label>
													<input class="form-control py-4" id="received_date" type="date" name="received_date" placeholder="Enter Receive Date" required/>
													</div>
												</div>
												
												</div>
      <!---->
	  <div class="form-group add-field card">
									
                                           <div class="user">
											<div class="form-row">
											
												<div class="input-field  col-md-3">
		                                      <select  name="item_id[]" autocomplete="off" class="form-control " id="item_id" >
													<option value="">Item Name</option>
													<?php $sql = "SELECT item_id,item_name from tblstores_items";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->item_id);?>"><?php echo htmlentities($result->item_name);?></option>
													<?php }} ?>
													</select>
													</div>
		
		<div class="col-md-3" ><input class="form-control " id="quantity" name="quantity[]" type="text" placeholder="Qty" /></div>
		<div class="col-md-3"> <input class="form-control " id="rate" name="rate[]" type="text" placeholder="Rate"  /></div>
	
		</div>
            
          </div>
		
		</div>
	  <div class="add-more btn"><span><img src="images/add-icon.png"/></span></div>
	  <!---->                                          
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-primary">ADD</button>
											
											</div>
                                             
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
							
                       
                </main>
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
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
		 
		 <script>
        
         var data_fo = $('.add-field').html();
    var sd = '<div class="remove-add-more btn btn-sm"><img src="images/remove-icon.png"/></div>';
	var data_combine = data_fo.concat(sd);
    var max_fields = 100; //maximum input boxes allowed
//    var wrapper2 = $(".form-row"); //Fields wrapper
	var wrapper = $(".user"); //Fields wrapper
    var add_button = $(".add-more"); //Add button ID

    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
        $(wrapper).append(data_combine); //add input box
//		$(wrapper2).append(data_combine); //add input box
        //$(wrapper).append('<div class="remove-add-more">Remove</div>')
      }
      // console.log(data_fo);
    });

    $(wrapper).on("click",".remove-add-more", function(e){ //user click on remove text
        e.preventDefault();
        $(this).prev('.user').remove();
        $(this).remove();
        x--;
    })
        </script>
		
		
    </body>
</html>
<?php  } ?> 