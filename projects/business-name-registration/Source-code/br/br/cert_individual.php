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
	

#GFG th, #GFG td {
                border: 1px solid black; /* Sets a 1px solid black border */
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
                        <h4 class="mt-4">Certificate of Registration of an Individual<a href="managebr.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>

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

								<div>
								
								<center> <h4>ව්‍යාපාර නාම ආඥපනත (149 වැනි අධිකාරය)<br>வியாபாரப் பெயர்கள் கட்டளைச் சட்டம் (அத் 149) <br>BUSINESS NAMES ORDINANCE (CAP.149)</h4>
								<img src="images/br-qr.jpg" style="float:right;" >
								<h3>පුද්ගලයකු ලියාපදිංචි කිරීමේ සහතිකය<br>தனிப்பட்டவரின் பதிவுச் சான்றுப்பத்திரம்<br>CERTIFICATE OF REGISTRATION OF AN INDIVIDUAL </h3>
								<br>ම.ප.ස. ம.ப.ச. C.P.C<br>
								සහතික පත්‍රයේ අංකය / சான்றுப்பத்திர இல / Certificate No. : <b><?php echo htmlentities($result->no_certificate);?></b><br>
								
															
								</center>
								<p>ව්‍යාපාර නාම ආඥපනත (149 වැනි අධිකාරය) අනුව කරන ලද පහත සඳහන් ප්‍රකාශය <b><?php echo htmlentities($result->submit_date);?></b> වෙනිදා <b><?php echo htmlentities($result->district);?></b> පාලන දිස්ත්‍රික්කයේ ව්‍යාපාර නාම රෙජිස්ට්‍රාර් කාර්යාලයේදී අංක <b><?php echo htmlentities($result->no_certificate);?></b> යටතේ ලියාපදිංචි කරන ලද බව සහතික කරමි.</p>
								<p><b><?php echo htmlentities($result->submit_date);?></b> திகதியன்று  <b><?php echo htmlentities($result->no_certificate);?></b> இலக்கத்தின் கீழ் <b><?php echo htmlentities($result->district);?></b> நிர்லாகப் பெயர் பதிவாளர் அலுவலக்கத்தின் வியாபாரபவியாபாரப் பெயர்கள் கட்டளைச் சட்டம் (அத் 149) இன் ப பதிவுசெய்யப்படடுள்ளதென பின்வரும் அறிக்கை மூலம் நான் அத்தாட்சிப்படுத்தியதிறன்.</p>
								
								
								
								<p> I hereby certify that, the following declaration, made in pursuance of the Business Names Ordinance (cap. 149) was Registered in registrar of Business Names for the <b><?php echo htmlentities($result->district);?></b>  Administrative District under Number <b><?php echo htmlentities($result->no_certificate);?></b>  on this <b><?php echo htmlentities($result->submit_date);?></b>.</p>

								
								
								
								
								</div>


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											 <div class="col-md-12">
											 <table>
											 <tbody>
												 <!--<tr style="border:1px;">
													 <td width="50%;"><label class=" mb-1" for="EmpId"><b>ඉල්ලුම් පත්‍රයේ අංකය<br>(No. of Application) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php //echo htmlentities($result->no_application);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="NIC"><b>සහතික පත්‍රයේ අංකය <br>(No. of Certificate) : </b></label></td>
													 <td><b>:</b>&nbsp;<?php //echo htmlentities($result->no_certificate);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="designation"><b>ජාතික හැඳුනුම්පත් අංකය <br>(National Identity Card Number) :</b></label></td>
													 <td><b>:</b>&nbsp;<?php //echo htmlentities($result->nic);?></td>
												 </tr>-->
												 <tr >
													 <td width="50%;"><label class="mb-1" for="InitialName"><b>1. ව්‍යාපාර නාමය <br>
