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
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>

		<script>
//    $(document).ready(function(){
//        $("#modalbtn").click(function(){
//            $("#myModal").modal('show');
//        });
//    });
</script>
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
    padding-right: 8px;}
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
                        <h4 class="mt-4">Application for Registration<a href="managebr.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>

				<div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4" style="background-color:#FFFF99;" id="GFG">
                            <div class="card-body">
						 
	<!----view details------>		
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


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											 <div class="col-md-12">
											 <table border="1" style="border-collapse:collapse;">
											 <tbody>
												 <tr>
													 <td width="50%;"><label class=" mb-1" for="EmpId"><b>ඉල්ලුම් පත්‍රයේ අංකය<br>(No. of Application) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->no_application);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="NIC"><b>සහතික පත්‍රයේ අංකය <br>(No. of Certificate) : </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->no_certificate);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="designation"><b>ජාතික හැඳුනුම්පත් අංකය <br>(National Identity Card Number) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->nic);?></td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="InitialName"><b>ව්‍යාපාර නාමය <br>(The Business Name) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->b_name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="FirstName"><b>ව්‍යාපාරයේ සාමාන්‍ය ස්වභාවය <br>(The General Nature of the Business ) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->b_nature);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="type_of_appoinment"><b>ප්‍රධාන ව්‍යාපාර ස්ථානය <br>(The Principal place of the business) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->place);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Dob"><b>ව්‍යාපාරය 1918 නොවැම්බර් 7 වැනිදාට පසුව ආරම්භා කරන ලද්දේ නම් ආරම්භ කරන ලද දිනය<br>(If the business was Commenced after November 7, 1918, the date of the commencement of the business) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->com_date);?> </td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="EmailId"><b>අන්කිසි ව්‍යාපාර නාමයක් හෝ නාම හෝ ඇත්නම් ඒවා <br>(Any other Business Name or Names under which the Business is carried on) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->other_bussiness_name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="supervise"><b>පුද්ගලයා දැනට පාවිච්චි කරන සම්පූර්ණ නාමය <br>(The present Name (in full) of the individual) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Gender"><b>වසම<br>(GN Division) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->gn_division);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="ethnic_group"><b>මීට පෙර අන්කිසි නමක් පාවිච්චි කලේ නම් එම නම (සම්පූර්ණ නාමය)<br>(Any former Name (in full) of the individual) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->former_name);?> </td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="religion"><b>පුද්ගලයා කුමන ජාතියකට අයත් කෙනෙක්ද?<br>(The Nationality of the individual) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->nationality);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>පුද්ගලයාගේ මුල් ජාතිකත්වය දැන් ජාතිකත්වයට වෙනස් නම් එකී මුල් ජාතිකත්වය<br>(The Nationality of the Origin of the individual, if not the same as the present Nationality) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->bfr_nationality);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>පුද්ගලයා සාමාන්‍යයෙන් පදිංචි ස්ථානය<br>(The user residence of the individual):</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->residency);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>පුද්ගලයා වෙනත් ව්‍යාපාරයක යෙදී සිටී නම් එය<br>(The other business occupation (if any) of the individual) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->other_bussiness_occ);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>ලියාපදිංචි කළ දිනය <br>(Date of registration) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->submit_date);?></td>
												 </tr>
												 <!--<tr>
													 <td><label class=" mb-1" for="marital_status"><b>විවාහක තත්වය</b></label></td>
													 <td><b>:</b>&nbsp;<?php //echo htmlentities($result->marital_status);?></td>
												 </tr>-->
												 
												</tbody>
											 </table>
                                            	</div>
                                            </div>
											<?php }}?>
										</form>
                                </div>
                            </div>
							<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button>
                        </div>
	<!---------->			 

                    </div></div></div>

                                    
                            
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
            a.document.write('<body ><center> <h3><u>ව්‍යාපාර නාම ආඥපනත (149 වැනි අධිකාරය)<br>BUSINESS NAMES ORDINANCE (CAP.149)</u></h3></center>');
			a.document.write('<center> <h2>ව්‍යා. නා. ලි. 1 වැනි ආකෘති පත්‍රය<br>FORM No. R. B. N. 1</h2><br>ම.ප.ස. C.P.C</center>'); 
			a.document.write('<center> <h3>ලියාපදිංචි කිරීම සඳහා පුද්ගලයෙකු විසින් එවිය යුතු ඉල්ලුම් පත්‍රය<br>APPLICATION FOR REGISTRATION BY AN INDIVIDUAL</h3></center>');
			a.document.write('<center> (2(ආ) සහ (ඉ ) වැනි වගන්තියත්, 4 වැනි වගන්තියත් බලන්න )<br>(See section 2 (b) and (c) and Section 4)</center><br>');
			
			
            a.document.write(divContents)
			a.document.write('<br><br>20.......................... මස........................ වෙනිදා ය.<br>Dated this ...................... day of ....................... 20.......<br><br><br>................................... * පළාතේ ව්‍යාපාර නාම රෙජිස්ට්‍රාර් වෙතටයි.<br>To: The Registrar of Business Names for the * ............................. Province<br><br>ලියාපදිංචි කිරීම සඳහා අවශ්‍ය එකී විස්තර ප්‍රකාශය මම මෙයින් ඉදිරිපත් කරමි.<br>The above statement of particulars required for the purpose of registration is hereby furnished by me.<br><br><br>');
			a.document.write('<p style="text-align: right;">අත්සන : ...............................<br>Sign &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </p><br><br><br><hr>');
			
			a.document.write('');; 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
    </body>
</html>
<?php //} ?> 