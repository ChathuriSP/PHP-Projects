<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$sql_dir=0;
$error="";
$msg="";
//$rep_status="";
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['add']))
{
$eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT * from  tblemployees where NIC=:eidemp";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp->bindParam(':eidemp',$eidemp,PDO::PARAM_STR);
$queryemp->execute();
$resultsemp=$queryemp->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryemp->rowCount() > 0)
{
foreach($resultsemp as $resultemp)
{               
            $EmpName=$resultemp->FirstName;
            $EmpID=$resultemp->EmpId;
            //$EmpDep=$resultemp->Department;
 }}
    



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
        <title>WMS - Employee</title>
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
                        <h4 class="mt-4">සේවක විස්තරය</h4>
						<a class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" onClick="history.back()" >Back</a></h4>
	<!---->					
		                     <div class="row">
			 <div class="card-body">
				   
				    <!--<button type="button" style=" background-color: #6567C9; border: none;  height:30px;" class="btn btn-primary btn-sm"><a href="rep_employee_issued_details.php" style=" color:#FFFFFF;">Employee Inventory Details </a></button>-->
				
                        </div>           </div>
	<!---->					
				<div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4" style="background-color:#FFFF99;" id="GFG">
                            <div class="card-body">
<?php 
$EmpId=intval($_GET['EmpId']);
$sql = "SELECT * from tblemployees WHERE EmpId=:EmpId";
$query = $dbh -> prepare($sql);
$query-> bindParam(':EmpId',$EmpId, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{  

  ?> 

                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											 <div class="col-md-12">
											 <table>
											 <tbody>
												 <tr>
													 <td width="50%;"><label class=" mb-1" for="EmpId"><b>අනුක්‍රමික අංකය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->EmpId);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="NIC"><b>ජාතික හැඳුනුම්පත් අංකය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->NIC);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="designation"><b>මෙම පාසලේ පූර්ණකාලීන ලෙස දරණ තනතුර </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->designation);?></td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="InitialName"><b>මුලකුරු සමඟ නම </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->level);?>&nbsp;<?php echo htmlentities($result->InitialName);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="FirstName"><b>සම්පූර්ණ නම</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->FirstName);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="type_of_appoinment"><b>මෙම පාසලේ පත්වීම් ස්වභාවය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->type_of_appoinment);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Dob"><b>උපන්දිනය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->Dob);?> </td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="EmailId"><b>ඊ-මේල් ලිපිනය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->EmailId);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="supervise"><b>අධීක්ෂණ නිලධාරී </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->supervise);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Gender"><b>ස්ත්‍රී/ පුරුෂ භාවය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->Gender);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="ethnic_group"><b>ජන වර්ගය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->ethnic_group);?> </td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="religion"><b>ආගම</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->religion);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="marital_status"><b>විවාහක තත්වය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->marital_status);?></td>
												 </tr>
												 
												 <tr>
													 <td><label class=" mb-1" for="edu_q"><b>අධ්‍යාපන සුදුසුකම්</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->edu_q);?> </td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="prof_q"><b>වෘත්තීය සුදුසුකම්</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->prof_q);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="date_attached"><b>මෙම පාසලට පත්වූ / අනුයුක්ත කළ දිනය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->date_attached);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="service"><b>පත්වීම් වර්ගීකරණය අනුව අයත්වන සේවය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->service);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="grade"><b>වර්තමාන තනතුර අයත් වන ශ්‍රේණිය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->grade);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="DateofAppointment"><b>වර්තමාන සේවයට මුල්වරට පත්වූ දිනය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->DateofAppointment);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="language"><b>වර්තමාන සේවයට පත්වූ භාෂා මාධ්‍යය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->language);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="classi_appo_sub"><b>විෂය අනුව පත්වීම් වර්ගීකරණය(ගුරුවරුන් සඳහා පමණි )</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->classi_appo_sub);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Department"><b>අංශය</b></label></td>
													    <?php 
                                                     $Department=$result->Department;
                                                     $sqlro = "SELECT * from tbldepartments where DepartmentCode=:Department";
                                                     $queryro = $dbh -> prepare($sqlro);
                                                     $queryro->bindParam(':Department',$Department,PDO::PARAM_STR);
                                                     $queryro->execute();
                                                    $resultsro=$queryro->fetchAll(PDO::FETCH_OBJ);
													if($queryro->rowCount() > 0)
													{
                                                    foreach($resultsro as $resulttro)
                                                    {
                                                     
                                                   
                                                     ?>
													 
													 
													 <td><b>:</b>&nbsp;<?php echo htmlentities($resulttro->DepartmentName);?></td><?php }} ?>
												 </tr>
												 <tr>
													 <td><label><b><i><u>වැඩිම කාලයක් </u></i></b></label></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="work_prograss_1"><b>නිරත වන කාර්යය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->work_prograss_1);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="section_1"><b>උගන්වන විෂය අයත් අංශය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->section_1);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="subject_1"><b>උගන්වන විෂය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->subject_1);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="sub_lang_1"><b>උගන්වන විෂය ඉගැන්වීම් කරන භාෂා මාධ්‍ය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->sub_lang_1);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="period_week_1"><b>උගන්වන විෂය ඉගැන්වීමේ යෙදෙන කාලපරිච්ඡේද ගණන (සතියක)</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->period_week_1);?></td>
												 </tr>
												 <tr>
													 <td><label><b><i><u>දෙවනුවට වැඩිම කාලයක් </u></i></b></label></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="work_prograss_2"><b>නිරත වන කාර්යය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->work_prograss_2);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="section_2"><b>උගන්වන විෂය අයත් අංශය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->section_2);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="subject_2"><b>උගන්වන විෂය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->subject_2);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="sub_lang_2"><b>උගන්වන විෂය ඉගැන්වීම් කරන භාෂා මාධ්‍ය </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->sub_lang_2);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="period_week_2"><b>උගන්වන විෂය ඉගැන්වීමේ යෙදෙන කාලපරිච්ඡේද ගණන (සතියක)</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->period_week_2);?></td>
												 </tr>
												 <tr>
													 <td><label><b><i><u>මෙම වර්ෂයේදී ලබාගත් නිවාඩු සංඛ්‍යාව</u></i></b></label></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="casual_leave"><b>අනියම් නිවාඩු</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->casual_leave);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="vacation_leave"><b>විවේක  නිවාඩු</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->vacation_leave);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="study_leave"><b>අධ්‍යයන  නිවාඩු</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->study_leave);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="meternity_leave"><b>ප්‍රසූත  නිවාඩු</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->meternity_leave);?></td>
												 </tr>

												 <tr>
													 <td><label class=" mb-1" for="other_leave"><b>වෙනත්  නිවාඩු</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->other_leave);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Phonenumber"><b>දුරකථන අංකය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->Phonenumber);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="Address"><b>ලිපිනය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->Address);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="city"><b>නගරය</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->city);?></td>
												 </tr>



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
							
                    </div></div>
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
            a.document.write('<body ><center><h2>ශ්‍රී සංඝමිත්තා බාලිකා ජාතික පාසල,  මාතලේ</h2> <h3><u>සේවක විස්තරය</u></h3></center><br> <br>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
		
		
    </body>
</html>
<?php } ?> 