வியாபாரப் பெயர்<br>(The Business Name) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->b_name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="FirstName"><b>2. ව්‍යාපාරයේ සාමාන්‍ය ස්වභාවය <br>வியாபாரத்தின் பொதுத் தன்மை<br>(The General Nature of the Business ) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->b_nature);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="type_of_appoinment"><b>3. ප්‍රධාන ව්‍යාපාර ස්ථානය <br>வியாபாரம் நடை பெதும் பிரதான இடம்<br>(The Principal place of the business) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->place);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Dob"><b>4. ව්‍යාපාරය 1918 නොවැම්බර් 7 වැනිදාට පසුව ආරම්භා කරන ලද්දේ නම් ආරම්භ කරන ලද දිනය<br>1918 ஆம் ஆண்டு நவம்பர் மாதம் 7ந திகதிகளுக்குப் பிள் வியாபாரம் தோடங்கப்பட்டதாவின். 
அவ்வாறு தோடங்கப்பட்ட திகதி.<br>(If the business was Commenced after November 7, 1918, the date of the commencement of the business) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->com_date);?> </td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="EmailId"><b>5. අන්කිසි ව්‍යාපාර නාමයක් හෝ නාම හෝ ඇත්නම් ඒවා <br>குறித்த வியாபாரத்துக்கு வேறு பெயர் அல்லது பெயர்கள் உண்டானால் அவை<br>(Any other Business Name or Names under which the Business is carried on) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->other_bussiness_name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="supervise"><b>6. පුද්ගලයා දැනට පාවිච්චි කරන සම්පූර්ණ නාමය<br>தனிப்பட்டவரின் இப்போகைய (முழுப் பெயர்)<br>(The present Name (in full) of the individual) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->name);?></td>
												 </tr>
												 <!--<tr>
													 <td><label class=" mb-1" for="Gender"><b>වසම<br>(GN Division) </b></label></td>
													 <td><b></b>&nbsp;<?php //echo htmlentities($result->gn_division);?></td>
												 </tr>-->
												 <tr>
													 <td><label class=" mb-1" for="ethnic_group"><b>7. මීට පෙර අන්කිසි නමක් පාවිච්චි කලේ නම් එම නම (සම්පූර්ණ නාමය)<br>தனிப்பட்டவரின் முந்திய பெயர் எதுவும் உண்டானால் அம்முழுப் பெயர்<br>(Any former Name (in full) of the individual) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->former_name);?> </td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="religion"><b>8. පුද්ගලයා කුමන ජාතියකට අයත් කෙනෙක්ද?<br>தனிப்பட்டவரின் சொந்த தேசம்<br>(The Nationality of the individual) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->nationality);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>9. පුද්ගලයාගේ මුල් ජාතිකත්වය දැන් ජාතිකත්වයට වෙනස් නම් එකී මුල් ජාතිකත්වය<br>தனிப்பட்டவர் தற்போது கொண்டுள்ள சொந்த தேசம் வேரானாள் பிறந்த பொழுது கொண்டுள்ள தேசம்.<br>(The Nationality of the Origin of the individual, if not the same as the present Nationality) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->bfr_nationality);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>10. පුද්ගලයා සාමාන්‍යයෙන් පදිංචි ස්ථානය<br>தனிப்பட்டவரின் வழக்கமான வசிப்பிடம்<br>(The user residence of the individual)</b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->residency);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>11. පුද්ගලයා වෙනත් ව්‍යාපාරයක යෙදී සිටී නම් එය<br>தனிப்பட்டவருக்கு வேறு தொழில் (எதுவும் உண்டானல்) அது<br>(The other business occupation (if any) of the individual) </b></label></td>
													 <td><b></b>&nbsp;<?php echo htmlentities($result->other_bussiness_occ);?></td>
												 </tr>
												<!-- <tr>
													 <td><label class=" mb-1" for="marital_status"><b>ලියාපදිංචි කළ දිනය <br>(Date of registration) </b></label></td>
													 <td><b></b>&nbsp;<?php //echo htmlentities($result->submit_date);?></td>
												 </tr>-->
												 <!--<tr>
													 <td><label class=" mb-1" for="marital_status"><b>විවාහක තත්වය</b></label></td>
													 <td><b></b>&nbsp;<?php //echo htmlentities($result->marital_status);?></td>
												 </tr>-->
												 
												</tbody>
											 </table>
											 
                                            	</div>
                                            </div>
											 
											 
											
											
											<div class="form-row">
											<div class="col-md-8">
                                                  <div class="form-group">
												  <br> <p><b><?php echo htmlentities($result->district);?></b> පාලන දිස්ත්‍රික්කයේ ව්‍යාපාර නාම රෙජිස්ට්‍රාර් ගේ <b><?php echo htmlentities($result->submit_date);?></b> වෙනිදා <b><?php echo htmlentities($result->district);?></b> දීය.</p>
												  <p><b><?php echo htmlentities($result->district);?></b> நிரவாக மாவட்டம் வியாபாரப் பெயர் பதிவாளர் அலுவலக்கத்தின் <b><?php echo htmlentities($result->submit_date);?></b> திகதியிடப்பட்டது.</p>
												  <p>Office of the Registrar of Business Names of the <b><?php echo htmlentities($result->district);?></b> Administrative District dated <b><?php echo htmlentities($result->submit_date);?></b>.</p>
												  <p>පාලන දිස්ත්‍රික්කය / நிருவாக மாவட்டம் / Administrative District :  <b><?php echo htmlentities($result->district);?></b></p>
													</div>
                                                </div>
												
												<div class="col-md-4">
                                                  <div class="form-group" style="float:right;">
												  <p><center>................................................<br>ව්‍යාපාර නාම රෙජිස්ට්‍රාර් / <br>வியாபரப் பெயர் /<br>Registrar of Business Name</center></p>
													</div>
                                                </div></div>
												<div>
																
							<!--<hr>
							<p>සැ.යු. :පූර් වෝක්ත කරුණු පිළිබඳ කිසියම් වෙනස් වීමක් සිදුවුවහොත් ඒ බව දින 14 ක් ඇතුළත දැනුම් දිය යුතුය. මෙය පැහැර හැරීම ප්‍රමාද වූ එක් දිනකට රුපියල් 100.00 බැගින් වේ.</p>-->
										
											
											</div>
											<?php }}?>
										</form>
										
										
										
                                </div>
                            </div>
							<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button>
                        </div>
	<!---------->			 

                    </div></div></div>
<!--<img src="images/br-qr.jpg" style="float:right;" >-->
                                    
                            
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
            a.document.write('<body > <style>table, th, td { border: 1px solid black;  border-collapse: collapse;}</style>');
            a.document.write(divContents)
			a.document.write('<br><br><br><br><br><br><br><br><hr><p>සැ.යු. :පූර්වෝක්ත කරුණු පිළිබඳ කිසියම් වෙනස් වීමක් සිදුවුවහොත් ඒ බව දින 14 ක් ඇතුළත දැනුම් දිය යුතුය. මෙය පැහැර හැරීම ප්‍රමාද වූ එක් දිනකට රුපියල් 100.00 බැගින් වේ.<br>முக்கிய குறிப்பு : மேற்கூறிய விவரங்களில் மாற்றம் ஏற்பட்டால் 14 நாட்களுக்குள் அரிவிக்கப்பட வேண்டும். தாமதப்படுத்தும் நாட்களுக்கு அபராதாம் 100 ருபா ஆகும். <br> N.B. : Any changes in the above particulars must be notified with 14 days, the penalty for difficult is Rs.100.00 below. </p>');
			a.document.write('');; 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
    </body>
</html>
<?php //} ?> 