<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
$msg="";
$error="";
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['update']))
{
$mid=intval($_GET['mid']);

$b_name=$_POST['b_name'];
$b_nature=$_POST['b_nature'];
$no_application=$_POST['no_application'];
$no_certificate=$_POST['no_certificate'];   
$nic=$_POST['nic'];  
$place=$_POST['place'];  
$com_date=$_POST['com_date'];  
$other_bussiness_name=$_POST['other_bussiness_name'];  
$name=$_POST['name'];  
$former_name=$_POST['former_name'];  
$nationality=$_POST['nationality'];  

$bfr_nationality=$_POST['bfr_nationality'];  
$residency=$_POST['residency'];  
$other_bussiness_occ=$_POST['other_bussiness_occ'];  
$submit_date=$_POST['submit_date']; 
 $gn_division=$_POST['gn_division'];
$activation=$_POST['activation'];
$b_type=$_POST['b_type'];

$co_names_firm=$_POST['co_names_firm'];
$former_names_firm=$_POST['former_names_firm'];
$partner_nationality_firm=$_POST['partner_nationality_firm'];
$origin_nationality_firm=$_POST['origin_nationality_firm'];
$resi_firm=$_POST['resi_firm'];
$other_busi_firm=$_POST['other_busi_firm'];
$district=$_POST['district'];

 

$sql1 ="UPDATE tbl_reg_member SET b_name='$b_name',no_application='$no_application',no_certificate='$no_certificate',nic='$nic',place='$place',com_date='$com_date',other_bussiness_name='$other_bussiness_name',name='$name',former_name='$former_name',nationality='$nationality',b_nature='$b_nature',bfr_nationality='$bfr_nationality',residency='$residency',other_bussiness_occ='$other_bussiness_occ',submit_date='$submit_date',gn_division='$gn_division',activation='$activation',b_type='$b_type',co_names_firm='$co_names_firm',former_names_firm='$former_names_firm',partner_nationality_firm='$partner_nationality_firm',origin_nationality_firm='$origin_nationality_firm',resi_firm='$resi_firm',other_busi_firm='$other_busi_firm',district='$district' WHERE mid='$mid'";

if (mysqli_query($conn, $sql1)) {
  $msg="Record Updated Successfully";
} else {
$error="Something went wrong. Please try again" . mysqli_error($conn);
}
mysqli_close($conn);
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
        <title>App - BR</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet"> 

        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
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
	.btnpopup{padding-top: 8px;
    padding: 20px;}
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
                        <h4 class="mt-4">Update Registration Details <a href="managebr.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4" style="background-color: #F9CE8E;"><div class="btnpopup">
                         <div style="padding:20px;">
<?php 
$mid=intval($_GET['mid']);
$sql = "SELECT * from tbl_reg_member WHERE mid=:mid";
$query = $dbh -> prepare($sql);
$query-> bindParam(':mid',$mid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?> 

                                         <form id="example-form" method="post" >
                                            <div class="form-row  col-md-12">
											
                                                <div class="col-md-3">
                                                    <div class="form-group">
													<label class="small mb-1" for="no_application">ඉල්ලුම් පත්‍රයේ අංකය <br>(No. of Application) :</label>
													<input class="form-control py-4" id="no_application"  name="no_application" type="text"  value="<?php echo htmlentities($result->no_application);?>"/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group">
													<label class="small mb-1" for="no_certificate">සහතික පත්‍රයේ අංකය <br>(No. of Certificate) :</label>
													<input class="form-control py-4" id="no_certificate"  name="no_certificate" type="text"  value="<?php echo htmlentities($result->no_certificate);?>"/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group">
													<label class="small mb-1" for="nic">ජාතික හැඳුනුම්පත් අංකය <br>(NIC) :</label>
													<input class="form-control py-4" id="nic"  name="nic" type="text"  value="<?php echo htmlentities($result->nic);?>"/>
													</div>
                                                </div>
												
												
												<div class="col-md-3">
                                                    <div class="form-group">
													<label class="small mb-1" for="b_type">ව්‍යාපාර ආකාරය <br>(Business Type) :</label>
													
														
																											
													<select  class="form-control" name="b_type" autocomplete="off">
													 <option value="<?php echo htmlentities($result->b_type);?>">
													  
													 <?php if($result->b_type==1)
                                            {?>හවුල්
											<?php } else if($result->b_type==2)
                                            { ?>තනි පුද්ගල<?php } ?> 
													 <?php //echo htmlentities($result->activation);?>
													</option>
                                                        <option value="1">හවුල්</option>
														<option value="2">තනි පුද්ගල</option>
														</select>
														
														
													</div>
                                                </div>
												
												
												<div class="col-md-4">
                                                    <div class="form-group">
													<label class="small mb-1" for="b_name"><br><br><br>ව්‍යාපාර නාමය <br>(The Business Name) :</label>
													<input class="form-control py-4" id="b_name"  name="b_name" type="text"  value="<?php echo htmlentities($result->b_name);?>"/>
													</div>
                                                </div>
												<div class="col-md-2">
                                                    <div class="form-group">
													<label class="small mb-1" for="b_nature"><br>ව්‍යාපාරයේ සාමාන්‍ය ස්වභාවය <br>(The General Nature of the Business ) :</label>
													<input class="form-control py-4" id="b_nature"  name="b_nature" type="text"  value="<?php echo htmlentities($result->b_nature);?>"/>
													</div>
                                                </div>
												<div class="col-md-2">
                                                    <div class="form-group">
													<label class="small mb-1" for="place"><br><br>ප්‍රධාන ව්‍යාපාර ස්ථානය <br>(The Principal place of the business) :</label>
													<input class="form-control py-4" id="place"  name="place" type="text"  value="<?php echo htmlentities($result->place);?>"/>
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group">
													<label class="small mb-1" for="com_date">ව්‍යාපාරය 1918 නොවැම්බර් 7 වැනිදාට පසුව ආරම්භා කරන ලද්දේ නම් ආරම්භ කරන ලද දිනය<br>(If the business was Commenced after November 7, 1918, the date of the commencement of the business):</label>
													<input class="form-control py-4" id="com_date"  name="com_date" type="text"  value="<?php echo htmlentities($result->com_date);?>"/>
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group">
													<label class="small mb-1" for="other_bussiness_name">අන්කිසි ව්‍යාපාර නාමයක් හෝ නාම හෝ ඇත්නම් ඒවා <br>(Any other Business Name or Names under which the Business is carried on) :</label>
													<input class="form-control py-4" id="other_bussiness_name"  name="other_bussiness_name" type="text"  value="<?php echo htmlentities($result->other_bussiness_name);?>"/>
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group">
													<label class="small mb-1" for="name"><br>පුද්ගලයා දැනට පාවිච්චි කරන සම්පූර්ණ නාමය <br>(The present Name of the individual) :</label>
													<input class="form-control py-4" id="name"  name="name" type="text"  value="<?php echo htmlentities($result->name);?>"/>
													</div>
                                                </div>
												<div class="col-md-2">
                                                    <div class="form-group">
													<label class="small mb-1" for="gn_division"><br>වසම<br>(GN Division) :</label>
													<input class="form-control py-4" id="gn_division"  name="gn_division" type="text"  value="<?php echo htmlentities($result->gn_division);?>"/>
													</div>
                                                </div>
												<div class="col-md-2">
                                                    <div class="form-group">
													<label class="small mb-1" for="district"><br>පාලන දිස්ත්‍රික්කය<br>(District) :</label>
													<input class="form-control py-4" id="district"  name="district" type="text"  value="<?php echo htmlentities($result->district);?>"/>
													</div>
                                                </div>
												
												
												
												<div class="col-md-6">
                                                    <div class="form-group">
													<label class="small mb-1" for="former_name"><br><br><br><br>මීට පෙර අන්කිසි නමක් පාවිච්චි කලේ නම් එම නම (සම්පූර්ණ නාමය)<br>(Any former Name of the individual) :</label>
													<input class="form-control py-4" id="former_name"  name="former_name" type="text"  value="<?php echo htmlentities($result->former_name);?>"/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group">
													<label class="small mb-1" for="nationality"><br><br><br><br>පුද්ගලයා කුමන ජාතියකට අයත් කෙනෙක්ද?<br>(The Nationality of the individual) :</label>
													<input class="form-control py-4" id="nationality"  name="nationality" type="text"  value="<?php echo htmlentities($result->nationality);?>"/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group">
													<label class="small mb-1" for="bfr_nationality">පුද්ගලයාගේ මුල් ජාතිකත්වය දැන් ජාතිකත්වයට වෙනස් නම් එකී මුල් ජාතිකත්වය<br>(The Nationality of the Origin of the individual, if not the same as the present Nationality) :</label>
													<input class="form-control py-4" id="bfr_nationality"  name="bfr_nationality" type="text"  value="<?php echo htmlentities($result->bfr_nationality);?>"/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group">
													 <label class="small mb-1" for="residency">පුද්ගලයා සාමාන්‍යයෙන් පදිංචි ස්ථානය<br>(The user residence of the individual):</label>
													<input class="form-control py-4" id="residency"  name="residency" type="text"  value="<?php echo htmlentities($result->residency);?>"/>
													</div>
                                                </div>
												<div class="col-md-4">
                                                    <div class="form-group">
													 <label class="small mb-1" for="other_bussiness_occ">පුද්ගලයා වෙනත් ව්‍යාපාරයක යෙදී සිටී නම් එය<br>(The other business occupation of the individual) :</label>
													<input class="form-control py-4" id="other_bussiness_occ"  name="other_bussiness_occ" type="text"  value="<?php echo htmlentities($result->other_bussiness_occ);?>"/>
													</div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="form-group">
													 <label class="small mb-1" for="submit_date">ලියාපදිංචි කළ දිනය <br>(Date of registration) :</label>
													<input class="form-control py-4" id="submit_date"  name="submit_date" type="text"  value="<?php echo htmlentities($result->submit_date);?>"/>
													</div>
                                                </div>
												<div class="col-md-2">
                                                    <div class="form-group">
													<label class="small mb-1" for="activation">ක්‍රියාකාරී තත්වය(<br>Active/Inactive) :</label>
																										
													<select  class="form-control" name="activation" autocomplete="off">
													 <option value="<?php echo htmlentities($result->activation);?>">
													  
													 <?php if($result->activation==0)
                                            {?>Inactive
											<?php } else { ?>Active<?php } ?> 
													 <?php //echo htmlentities($result->activation);?>
													</option>
                                                        <option value="0">Inactive</option>
														<option value="1">Active</option>
														</select>
													
													
													</div>
                                                </div>
												
											<div class="col-md-12">
                                                  <div class="form-group">
												  <hr>
												  <p><b>හවුල් ව්‍යාපාරයක් නම් :~</b><p>
													</div>
                                                </div>	
												
												<div class="col-md-6">
                                                    <div class="form-group">
													 <label class="small mb-1" for="co_names_firm">වෙළඳ සමාගමේ හවුල්කරුවකු වන සෑම පුද්ගලයෙකුම, දැන් පාවිච්චි කරන සම්පූර්ණ නාමය සහ වෙ ළඳ සමාගමේ හවුල්කරුවකු, සෑම බලමණ්ඩලයක්ම දැන් පාවිච්චි කරන ඒකාබද්ධ නාමය<br>(The Present Name, in full , of every individual who is, and the coperate Name of every coperation which is , a Partner in the firm) :</label>
													<input class="form-control py-4" id="co_names_firm"  name="co_names_firm" type="text"  value="<?php echo htmlentities($result->co_names_firm);?>"/>
													</div>
                                                </div>
												<div class="col-md-6">
                                                    <div class="form-group">
													 <label class="small mb-1" for="former_names_firm"><br><br>වෙළඳ සමාගමේ හවුල්කරුවකු වන සෑම පුද්ගලයෙක් පෙර අන්කිසි නමක් පාවිච්චි කළේ නම් එම සම්පූර්ණ නාමය<br>(Any Former Names, in full of every individual partner in the firm) :</label>
													<input class="form-control py-4" id="former_names_firm"  name="former_names_firm" type="text"  value="<?php echo htmlentities($result->former_names_firm);?>"/>
													</div>
                                                </div>
												<div class="col-md-6">
                                                    <div class="form-group">
													 <label class="small mb-1" for="partner_nationality_firm"><br>වෙළඳ සමාගමේ එක් එක් හවුල්කරුවාගේ ජාතිකත්වය<br>(The Nationality of the every individual partner in the firm) :</label>
													<input class="form-control py-4" id="partner_nationality_firm"  name="partner_nationality_firm" type="text"  value="<?php echo htmlentities($result->partner_nationality_firm);?>"/>
													</div>
                                                </div>
												<div class="col-md-6">
                                                    <div class="form-group">
													 <label class="small mb-1" for="origin_nationality_firm">වෙළඳ සමාගමේ එකිනෙක හවුල්කරුවාගේ මුල් ජාතිකත්වය (එය පසුව වෙනස් වූයේ නම්)<br>(The Nationality of origin(if other than the present Nationality) of every individual partner in the firm) :</label>
													<input class="form-control py-4" id="origin_nationality_firm"  name="origin_nationality_firm" type="text"  value="<?php echo htmlentities($result->origin_nationality_firm);?>"/>
													</div>
                                                </div>
												<div class="col-md-6">
                                                    <div class="form-group">
													 <label class="small mb-1" for="resi_firm">වෙළඳ සමාගමේ හවුල්කරුවකු වන සෑම පුද්ගලයෙකුගේම පදිංචි ස්ථානය සහ සමාගමේ හවුල්කරුවකු වන සෑම බලමණ්ඩලයකම ලියාපදිංචි කරන ලද ප්‍රධාන කාර්යාලය හෝ කාර්යාල<br>(The usual residence of every individual who is and the registered or principal office of every corporation which is, a partner in the firm) :</label>
													<input class="form-control py-4" id="resi_firm"  name="resi_firm" type="text"  value="<?php echo htmlentities($result->resi_firm);?>"/>
													</div>
                                                </div>
												<div class="col-md-6">
                                                    <div class="form-group">
													 <label class="small mb-1" for="other_busi_firm"><br><br><br>වෙළඳ සමාගමේ කිසිම හවුල්කරුවෙක් වෙනත් ව්‍යාපාරයක යෙදී සිටී නම් එම ව්‍යාපාරය<br>(The other Business Occupation (if any) of every individual partner in the firm) :</label>
													<input class="form-control py-4" id="other_busi_firm"  name="other_busi_firm" type="text"  value="<?php echo htmlentities($result->other_busi_firm);?>"/>
													</div>
                                                </div>
												
												
												
												
												
												
												
												
                                            </div>
											<?php }}?>
                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-sm btn-primary">Update</button>
											
											</div>
											
                                        </form></div></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                </main>
				
 <!------ Footer------->               
              <?php
    include('includes/footer.php');
    
    ?>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
<!--        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>-->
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