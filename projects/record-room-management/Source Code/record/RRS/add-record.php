<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");

date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";


if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['add']))
{
$record_room_no=$_POST['record_room_no'];
$file_no=$_POST['file_no'];
$shelf_no=$_POST['shelf_no'];   
$file_name=$_POST['file_name'];   
//$no_pages=$_POST['no_pages'];
$duration=$_POST['duration'];
$date_destroy=$_POST['date_destroy'];
$destroyed=$_POST['destroyed'];
$section=$_POST['section'];


$sql="INSERT INTO tbl_record(record_room_no,file_no,shelf_no,file_name,duration,date_destroy,destroyed,section) VALUES(:record_room_no,:file_no,:shelf_no,:file_name,:duration,:date_destroy,:destroyed,:section)";
$query = $dbh->prepare($sql);


$query->bindParam(':record_room_no',$record_room_no,PDO::PARAM_STR);
$query->bindParam(':file_no',$file_no,PDO::PARAM_STR);
$query->bindParam(':shelf_no',$shelf_no,PDO::PARAM_STR);
$query->bindParam(':file_name',$file_name,PDO::PARAM_STR);
//$query->bindParam(':no_pages',$no_pages,PDO::PARAM_STR);
$query->bindParam(':duration',$duration,PDO::PARAM_STR);
$query->bindParam(':date_destroy',$date_destroy,PDO::PARAM_STR);
$query->bindParam(':destroyed',$destroyed,PDO::PARAM_STR);
$query->bindParam(':section',$section,PDO::PARAM_STR);

$query->execute();
$lastInsertId = $dbh->lastInsertId();





if($lastInsertId)
{
$msg="Record Added Successfully";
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
        <title>Pallepola Divisional Secretariate</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>-->
		       <script src="js/all.min.js" crossorigin="anonymous"></script>
		    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">
    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">
		<style>
        
            .card{
            border: #ffffff;
                        }
        
            .form-row {
                    padding-bottom:10px;
                     }
            .add-more , .remove-add-more { padding: 0;}
            
            .pb-4, .py-4 {
        padding-bottom : 0.5rem !important;
                padding-top : 0.5rem !important;}
            
            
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
                        <h3 class="mt-4"><i>Add Records</i></h3>
                        
                        <div class="card mb-4"  style="background-color:#f7da78;">
                          <div class="col-lg-12">
                              <div class="card-body" >
										
						
				
						</div>
	<!---->					
<!---- form section---->
					<div class="card mb-4" style="background-color: #FFFFBB;">
                          <div class="col-lg-12">
                              <div class="card-body"  >
                                        <form action=""  id="form" method="post" name="additems" enctype="multipart/form-data" class="form-horizontal">
										
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
				<!---->
				  <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
												 <div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="record_room_no">Archive Number (ලේඛනාගාර අංකය) :</label>
													<input class="form-control py-4" id="record_room_no" type="text" name="record_room_no" placeholder="Archive Number (ලේඛනාගාර අංකය)" required/>
													</div>
											 	 </div>
												
												
												<div class="input-field col-md-3">
												   <div class="form-group"><label class="small mb-1" for="section">Section (අංශය) :</label><br>
													<select id="section"  name="section" autocomplete="off" class="form-control " required >
													<option value="">-</option>
													<?php $sql = "SELECT * from tbldepartments";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->id);?>"><?php echo htmlentities($result->DepartmentName);?></option>
													<?php }} ?>
													</select>
												</div></div>
											
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="file_no">File Number (ගොනු අංකය) :</label>
													<input class="form-control py-4" id="file_no" name="file_no" type="text" placeholder="File Number (ගොනු අංකය)" required />
													</div>
                                                </div>
												
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="shelf_no">Shelf Number (රාක්ක අංකය) :</label>
													<input class="form-control py-4" id="shelf_no" name="shelf_no" type="text" placeholder="Shelf Number (රාක්ක අංකය)" required />
													</div>
                                                </div>
											
											<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="file_name">File Name (ගොනුවේ නම) :</label>
													<input class="form-control py-4" id="file_name" name="file_name" type="text" placeholder="File Name (ගොනුවේ නම)" required />
													</div>
                                                </div>
												
											<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="duration">Time Duration (කාල සීමාව) :</label>
													<input class="form-control py-4" id="duration" name="duration" type="text" placeholder="Time Duration (කාල සීමාව)" required />
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="date_destroy">Date for destruction (විනාශ කල යුතු දිනය) :</label>
													<input class="form-control py-4" id="date_destroy" name="date_destroy" type="date" placeholder="Date for destruction (විනාශ කල යුතු දිනය)" required />
													</div>
													
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="destroyed">Destroyed or Not(විනාශ කර ඇත/නැත) :</label>
													<select id="destroyed"  name="destroyed" autocomplete="off" class="form-control " required >
													<option value=""></option>
													<option value="1">Yes (ඇත)</option>
													<option value="2">No (නැත)</option>                                    
													
													</select>
													</div>
                                                </div>
                                            
											</div>
                                            <div class="form-group mt-4 mb-0">
											<!--<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary">ADD</button>-->
											 <button type="sumit" name="add" id="add" class="btn btn-primary " onClick="return valid();">ADD</button>
                                                    <button type="reset" class="btn btn-dark" >RESET</button>

											
											</div>
											
                                        </form>
				
										</form>
									</div>
								</div>
								
							</div>
					



<!----form sec end --->
						
			
                            </div></div>
						
                    </div>
                </main>
                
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