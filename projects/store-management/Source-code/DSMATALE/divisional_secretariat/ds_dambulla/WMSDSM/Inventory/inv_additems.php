<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
//date_default_timezone_set("Asia/Colombo");
$sql_item=0;
$error="";
$msg="";
$error1="";
$res=0;
$sql_t=0;
$serial_No=0;

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

if(isset($_POST['add']))
{
$sup_id=$_POST['sup_id'];
$item_name=$_POST['item_name'];
$brand=$_POST['brand']; 
$model=$_POST['model'];
$location=$_POST['location']; 
$price=$_POST['price'];
$cat_id=$_POST['cat_id'];  
$warranty=$_POST['warranty'];
$date=$_POST['date']; 
$serial_No=$_POST['serial_No'];

$sub_serial_No_arr=($_POST['sub_serial_No']);
$sub_item_name_arr=($_POST['sub_item_name']);

$sql1="SELECT * FROM inv_item where serial_No='$serial_No'";
$result1 = mysqli_query($conn,$sql1);
 $serialno1 = mysqli_num_rows($result1);
 
 
if($serialno1>0){

$error1="Serial Number Already Exist"; 
}
else {


$sql_item="INSERT INTO inv_item(item_name,brand,model,serial_No,location,price,warranty,cat_id,date) VALUES('$item_name','$brand','$model','$serial_No','$location','$price','$warranty','$cat_id','$date')";
	$res= mysqli_query($conn, $sql_item) or die(mysqli_error());


$sql="SELECT Max(item_id) as itemid FROM inv_item";
$result = mysqli_query($conn,$sql);
 $maxno = mysqli_fetch_assoc($result);
  $item_id =$maxno['itemid'];


 $item_length=count($sub_serial_No_arr);
	for ($i=0;$i<=$item_length-1;$i++){
		$sub_item_name=mysqli_real_escape_string($conn,$sub_item_name_arr[$i]);
		//$sub_serial_No=mysqli_real_escape_string($conn,$sub_serial_No_arr[$i]);
		$sub_serial_No=$sub_serial_No_arr[$i];
		

$sql_sbitem="INSERT INTO inv_sub_item(sub_item_name,sub_serial_No,item_id,cat_id) VALUES ('$sub_item_name','$sub_serial_No','$item_id','$cat_id')";
	$res= mysqli_query($conn, $sql_sbitem) or die(mysqli_error());
   }     
 $sql_sup="INSERT INTO inv_supply(sup_id,item_id,received_date,price) VALUES ('$sup_id','$item_id','$date','$price')";
$res2= mysqli_query($conn, $sql_sup) or die(mysqli_error());  


$lastInsertId = $dbh->lastInsertId();

if($res)
{

$msg="Item record added Successfully";
}
else 
{
$error="Something went wrong. Please try again";
}
//header('Location:inv_additems.php');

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
                        <h4 class="mt-4">Add Items<a href="inv_managereceiveitems.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body" style="background-color:#FFCC99;">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }
										
										else if($error1){?>
										<div class="succWrap btn-sm btn btn-danger"><strong>ERROR </strong>:<?php echo $error1; ?> </div><?php }?>
                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
											
											<div class="input-field col-md-3">
												   <div class="form-group"><label class="small mb-1" for="sup_id">Supplier Name</label><br>
													<select  name="sup_id" autocomplete="off" class="form-control " required >
													<option value="">Supplier Name</option>
													<?php $sql = "SELECT sup_id,sup_Name from inv_supplier";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->sup_id);?>"><?php echo htmlentities($result->sup_Name);?></option>
													<?php }} ?>
													</select>
												</div></div>
												
												
												<div class="col-md-3">
                                                  <div class="form-group"><label class="small mb-1" for="item_name">Item Name</label>
												  <input class="form-control py-4" id="item_name" name="item_name" type="text" placeholder="Enter Item Name" required />
													</div>
                                                </div>
	<!---->
	
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="brand">Brand</label>
													<input class="form-control py-4" id="brand" name="brand" type="text" placeholder="Enter Brand" required />
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="model">Model</label>
													<input class="form-control py-4" id="model" name="model" type="text" placeholder="Enter Model" required />
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="serial_No">Serial Number</label>
													<input class="form-control py-4" id="serial_No" name="serial_No" type="text" placeholder="Enter Serial Number" required />
													</div>
                                                </div>
												
												
												<div class="input-field col-md-4">
												   <div class="form-group"><label class="small mb-1" for="cat_id">Category</label><br>
												<select  name="cat_id" autocomplete="off"  class="form-control" required>
													<option value="">Category</option>
													<?php $sql = "SELECT cat_id, cat_name from inv_catagory";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->cat_id);?>"><?php echo htmlentities($result->cat_name);?></option>
													<?php  }} ?>
													</select>
												</div></div>
												
												<div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="location">Location</label>
													<input class="form-control py-4" id="location" name="location" type="text" placeholder="Enter Location" required />
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="price">Price(Rs.)</label>
													<input class="form-control py-4" id="price" name="price" type="text" placeholder="Enter Price" required />
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="warranty">Warranty</label>
													<input class="form-control py-4" id="warranty" name="warranty" type="text" placeholder="Enter Warranty Period" />
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="date">Purchase Date</label>
													<input class="form-control py-4" id="date" name="date" type="date" />
													</div>
                                                </div>
												
												</div>
												
      <!---->
	  <div class="form-group add-field card " style="background-color:#FFCC99;">
									
                                           <div class="user">
											<div class="form-row">
											
												<!--<div class="input-field  col-md-3">
		                                      <select  name="item_id[]" autocomplete="off" class="form-control " id="item_id" >
													<option value="">Item Name</option>
													<?php /*$sql = "SELECT item_id,item_name from inv_item";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{ */  ?>                                            
													<option value="<?php //echo htmlentities($result->item_id);?>"><?php //echo htmlentities($result->item_name);?></option>
													<?php //}} ?>
													</select>
													</div>-->
		
		<div class="col-md-6" ><input class="form-control " id="sub_serial_No" name="sub_serial_No[]" type="text" placeholder="Sub Item Serial Number" /></div>
		<div class="col-md-6"> <input class="form-control " id="sub_item_name" name="sub_item_name[]" type="text" placeholder="Sub Item Name"  /></div>
	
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