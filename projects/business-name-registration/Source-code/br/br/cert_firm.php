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
	

.up2 table, .up2 th, .up2  td {  border: 1px solid black;}

			#up table, #up th, #up  td { border: none !important;}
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
                        <h4 class="mt-4">Certificate of Registration of a Firm<a href="managebr.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>

				<div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4" style="background-color:#FFFF99;" id="GFG" >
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
								
								<center> <h4>ව්‍යාපාර නාම ආඥපනත (149 වැනි පරිච්ඡේදය)/ வியாபாரப் பெயர்கள் கட்டளைச் சட்டம் (அத் 149) / BUSINESS NAMES ORDINANCE (CAP.149)</h4>
								<!--<img src="images/br-qr.jpg" style="float:right;" >-->
									</center>
							
									 <table id="up" style="border:none !important;">
											 <tbody>
												 <tr>
													 <td width="25%">ම.ප.ස. ம.ப.ச. C.P.C</td>
													 <td width="50%"><center><h4>වෙළඳ සමාගමක් ලියාපදිංචි කිරීමේ සහතික පත්‍රය<br>வியாபாரத் தாபனத்தின் பதிவுச் சான்றுப் பத்திரம்<br>CERTIFICATE OF REGISTRATION OF A FIRM </h4></center></td>
													 <td style="font-size:13px;">සහතික පත්‍රයේ අංකය <br>சான்றுப்பத்திர இல<br>Certificate No. : <b><?php echo htmlentities($result->no_certificate);?></b> </td>
													 <td style="font-size:13px;">සමාගම බී <br>கொம்பனி B <br> Companies B  </td>
													 <td style="font-size:13px;">} 4/මපස</td>
												 </tr>
												 
												 </tbody></table>
							
								<p>ව්‍යාපාර නාම ආඥපනත (149 වැනි අධිකාරය) අනුව කරන ලද පහත සඳහන් ප්‍රකාශය <b><?php echo htmlentities($result->submit_date);?></b> වෙනිදා <b><?php echo htmlentities($result->district);?></b> පාලන දිස්ත්‍රික්කයේ ව්‍යාපාර නාම රෙජිස්ට්‍රාර් කාර්යාලයේදී අංක <b><?php echo htmlentities($result->no_certificate);?></b> යටතේ ලියාපදිංචි කරන ලද බව සහතික කරමි.</p>
								<p><b><?php echo htmlentities($result->submit_date);?></b> திகதியன்று  <b><?php echo htmlentities($result->no_certificate);?></b> இலக்கத்தின் கீழ் <b><?php echo htmlentities($result->district);?></b> நிர்லாகப் பெயர் பதிவாளர் அலுவலக்கத்தின் வியாபாரபவியாபாரப் பெயர்கள் கட்டளைச் சட்டம் (அத் 149) இன் ப பதிவுசெய்யப்படடுள்ளதென பின்வரும் அறிக்கை மூலம் நான் அத்தாட்சிப்படுத்தியதிறன்.</p>
								
								
								
								<p> I hereby certify that, the following declaration, made in pursuance of the Business Names Ordinance (cap. 149) was Registered in registrar of Business Names for the <b><?php echo htmlentities($result->district);?></b>  Administrative District under Number <b><?php echo htmlentities($result->no_certificate);?></b>  on this <b><?php echo htmlentities($result->submit_date);?></b>.</p>
								</div>
								<div id="GFG">
                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											 <div class="col-md-12">
											 <table class="up2" border="1" style="border-collapse:collapse">
											 <tbody>
											 <tr >
													 <td width="16%;"><label class="mb-1"><b>01. ව්‍යාපාර නාමය <br>வியாபாரப் பெயர்<br>(The Business Name) </b></label></td>
													 <td width="34%;" colspan="2">&nbsp;<?php echo htmlentities($result->b_name);?></td>
													 <td width="16%;"><label class=" mb-1"><b>03. ප්‍රධාන ව්‍යාපාර ස්ථානය <br>வியாபாரம் நடை பெதும் பிரதான இடம்<br>(The Principal place of the business) </b></label></td>
													 <td width="34%;" colspan="2">&nbsp;<?php echo htmlentities($result->place);?></td>
												 </tr>
												 <tr>
												 		<td rowspan="2"><label class=" mb-1"><b>02. ව්‍යාපාරයේ සාමාන්‍ය ස්වභාවය<br>வியாபாரத்தின் பொதுத் தன்மை<br>(The General Nature of the Business )</b></label></td>
														 <td rowspan="2" colspan="2">&nbsp;<?php echo htmlentities($result->b_nature);?></td>
														 <td><label class=" mb-1"><b>04. ව්‍යාපාරය 1918 නොවැම්බර් 7 වැනිදාට පසුව ආරම්භා කරන ලද්දේ නම් ආරම්භ කරන ලද දිනය<br>ஆம் ஆண்டு நவம்பர் மாதம் 7ந திகதிகளுக்குப் பிள் வியாபாரம் தோடங்கப்பட்டதாவின். 
