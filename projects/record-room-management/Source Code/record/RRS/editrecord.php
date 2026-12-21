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
if(isset($_POST['update']))
{
$tbl_record_id=intval($_GET['tbl_record_id']);  
 
$record_room_no=$_POST['record_room_no'];
$file_no=$_POST['file_no'];
$shelf_no=$_POST['shelf_no'];   
$file_name=$_POST['file_name'];   
//$no_pages=$_POST['no_pages'];
$duration=$_POST['duration'];
$date_destroy=$_POST['date_destroy'];
$destroyed=$_POST['destroyed'];
$other=$_POST['other'];



$sql1 ="UPDATE tbl_record SET record_room_no='$record_room_no',file_no='$file_no',shelf_no='$shelf_no',file_name='$file_name',destroyed='$destroyed',duration='$duration',date_destroy='$date_destroy',other='$other' WHERE tbl_record_id='$tbl_record_id'";

if (mysqli_query($conn, $sql1)) {
  $msg="Record Updated Successfully";
} else {
$error="Something went wrong. Please try again" . mysqli_error($conn);
}
mysqli_close($conn);



//
//$sql="update tbl_record set record_room_no=:record_room_no,file_no=:file_no,shelf_no=:shelf_no,file_name=:file_name,duration=:duration,date_destroy=:date_destroy,destroyed=:destroyed,other=:other where tbl_record_id=:tbl_record_id";
//$query = $dbh->prepare($sql);
//$query->bindParam(':record_room_no',$record_room_no,PDO::PARAM_STR);
//$query->bindParam(':file_no',$file_no,PDO::PARAM_STR);
//$query->bindParam(':shelf_no',$shelf_no,PDO::PARAM_STR);
//$query->bindParam(':file_name',$file_name,PDO::PARAM_STR);
//$query->bindParam(':destroyed',$destroyed,PDO::PARAM_STR);
//
//$query->bindParam(':duration',$duration,PDO::PARAM_STR);
//$query->bindParam(':date_destroy',$date_destroy,PDO::PARAM_STR);
////$query->bindParam(':section',$section,PDO::PARAM_STR);
//$query->bindParam(':other',$other,PDO::PARAM_STR);
//
//$query->bindParam(':tbl_record_id',$tbl_record_id,PDO::PARAM_STR);
//$query->execute();
//$msg="Record Updated Successfully";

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
        padding-bottom : 0rem !important;
                padding-top : 0rem !important;}
            
            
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
                        <h3 class="mt-4"><i>Manage Record Room</i></h3>
                        
                        <div class="card mb-4"  style="background-color:#f7da78;">
                          <div class="col-lg-12">
                              <div class="card-body" >
										
						<!--<div><h4>ආබාධිත දීමනා </h4></div>-->
<!--						<div><h5>පල්ලේපොල ප්‍රාදේශීය මහ ලේකම් කාර්යාලය වෙත පැමිණි ඔබ සැම සාදරයෙන් පිළිගනිමු.</h5></div>
						<div>වඩාත් ඵලදායී සේවාවක් උදෙසා ඔබගේ වටිනා අදහස් මෙහි ඇතුලත් කරන්න.</div>
-->						
				
						</div>
	<!---->					
<!---- form section---->
					<div class="card mb-4" style="background-color: #FFFFBB;">
                          <div class="col-lg-12">
                              <div class="card-body"  >
                                        
										
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
				<!---->
				<?php 
$tbl_record_id=intval($_GET['tbl_record_id']);
$sql = "SELECT * from tbl_record WHERE tbl_record_id=:tbl_record_id";
$query = $dbh -> prepare($sql);
$query-> bindParam(':tbl_record_id',$tbl_record_id, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{     

$section=$result->section;
$tbl_record_id=$result->tbl_record_id; 

$sql3 = "SELECT * from tbldepartments where id=:section";
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':section',$section,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{
$section2 = $result3->DepartmentName;
}


          ?> 

	
				
				  <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
												 <div class="col-md-3">
													<div class="form-group"><label class="small mb-1" for="record_room_no">Archive No.(ලේඛනාගාර අංකය) :</label>
													<input class="form-control py-4" id="record_room_no"  name="record_room_no" type="text" required value="<?php echo htmlentities($result->record_room_no);?>"/>
													</div>
												</div>
												
												<div class="input-field col-md-3">
												   <div class="form-group"><label class="small mb-1" for="section">Section(අංශය):</label><br>
													<input class="form-control py-4" id="section"  name="section" type="text" readonly value="<?php echo $section2;?>"/>
													
													
													</div>
												</div>
											
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="file_no">File No. (ගොනු අංකය) :</label>
													<input class="form-control py-4" id="file_no"  name="file_no" type="text" required value="<?php echo htmlentities($result->file_no);?>"/>
													</div>
                                                </div>
												
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="shelf_no">Shelf No. (රාක්ක අංකය) :</label>
													<input class="form-control py-4" id="shelf_no"  name="shelf_no" type="text" required value="<?php echo htmlentities($result->shelf_no);?>"/>
													</div>
                                                </div>
											
												<div class="col-md-5">
                                                    <div class="form-group"><label class="small mb-1" for="file_name">File Name (ගොනුවේ නම) :</label>
														<input class="form-control py-4" id="file_name"  name="file_name" type="text" required value="<?php echo htmlentities($result->file_name);?>"/>										</div>
                                                </div>
											
											<div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="duration">Time Duration (කාල සීමාව) :</label>
														<input class="form-control py-4" id="duration"  name="duration" type="text" required value="<?php echo htmlentities($result->duration);?>"/>										</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="date_destroy">Date for destruction (විනාශ කල යුතු දිනය) :</label>
														<input class="form-control py-4" id="date_destroy"  name="date_destroy" type="date" required value="<?php echo htmlentities($result->date_destroy);?>"/>										</div>
                                                </div>
											<div class="col-md-2">
                                                    <div class="form-group"><label class="small mb-1" for="destroyed">Destroyed or Not (විනාශ කර ඇත/නැත) :</label>
														<select  class="form-control" name="destroyed" autocomplete="off">
													 <option value="<?php echo htmlentities($result->destroyed);?>">
													  
													 <?php if($result->destroyed==1)
                                            {?>ඇත
											<?php } else if($result->destroyed==2)
                                            { ?>නැත<?php } ?> 
													
													</option>
													<option value="">-</option>
                                                        <option value="1">Yes (ඇත)</option>
														<option value="2">No (නැත)</option>
														</select>
														
																						</div>
                                                </div>
												<div class="col-md-10">
                                                    <div class="form-group"><label class="small mb-1" for="other">Other (වෙනත්)<br><br></label>
														
														<textarea class="form-control py-4" id="other"  name="other" type="text"><?php echo htmlentities($result->other);?></textarea>									</div>
                                                </div>
											
											
											
											
											
											

											</div>
											<?php }}?>
                                            <div class="form-group mt-4 mb-0">
											<!--<button type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary">ADD</button>-->
											 <button type="submit" name="update" id="update" class="btn btn-primary " onClick="return valid();">Update</button>
											 
											
											</div>
											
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