அவ்வாறு தோடங்கப்பட்ட திகதி.<br>(If the business was Commenced after November 7, 1918, the date of the commencement of the business) </b></label></td>
														 <td colspan="2">&nbsp;<?php echo htmlentities($result->com_date);?> </td>
												
														 <tr>
															 <td><label class="mb-1"><b>05. අන්කිසි ව්‍යාපාර නාමයක් හෝ නාම හෝ ඇත්නම් ඒවා <br>குறித்த வியாபாரத்துக்கு வேறு  பெயர் அல்லது பெயர்கள் உண்டானால் அவை<br>(Any other Business Name or Names under which the Business is carried on) </b></label></td>
															 <td colspan="2">&nbsp;<?php echo htmlentities($result->other_bussiness_name);?></td>
														 </tr>
												 </tr>
												 <tr style="vertical-align: top; text-align: left;">
												 	<td><label class=" mb-1"><b>06. වෙළඳ සමාගමේ හවුල්කරුවකු වන සෑම පුද්ගලයෙකුම, දැන් පාවිච්චි කරන සම්පූර්ණ නාමය සහ වෙළඳ සමාගමේ හවුල්කරුවකු, සෑම බලමණ්ඩලයක්ම දැන් පාවිච්චි කරන ඒකාබද්ධ නාමය<br>வியபாரத்தா பனத்தின் பங்கநாரயுள்ள இவ்வொரு தனிப்பட்டவரின் இப்போதை யமுமுப் 
பெயரும் பங்கநாரயுள்ள இவ்வொரு கூட்டுத்தா பனத்தின் கூட்டுப் பெயரும்<br>(The Present Name (in full) of every individual who is, and the coperate Name of every coperation which is , a Partner in the firm)</b></label></td>
													<td ><label class=" mb-1"><b>07. වෙළඳ සමාගමේ හවුල්කරුවකු වන එක් එක් පුද්ගලයකුම පෙර වෙන කිසි නමක් පාවිච්චි කරන ලද නම් සම්පූර්ණ නම<br>வியபாரத்தா பனத்தின் தனிப்பட்ட பங்காளருக்கு முந்திய பெயர் எதுவும்உண்டானால் அம்முழுப் பெயர்.<br>(Any Former Names (in full) of every individual partner in the firm)</b></label></td>
													<td><label class=" mb-1"><b>08. වෙළඳ සමාගමේ එක් එක් හවුල්කරුවාගේ ජාතිකත්වය<br>வியபாரத்தாப னத்தின்லுள்ள ஒவ்வொரு தணிப்பட்டா பங்காளரின் சொந்தத்தேசம்<br>(The Nationality of the every individual partner in the firm)</b></label></td>
													<td><label class=" mb-1"><b>09. වෙළඳ සමාගමේ එකිනෙක හවුල්කරුවාගේ මුල් ජාතිකත්වය (එය පසුව වෙනස් වූයේ නම්)<br>வியபாரத்தாப னத்தின்லுள்ள ஒவ்வொரு தணிப்பட்ட வருக்கும்( தற்போது கோநடுள்ள சொந்தத்தேசம்)<br>(The Nationality of origin (if other than the present Nationality) of every individual partner in the firm)</b></label></td>
													<td ><label class=" mb-1"><b>10. වෙළඳ සමාගමේ හවුල්කරුවකු වන සෑම පුද්ගලයෙකුගේම පදිංචි ස්ථානය සහ සමාගමේ හවුල්කරුවකු වන සෑම බලමණ්ඩලයකම ලියාපදිංචි කරන ලද ප්‍රධාන කාර්යාලය හෝ කාර්යාලය<br>வியபாரத்தா பனத்தின் பங்காள ராயுள்ள தனிப்பட்டவர் ஒவ்வொ ருவாரி ன்வலுக்கமான வசிப்பிடமும் வியபாரத்தா பனத்தின்  பங்காள ராயுள்ள  ஒவ்வொரு கூட்டுத்தாபன த்தின்பதிவு செய்யப்பட்ட கந்தோர் அல்லது தலைமைக் கந்தோர்.<br>(The usual residence of every individual who is and the registered or principal office of every corporation which is, a partner in the firm)</b></label></td>
													<td><label class=" mb-1"><b>11. වෙළඳ සමාගමේ හවුල් කරුවකු වන සෑම පුද්ගලයකුටම වෙන ව්‍යාපාරික රක්ෂාවක් ඇත්නම් එය<br>வியபாரத்தா பனத்தின் தனிப்பட் ஒவ்வொரு பங்காளருக் கும் வெறு தொளூல் (எதுவும் உண்டானால்) அது<br>(The other Business Occupation (if any) of every individual partner in the firm)</b></label></td>
												 </tr>
												 <tr>
												 		<td>&nbsp;<?php echo htmlentities($result->co_names_firm);?></td>
														<td width="15%">&nbsp;<?php echo htmlentities($result->former_names_firm);?></td>
														<td>&nbsp;<?php echo htmlentities($result->partner_nationality_firm);?></td>
														<td>&nbsp;<?php echo htmlentities($result->origin_nationality_firm);?></td>
														<td width="15%">&nbsp;<?php echo htmlentities($result->resi_firm);?></td>
														<td >&nbsp;<?php echo htmlentities($result->other_busi_firm);?></td>
												 
												 
												 </tr>
	<!------>
												 
												  
												</tbody>
											 </table>
											 
                                            	</div>
                                            </div>
											<div class="form-row">
											<div class="col-md-12">
                                                  <div class="form-group">
												  <br> 
												  <p>Office of the Registrar of Business Names for the  Administrative District of <b><?php echo htmlentities($result->district);?></b> පාලන දිස්ත්‍රික්කයේ ව්‍යාපාර නාම ලියාපදිංචි කිරීමේ කාර්යාලය.</p></div></div></div>
												  
												
												<div>
																
											<table id="up" style="border:none !important;">
											 <tbody>
												 <tr  style="vertical-align: top; text-align: left;">
													 <td width="33%" style="font-size:13px;"><b><?php echo htmlentities($result->submit_date);?></b> වෙනිදා වන මේ දින <b><?php echo htmlentities($result->district);?></b> යේ දීය.<br><b><?php echo htmlentities($result->submit_date);?></b>  திகதியிடப்பட்டது.<br>Date at <b><?php echo htmlentities($result->submit_date);?></b></td>
													 
													 <td width="35%" style="font-size:13px;">பரிபாலன பகுதி வியாபரப் பதிவாளர் காந்தோர் <br> Registrar of Business Names for the Administrative District of <b>......<?php echo htmlentities($result->district);?>......  </b></td>
													 
													 <td style="font-size:13px;"><b>{</b> පාලන දිස්ත්‍රක්කයේ ව්‍යාපාර නාම ලියාපදිංචි කිරීමේ රෙජිස්ට්‍රාර් <br> பரிபாலன பகுதி வியாபரப் பெயர் பதிவாளர்</td>
												 </tr>
												 
												 </tbody></table>										
											
											</div>
											<?php }}?>
										</form></div>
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
            a.document.write('<body>');
			            a.document.write(divContents)
			a.document.write('<br><hr><p>සැ.යු. :ඉහත සඳහන් විස්තර සම්බන්ධයෙන් කිසියම් වෙනස් වීමක් සිදුවුවහොත් ඒ බව දින 14 ක් ඇතුළත දැනුම් දිය යුතුය. මෙය පැහැර හැරීම ප්‍රමාද වූ එක් දිනකට රුපියල් 100.00 බැගින් වේ.<br>முக்கிய குறிப்பு : மேற்கூறிய விவரங்களில் மாற்றம் ஏற்பட்டால் 14 நாட்களுக்குள் அரிவிக்கப்பட வேண்டும். தாமதப்படுத்தும் நாட்களுக்கு அபராதாம் 100.00 ருபா ஆகும். <br> N.B. : Any changes in the above particulars must be notified with 14 days, the penalty for difficult is Rs.100.00 below. </p>');
			a.document.write('');; 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
		
    </body>
</html>
<?php //} ?> 