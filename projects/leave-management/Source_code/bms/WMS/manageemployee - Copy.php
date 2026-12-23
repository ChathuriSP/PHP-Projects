<?php
session_start();
error_reporting(0);

include('includes/config.php');
include('includes/connectiondb.php');
$error="";
$msg="";
mysqli_set_charset($conn,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
      date_default_timezone_set('Asia/Colombo');
if(isset($_POST['addEMP']))
{
  
//include('includes/connectiondb.php'); 
    
$EmpId=$_POST['EmpId'];
$nicType=$_POST['nicType']; 
$NIC=$_POST['NIC']; 
$designation=$_POST['designation']; 
$level=$_POST['level'];
$InitialName=$_POST['InitialName'];
$FirstName=$_POST['FirstName'];
$type_of_appoinment=$_POST['type_of_appoinment'];
$EmailId=$_POST['EmailId']; 
$Dob=$_POST['Dob'];  
$roleId=$_POST['roleId']; 
$supervise=$_POST['supervise']; 
$Gender=$_POST['Gender']; 
$ethnic_group=$_POST['ethnic_group']; 
$religion=$_POST['religion']; 
$marital_status=$_POST['marital_status']; 
$edu_q=$_POST['edu_q'];
$prof_q=$_POST['prof_q']; 
$date_attached=$_POST['date_attached']; 
$service=$_POST['service']; 
$grade=$_POST['grade']; 
$DateofAppointment=$_POST['DateofAppointment']; 
$language=$_POST['language']; 
$classi_appo_sub=$_POST['classi_appo_sub']; 
$work_prograss_1=$_POST['work_prograss_1']; 
$section_1=$_POST['section_1']; 
$subject_1=$_POST['subject_1'];
$sub_lang_1=$_POST['sub_lang_1']; 
$period_week_1=$_POST['period_week_1']; 
$work_prograss_2=$_POST['work_prograss_2']; 
$section_2=$_POST['section_2']; 
$subject_2=$_POST['subject_2']; 
$sub_lang_2=$_POST['sub_lang_2']; 
$period_week_2=$_POST['period_week_2']; 
$casual_leave=$_POST['casual_leave']; 
$vacation_leave=$_POST['vacation_leave'];  
$study_leave=$_POST['study_leave']; 
$meternity_leave=$_POST['meternity_leave'];  
$other_leave=$_POST['other_leave']; 
$Phonenumber=$_POST['Phonenumber'];  
$Address=$_POST['Address']; 
$city=$_POST['city']; 
$Department=$_POST['Department']; 
$Password=md5($_POST['Password']);  


$sqlADDEMP=mysqli_query($conn,"INSERT INTO tblemployees(EmpId,nicType,NIC,designation,level,InitialName,FirstName,type_of_appoinment,EmailId,Dob,roleId,supervise,Gender,ethnic_group,religion,marital_status,edu_q,prof_q,date_attached,service,grade,DateofAppointment,language,classi_appo_sub,work_prograss_1,section_1,subject_1,sub_lang_1,period_week_1,work_prograss_2,section_2,subject_2,sub_lang_2,period_week_2,casual_leave,vacation_leave,study_leave,meternity_leave,other_leave,Phonenumber,Address,city,Department) VALUES('$EmpId','$nicType','$NIC','$designation','$level','$InitialName','$FirstName','$type_of_appoinment','$EmailId','$Dob','$roleId','$supervise','$Gender','$ethnic_group','$religion','$marital_status','$edu_q','$prof_q','$date_attached','$service','$grade','$DateofAppointment','$language','$classi_appo_sub','$work_prograss_1','$section_1','$subject_1','$sub_lang_1','$period_week_1','$work_prograss_2','$section_2','$subject_2','$sub_lang_2','$period_week_2','$casual_leave','$vacation_leave','$study_leave','$meternity_leave','$other_leave','$Phonenumber','$Address','$city','$Department')");
     
    
  
if($sqlADDEMP)
{
      
        $sqlloginch=mysqli_query($conn,"SELECT * FROM login where EmpId='$EmpId'");
    $selrow=mysqli_num_rows($sqlloginch);
    if($selrow>0){
        $sqllogin=mysqli_query($conn,"UPDATE login SET userName='$NIC',Password=md5('$NIC'),confirm_pw=md5('$NIC'),roleId='$roleId' where EmpId='$EmpId'");
     
    }
    else{
        $sqllogin=mysqli_query($conn,"INSERT INTO login(EmpId,userName,Password,confirm_pw,roleId) VALUES('$EmpId','$NIC',md5('$NIC'),md5('$NIC'),'$roleId')");
    } 

    
  
     $arraychk=Array();

         $count=0;
		foreach($_POST['permission'] as $check)
		{
			$arraychk[$count]=$check;
			$count++;
		}  
                   $ch=0;
                 for($i=0; $i<count($arraychk);$i++){
                     
                     $sqlsearch=mysqli_query($conn,"SELECT * FROM tblpermissionmodule WHERE id='$arraychk[$i]'");
                   $searchRow=mysqli_fetch_assoc($sqlsearch);
                     $perModule=$searchRow['perModule'];
                     $permID=$searchRow['perId'];
                     
                     $sqlper=mysqli_query($conn,"INSERT INTO tblpermission(NIC,perRoleId,perModule,perId) VALUES('$NIC','$roleId','$perModule','$permID')");
                     
                 }
$msg="සේවක වාර්තාව සාර්ථකව එකතු කරන ලදී";
}
else 
{
$error="කරුණාකර නැවත උත්සාහ කරන්න";
}
    header('Location: manageemployee.php');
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
        <title>WMS - Employees</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>
        

	<script type="text/javascript">
        $(document).ready(function() {
	$('#example').DataTable();
} );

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
    <?php
         include('includes/header.php');
    ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
            <?php
         
        include('includes/sidebar.php');
    ?>    
                
            </div>
            <div id="layoutSidenav_content">
                           <main>
                    <div class="container-fluid">
                           <h4 class="mt-4 ">සේවක කළමනාකරණය</h4>
                        <div class="bs-example">
                           
                        <button class="btn btn-sm btn-success" onClick="ADDEMP();" >+ නව සේවකයෙකු එකතු කරන්න</button>
                                     </div>
    <!--------------------------------------------/employeee Add---------------------->                     
               <?php 
$eid=$_SESSION['alogin'];
$sqlemp = "SELECT * from tblemployees where NIC=:eid";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp -> bindParam(':eid',$eid, PDO::PARAM_STR);
$queryemp->execute();
$resultsemp=$queryemp->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryemp->rowCount() > 0)
{
    foreach($resultsemp as $resultemp){
        $depEMP=$resultemp->Department;
        $date=$resultemp->Dob;
        $date=date("Y-m-d",strtotime($date));
    }}
    
    ?>                 
                        <div class="card mb-4"  id="addEMPLOYEE" style="display: none; background-color: #ffc1075c;" >
                            <div class="col-lg-12">
                              <div class="card-body">
                                  
     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <form id="needs-validation" method="post" name="addemp" enctype = "multipart/form-data">
                                        
                                            <div class="form-row">
                                                
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="validationCustom01">අනුක්‍රමික අංකය (unique)</label>
                                                        <input class="form-control " name="EmpId" id="validationCustom01"  type="text" required>
                                                        <div class="invalid-feedback">
                                                           Please provide Employee ID
                                                          </div>
                                                    </div>
                                                </div>  
												<div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="nicType">ජා.හැ. වර්ගය</label>
                                                    <select  class="form-control" id="nicType" name="nicType" autocomplete="off">
                                                        <option value="0"></option>
														<option value="නව">නව</option>
														<option value="පැරණි">පැරණි</option>
                                                     </select>
                                                    </div>
                                                </div>
											 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="NIC">ජාතික හැඳුනුම්පත් අංකය</label>
                                                        <input class="form-control" name="NIC" id="NIC" type="text" required >
                                                    </div>
                                                     <div id="msg">
                                                     </div>
                                                </div>
												<div class="col-md-5">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="designation">මෙම පාසලේ පූර්ණකාලීන ලෙස දරණ තනතුර</label>
                                                    <select  class="form-control" id="designation" name="designation" autocomplete="off" required>
                                                        <option value="0"></option>
														<option value="විදුහල්පති">විදුහල්පති</option>
														<option value="වැඩබලන විදුහල්පති">වැඩබලන විදුහල්පති</option>
														<option value="නියෝජ්‍ය විදුහල්පති">නියෝජ්‍ය විදුහල්පති</option>
														<option value="වැඩබලන නියෝජ්‍ය විදුහල්පති">වැඩබලන නියෝජ්‍ය විදුහල්පති</option>
														<option value="සහකාර විදුහල්පති">සහකාර විදුහල්පති</option>
														<option value="වැඩබලන සහකාර විදුහල්පති">වැඩබලන සහකාර විදුහල්පති</option>
														<option value="අංශ ප්‍රධාන">අංශ ප්‍රධාන</option>
														<option value="ගුරුවරයා">ගුරුවරයා</option>
														<option value="අනධ්‍යන කාර්යමණ්ඩල">අනධ්‍යන කාර්යමණ්ඩල</option>
                                                     </select>
                                                        
                                                    </div>
                                                </div> 
												</div>
												
											<div class="form-row">
												<div class="col-md-1">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="level">තරාතිරම</label>
                                                    <select  class="form-control" id="level" name="level" autocomplete="off">
                                                        <option value="0"></option>
														<option value="Rev">Rev.</option>
														<option value="Mr">Mr.</option>
														<option value="Mrs">Mrs.</option>
														<option value="Ms">Ms.</option>                                                        
                                                     </select>
                                                    </div>
                                                </div>
                                                 <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="InitialName">මුලකුරු සමඟ නම</label>
                                                    
                                                        <input class="form-control" id="InitialName" name="InitialName"type="text" required>
                                                    </div>
                                                </div>
 
												<div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="FirstName">සම්පූර්ණ නම</label>
                                                    
                                                        <input class="form-control" id="FirstName" name="FirstName"type="text" required>
                                                    </div>
                                                </div> 
                                             </div>
											 <div class="form-row">
												 <div class="col-md-9">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="type_of_appoinment">මෙම පාසලේ පත්වීම් ස්වභාවය</label>
                                                     <select  class="form-control" id="type_of_appoinment" name="type_of_appoinment" autocomplete="off" required>
                                                        <option value="0"></option>
														<option value="මෙම පාසලින් වැටුප් ලබන හා පාසලේ පූර්ණකාලීනව සේවය කරන">මෙම පාසලින් වැටුප් ලබන හා පාසලේ පූර්ණකාලීනව සේවය කරන</option>
														<option value="මෙම පාසලින් වැටුප් ලබන හා පාසලකට/ආයතනයකට/කාර්යාලයකට/සේවයකට අර්ධකාලීනව නිදහස් කර ඇති">මෙම පාසලින් වැටුප් ලබන හා පාසලකට/ආයතනයකට/කාර්යාලයකට/සේවයකට අර්ධකාලීනව නිදහස් කර ඇති</option>
														<option value="පාසලකට/ආයතනයකට/කාර්යාලයකට/සේවයකට පූර්ණකාලීනව නිදහස් කර ඇති">පාසලකට/ආයතනයකට/කාර්යාලයකට/සේවයකට පූර්ණකාලීනව නිදහස් කර ඇති</option>
														<option value="වෙනත් පාසලකින් වැටුප් ලබා මෙම පාසලේ පූර්ණකාලීනව සේවය කරන">වෙනත් පාසලකින් වැටුප් ලබා මෙම පාසලේ පූර්ණකාලීනව සේවය කරන</option>
														<option value="රජයෙන් වැටුප් ලබන කොන්ත්‍රාත් පදනම මත සේවයට බඳවා ගත්">රජයෙන් වැටුප් ලබන කොන්ත්‍රාත් පදනම මත සේවයට බඳවා ගත්</option>
														<option value="පහසුකම් ගාස්තු/ වෙනත් මාර්ග වලින් දීමනා ලබන">පහසුකම් ගාස්තු/ වෙනත් මාර්ග වලින් දීමනා ලබන</option>      
														<option value="වෙනත් රාජ්‍ය ආයතනවලින් පත්කළ (පොලිස් උප සේවය,සමෘද්ධි,මහවැලි, හා දක්ෂිණ ලංකා සංවර්ධන අධිකාරිය වැනි)">වෙනත් රාජ්‍ය ආයතනවලින් පත්කළ (පොලිස් උප සේවය,සමෘද්ධි,මහවැලි, හා දක්ෂිණ ලංකා සංවර්ධන අධිකාරිය වැනි)</option>                                                   
                                                     </select>
                                                        
                                                    </div>
                                                </div> 
												<div class="col-md-3">
                                                    <div class="form-group"><label class="small mb-1" for="Dob">උපන්දිනය</label>
                                                        <input class="form-control" id="Dob" name="Dob" type="date" />
														</div>
                                                </div>
                                            </div>
												

												
                                            <div class="form-row">
                                                 
                                                 <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="EmailId">ඊ-මේල් ලිපිනය</label>
                                                    
                                                        <input class="form-control" name="EmailId" type="email" id="EmailId" onBlur="checkAvailabilityEmailid()" autocomplete="off" >
                                                    </div>
                                                </div>
                                                 
                                                    
															 <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="roleId">Role</label>
                                                      
                                                    <select  class="form-control" id="roleId" name="roleId" autocomplete="off" onChange="hideId()" required>
                                                        <option value="0">Role</option>
                                                        <?php $sql = "SELECT * from tblrole";
                                                        $query = $dbh -> prepare($sql);
                                                        $query->execute();
                                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($query->rowCount() > 0)
                                                        {
                                                        foreach($results as $result)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($result->roleId);?>"><?php echo htmlentities($result->roleDesc);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div> 
													 
                                                 <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="supervise">අධීක්ෂණ නිලධාරී</label>
                                                      
                                                    <select  class="form-control" id="supervise" name="supervise" autocomplete="off" >
                                                        <option value="අධීක්ෂණ නිලධාරී">අධීක්ෂණ නිලධාරී</option>
                                                        <?php $sqlsu = "SELECT * from tblemployees WHERE roleId<7 || roleId=12";
                                                        $querysu = $dbh -> prepare($sqlsu);
                                                        $querysu->execute();
                                                        $resultssu=$querysu->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($querysu->rowCount() > 0)
                                                        {
                                                        foreach($resultssu as $resultsu)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($resultsu->EmpId);?>"><?php echo htmlentities($resultsu->FirstName);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div> 
												
                                                  
                                            </div>
											
   <!--------------Permissions----------------------------------->                                        
                                            <div class="form-row" id="PERDISPLAY1" style="display: none">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        
                                                        <label class="small mb-1" for="permission"> Permissions</label>
                                                        <input type="checkbox" name="permission[]" id="c_1" value="1">
                                                        <label  for="c_1">Leave Approval</label> 
                                                       
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="form-row" id="PERDISPLAY2" style="display: none">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        
                                                        <label class="small mb-1" for="permission"> Permissions</label>
                                                        <input type="checkbox" name="permission[]" id="c_5" value="5">
                                                        <label  for="c_5">Leave System Operator</label> 
                                                       
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="form-row" id="PERDISPLAY3" style="display: none">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        
                                                        <label class="small mb-1" for="permission"> Permissions</label>
                                                        <input type="checkbox" name="permission[]" id="c_2" value="2">
                                                        <label  for="c_2">Store Management System Operator</label>  
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-row" id="PERDISPLAY4" style="display: none">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="permission"> Permissions</label>
                                                        
                                                        <input type="checkbox" name="permission[]" id="c_4" value="4">
                                                        <label  for="c_4">Store Items Request</label>  
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            

   <!--------------/Permissions----------------------------------->                                          
                                            <div class="form-row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Gender">ස්ත්‍රී/ පුරුෂ භාවය</label>
                                                        
                                                        <select class="form-control" name="Gender" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="Male">පුරුෂ</option>
                                                        <option value="Female">ස්ත්‍රී</option>
                                                        </select>
                                                    </div>
                                                </div>	
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="ethnic_group">ජන වර්ගය</label>
                                                        
                                                        <select class="form-control" name="ethnic_group" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="සිංහල">සිංහල</option>
                                                        <option value="ශ්‍රී ලංකා දෙමළ">ශ්‍රී ලංකා දෙමළ</option>
                                                        <option value="ඉන්දියානු දෙමළ">ඉන්දියානු දෙමළ</option>                                          
                                                        <option value="ශ්‍රී ලංකා මුස්ලිම්">ශ්‍රී ලංකා මුස්ලිම්</option>
                                                        <option value="වෙනත්">වෙනත්</option>
                                                        </select>
                                                    </div>
                                                </div>	
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="religion">ආගම</label>
                                                        
                                                        <select class="form-control" name="religion" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="බෞද්ධ">බෞද්ධ</option>
                                                        <option value="හින්දු">හින්දු</option>
                                                        <option value="ඉස්ලාම්">ඉස්ලාම්</option>                                          
                                                        <option value="කතෝලික">කතෝලික</option>
                                                        <option value="ක්‍රිස්තියානි">ක්‍රිස්තියානි</option>
                                                        <option value="වෙනත්">වෙනත්</option>
                                                        </select>
                                                    </div>
                                                </div>	
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="marital_status">විවාහක තත්වය</label>
                                                        
                                                        <select class="form-control" name="marital_status" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="විවාහක">විවාහක</option>
                                                        <option value="අවිවාහක">අවිවාහක</option>                                          
                                                        <option value="වැන්දඹු">වැන්දඹු</option>
                                                        <option value="වෙනත්">වෙනත්</option>
														
                                                        </select>
                                                    </div>
                                                </div>	
																						
											</div>
											
											<div class="form-row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="edu_q">අධ්‍යාපන සුදුසුකම්</label>
                                                        
                                                        <select class="form-control" name="edu_q" autocomplete="off">
                                                        <option value=""></option>
                                                        <option value="අ.පො.ස (සා.පෙළ.)ට අඩු">අ.පො.ස (සා.පෙළ.)ට අඩු</option>                                          
                                                        <option value="අ.පො.ස (සා.පෙළ.)/හෝ සමාන (O/L)">අ.පො.ස (සා.පෙළ.)/හෝ සමාන (O/L)</option>
                                                        <option value="අ.පො.ස (උ.පෙළ.)/හෝ සමාන (A/L)">අ.පො.ස (උ.පෙළ.)/හෝ සමාන (A/L)</option>
                                                        <option value="උපාධි හා ඊට සමාන (BA/BSc/BEd)">උපාධි හා ඊට සමාන (BA/BSc/BEd)</option>
                                                        <option value="ශාස්ත්‍රපති හා ඊට සමාන්තර (MA/MSc/MEd)">ශාස්ත්‍රපති හා ඊට සමාන්තර (MA/MSc/MEd)</option>
                                                        <option value="දර්ශනපති හා ඊට සමාන්තර (MPhil.)">දර්ශනපති හා ඊට සමාන්තර (MPhil.)</option>
                                                        <option value="දර්ශනශූරී උපාධි හා ඊට සමාන්තර (Ph.D)">දර්ශනශූරී උපාධි හා ඊට සමාන්තර (Ph.D)</option>
                                                        </select>
                                                    </div>
                                                </div>	
                                                <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="prof_q">වෘත්තීය සුදුසුකම්</label>
                                                        
                                                        <select class="form-control" name="prof_q" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="දර්ශනශූරී - අධ්‍යාපනය පිළිබඳ (Ph.D.Ed)">දර්ශනශූරී - අධ්‍යාපනය පිළිබඳ (Ph.D.Ed)</option>
                                                        <option value="දර්ශනපති - අධ්‍යාපනය පිළිබඳ (MPhil.Ed)">දර්ශනපති - අධ්‍යාපනය පිළිබඳ (MPhil.Ed)</option>
                                                        <option value="අධ්‍යාපනපති උපාධි (M.Ed)">අධ්‍යාපනපති උපාධි (M.Ed)</option>                                          
                                                        <option value="අධ්‍යාපනය පිළිබඳ ශාස්ත්‍රපති උපාධිය (MA in Ed.)">අධ්‍යාපනය පිළිබඳ ශාස්ත්‍රපති උපාධිය (MA in Ed.)</option>
                                                        <option value="පශ්චාත් උපාධි අධ්‍යාපන ඩිප්ලොමා (Dip.in Ed)">පශ්චාත් උපාධි අධ්‍යාපන ඩිප්ලොමා (Dip.in Ed)</option>
                                                        <option value="අධ්‍යාපන කළමනාකරණය පිළිබඳ විද්‍යාපති">අධ්‍යාපන කළමනාකරණය පිළිබඳ විද්‍යාපති</option>
                                                        <option value="අධ්‍යාපන කළමනාකරණය පිළිබඳ  පශ්චාත් උපාධි ඩිප්ලොමා">අධ්‍යාපන කළමනාකරණය පිළිබඳ  පශ්චාත් උපාධි ඩිප්ලොමා</option>
														<option value="දෙවන භාෂාවක් ලෙස ඉංග්‍රීසි ඉගැන්වීමේ ඩිප්ලෝමා">දෙවන භාෂාවක් ලෙස ඉංග්‍රීසි ඉගැන්වීමේ ඩිප්ලෝමා</option>
                                                        <option value="ගුරු පුස්තකාලයාධිපති ඩිප්ලෝමා පාඨමාලාව">ගුරු පුස්තකාලයාධිපති ඩිප්ලෝමා පාඨමාලාව</option>
                                                        <option value="ගුරු පුස්තකාලයාධිපති සහතික පත්‍ර පාඨමාලාව">ගුරු පුස්තකාලයාධිපති සහතික පත්‍ර පාඨමාලාව</option>
														<option value="ගුරු පුස්තකාල විද්‍යා පශ්චාත් උපාධි ඩි. පාඨමාලාව">ගුරු පුස්තකාල විද්‍යා පශ්චාත් උපාධි ඩි. පාඨමාලාව</option>
														<option value="ගුරු පුස්තකාලයාධිපති විද්‍යාපති උපාධිය">ගුරු පුස්තකාලයාධිපති විද්‍යාපති උපාධිය</option>
														<option value="කෘෂි අධ්‍යාපනය පිළිබඳ ඩිප්ලෝමාව">කෘෂි අධ්‍යාපනය පිළිබඳ ඩිප්ලෝමාව</option>                                                        <option value="ගුරු පුහුණු සහතිකය-ආයතනික">ගුරු පුහුණු සහතිකය-ආයතනික</option>                                          
                                                        <option value="ගුරු පුහුණු සහතිකය-දුරස්ථ">ගුරු පුහුණු සහතිකය-දුරස්ථ</option>                                          
                                                        <option value="ජාතික ශික්ෂණ විද්‍යා ඩිප්ලෝමාව">ජාතික ශික්ෂණ විද්‍යා ඩිප්ලෝමාව</option>                                        
                                                        <option value="තාක්ෂණ ඩිප්ලෝමාව">තාක්ෂණ ඩිප්ලෝමාව</option>                                          
                                                        <option value="උසස් තාක්ෂණ ඩිප්ලෝමාව(HND)">උසස් තාක්ෂණ ඩිප්ලෝමාව(HND)</option>                                          
                                                        <option value="වෘත්තීය පුදුසුකම් ලබා නොමැති">වෘත්තීය පුදුසුකම් ලබා නොමැති</option>                                          
                                                        </select>
                                                    </div>
                                                </div>	
                                                   <div class="col-md-3">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="date_attached">මෙම පාසලට පත්වූ / අනුයුක්ත කළ දිනය</label>
                                                  
                                                        <input id="date_attached" name="date_attached" type="date" class="form-control" autocomplete="off" >
                                                    </div>
                                                </div>
                                            </div>
											<div class="form-row">											
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="service">පත්වීම් වර්ගීකරණය අනුව අයත්වන සේවය</label>
                                                   			 <input class="form-control" name="service" id="service" type="text"  >
                                                    </div>
                                                </div>
											</div>
											<div class="form-row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="grade">වර්තමාන තනතුර අයත් වන ශ්‍රේණිය</label>
                                                        
                                                        <select class="form-control" name="grade" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="ශ්‍රී ලංකා අධ්‍යාපන ප.සේ I (SLEAS I)">ශ්‍රී ලංකා අධ්‍යාපන ප.සේ I (SLEAS I)</option>
                                                        <option value="ශ්‍රී ලංකා අධ්‍යාපන ප.සේ II (SLEAS II)">ශ්‍රී ලංකා අධ්‍යාපන ප.සේ II (SLEAS II)</option>
                                                        <option value="ශ්‍රී ලංකා අධ්‍යාපන ප.සේ III (SLEAS III)">ශ්‍රී ලංකා අධ්‍යාපන ප.සේ III (SLEAS III)</option>
                                                        <option value="ශ්‍රී ලංකා විදුහල්පති සේ. 1 (SLPS 1)">ශ්‍රී ලංකා විදුහල්පති සේ. 1 (SLPS 1)</option>
                                                        <option value="ශ්‍රී ලංකා විදුහල්පති සේ. 2 (SLPS 2)">ශ්‍රී ලංකා විදුහල්පති සේ. 2 (SLPS 2)</option>
                                                        <option value="ශ්‍රී ලංකා විදුහල්පති සේ. 3 (SLPS 3)">ශ්‍රී ලංකා විදුහල්පති සේ. 3 (SLPS 3)</option>
                                                        <option value="ශ්‍රී ලංකා ගුරු සේ. I"> ශ්‍රී ලංකා ගුරු සේ. I</option>
                                                        <option value="ශ්‍රී ලංකා ගුරු සේ. 2-I">ශ්‍රී ලංකා ගුරු සේ. 2-I</option>
                                                        <option value="ශ්‍රී ලංකා ගුරු සේ. 3-I(අ)">ශ්‍රී ලංකා ගුරු සේ. 3-I(අ)</option>
                                                        <option value="ශ්‍රී ලංකා ගුරු සේ. 3-I(ආ)">ශ්‍රී ලංකා ගුරු සේ. 3-I(ආ)</option>
                                                        <option value="ශ්‍රී ලංකා ගුරු සේ. 3-I(ඇ)">ශ්‍රී ලංකා ගුරු සේ. 3-I(ඇ)</option>
                                                        <option value="ශ්‍රී ලංකා ගුරු සේ. 3-II">ශ්‍රී ලංකා ගුරු සේ. 3-II</option>
                                                        <option value="ශ්‍රී ලංකා ගුරු සේවයට අන්තර්ග්‍රහණය කර නොමැති">ශ්‍රී ලංකා ගුරු සේවයට අන්තර්ග්‍රහණය කර නොමැති</option>
                                                        </select>
                                                    </div>
                                                </div>	
                                                      <div class="col-md-3">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="DateofAppointment">වර්තමාන සේවයට මුල්වරට පත්වූ දිනය</label>
                                                  
                                                        <input id="DateofAppointment" name="DateofAppointment" type="date" class="form-control" autocomplete="off" >
                                                    </div>
                                                </div>
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="language">වර්තමාන සේවයට පත්වූ භාෂා මාධ්‍යය</label>
                                                        <select class="form-control" name="language" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="සිංහල මාධ්‍යය">සිංහල මාධ්‍යය</option>    
                                                        <option value="දෙමළ මාධ්‍යය">දෙමළ මාධ්‍යය</option>                                          
                                                        <option value="ඉංග්‍රීසි මාධ්‍යය">ඉංග්‍රීසි මාධ්‍යය</option>                                          
                                                        </select>
                                                    </div>
                                                </div>
											</div>
											<div class="form-row">											
                                                 <div class="col-md-9">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="classi_appo_sub">විෂය අනුව පත්වීම් වර්ගීකරණය(ගුරුවරුන් සඳහා පමණි )</label>
                                                   			 <input class="form-control" name="classi_appo_sub" id="classi_appo_sub" type="text"  >
                                                    </div>
                                                </div>
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Department">අංශය</label>
                                                    <select  class="form-control" id="Department" name="Department" autocomplete="off" required >
                                                        <option value=""></option>
                                                        <?php $sql = "SELECT * from tbldepartments";
                                                        $query = $dbh -> prepare($sql);
                                                        $query->execute();
                                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($query->rowCount() > 0)
                                                        {
                                                        foreach($results as $result)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($result->DepartmentCode);?>"><?php echo htmlentities($result->DepartmentName);?></option>
                                                        <?php }} ?>
                                                        </select>

														
                                                    </div>
                                                </div>
											</div>
											<div class="form-row">	
											<label><b><i>වැඩිම කාලයක් :</i></b></label>
											</div>
											<div class="form-row">											
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="work_prograss_1">නිරත වන කාර්යය</label>
                                                   			 <input class="form-control" name="work_prograss_1" id="work_prograss_1" type="text"  >
                                                    </div>
                                                </div>
											</div>
											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="section_1">උගන්වන විෂය අයත් අංශය</label>
                                                    <select  class="form-control" id="section_1" name="section_1" autocomplete="off" >
                                                        <option value=""></option>
                                                        <?php $sql = "SELECT * from tbldepartments";
                                                        $query = $dbh -> prepare($sql);
                                                        $query->execute();
                                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($query->rowCount() > 0)
                                                        {
                                                        foreach($results as $result)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($result->DepartmentCode);?>"><?php echo htmlentities($result->DepartmentName);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="subject_1">උගන්වන විෂය</label>
                                                   			 <input class="form-control" name="subject_1" id="subject_1" type="text"  >
                                                    </div>
                                                </div>
												
											</div>

											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="sub_lang_1">උගන්වන විෂය ඉගැන්වීම් කරන භාෂා මාධ්‍ය</label>
                                                        <select class="form-control" name="sub_lang_1" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="සිංහල මාධ්‍යය">සිංහල මාධ්‍යය</option>    
                                                        <option value="දෙමළ මාධ්‍යය">දෙමළ මාධ්‍යය</option>                                          
                                                        <option value="ඉංග්‍රීසි මාධ්‍යය">ඉංග්‍රීසි මාධ්‍යය</option>                                          
                                                        </select>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="period_week_1">උගන්වන විෂය ඉගැන්වීමේ යෙදෙන කාලපරිච්ඡේද ගණන (සතියක)</label>
                                                   			 <input class="form-control" name="period_week_1" id="period_week_1" type="text"  >
                                                    </div>
                                                </div>
												
											</div>
											<div class="form-row">	
											<label><b><i>දෙවනුවට වැඩිම කාලයක් :</i></b></label>
											</div>
											<div class="form-row">											
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="work_prograss_2">නිරත වන කාර්යය</label>
                                                   			 <input class="form-control" name="work_prograss_2" id="work_prograss_2" type="text"  >
                                                    </div>
                                                </div>
											</div>
											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="section_2">උගන්වන විෂය අයත් අංශය</label>
                                                    <select  class="form-control" id="section_2" name="section_2" autocomplete="off" >
                                                        <option value=""></option>
                                                        <?php $sql = "SELECT * from tbldepartments";
                                                        $query = $dbh -> prepare($sql);
                                                        $query->execute();
                                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($query->rowCount() > 0)
                                                        {
                                                        foreach($results as $result)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($result->DepartmentCode);?>"><?php echo htmlentities($result->DepartmentName);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="subject_2">උගන්වන විෂය</label>
                                                   			 <input class="form-control" name="subject_2" id="subject_2" type="text"  >
                                                    </div>
                                                </div>
												
											</div>

											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="sub_lang_2">උගන්වන විෂය ඉගැන්වීම් කරන භාෂා මාධ්‍ය</label>
                                                        <select class="form-control" name="sub_lang_2" autocomplete="off">
                                                        <option value=""></option>                                          
                                                        <option value="සිංහල මාධ්‍යය">සිංහල මාධ්‍යය</option>    
                                                        <option value="දෙමළ මාධ්‍යය">දෙමළ මාධ්‍යය</option>                                          
                                                        <option value="ඉංග්‍රීසි මාධ්‍යය">ඉංග්‍රීසි මාධ්‍යය</option>                                          
                                                        </select>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="period_week_2">උගන්වන විෂය ඉගැන්වීමේ යෙදෙන කාලපරිච්ඡේද ගණන (සතියක)</label>
                                                   			 <input class="form-control" name="period_week_2" id="period_week_2" type="text"  >
                                                    </div>
                                                </div>
												
											</div>
											<div class="form-row">	
											<label><b><i>මෙම වර්ෂයේදී ලබාගත් නිවාඩු සංඛ්‍යාව :</i></b></label>
											</div>
											<div class="form-row">
                                                   <div class="col-md-3">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="casual_leave">අනියම් නිවාඩු</label>
                                                   			 <input class="form-control" name="casual_leave" id="casual_leave" type="text"  >
                                                    </div>
                                                </div>
                                                   <div class="col-md-2">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="vacation_leave">විවේක  නිවාඩු</label>
                                                   			 <input class="form-control" name="vacation_leave" id="vacation_leave" type="text"  >
                                                    </div>
                                                </div>
                                                   <div class="col-md-2">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="study_leave">අධ්‍යයන  නිවාඩු</label>
                                                   			 <input class="form-control" name="study_leave" id="study_leave" type="text"  >
                                                    </div>
                                                </div>
                                                   <div class="col-md-2">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="meternity_leave">ප්‍රසූත  නිවාඩු</label>
                                                   			 <input class="form-control" name="meternity_leave" id="meternity_leave" type="text"  >
                                                    </div>
                                                </div>
                                                   <div class="col-md-3">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="other_leave">වෙනත්  නිවාඩු</label>
                                                   			 <input class="form-control" name="other_leave" id="other_leave" type="text"  >
                                                    </div>
                                                </div>
											</div>
                                                 
                                            
   
                                            <div class="form-row">
                                                           <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Phonenumber">දුරකථන අංකය</label>
                                                        <input class="form-control" id="Phonenumber" name="Phonenumber" type="tel" maxlength="10" autocomplete="off" required>
                                                    </div>
                                                </div>
                                                     
                                                     <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Address">ලිපිනය</label>
                                                    
                                                        <input class="form-control" id="Address" name="Address" type="text" autocomplete="off" required>
                                                    </div>
                                                </div>
                                              
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="city">නගරය</label>
                                                    
                                                        <input class="form-control" id="city" name="city" type="text"  >
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="form-row">
                                            
                                               <div class="col-md-6" id="PASS" style="display: none">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Password">Password</label>
                                                        <input class="form-control" id="Password" name="Password" type="Password" autocomplete="off" required>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6" id="PASS2" style="display: none">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="confirm_pw">Confirm Password</label>
                                                        <input class="form-control" id="confirm_pw" name="confirm_pw" type="password" autocomplete="off" required>
                                                    </div>
                                                </div>
                                            </div>
                                           
                                            <div class="form-group ">
<!--                                                <a class="btn btn-primary btn-block" href="login.html">Create Account</a>-->
                                                <input type="submit" name="addEMP"  id="add" class="btn btn-primary btn-sm" value="වාර්ථාව එකතු කරන්න">
<!--                                                <button type="submit" name="update"  id="update" class="btn btn-primary btn-block">UPDATE</button>-->
                                            </div>
                                        </form>
                                    </div>
                                   <script src="js/adcontrol.js"></script>
                              
                            </div>
                        </div>
        <?php
//    }}
        ?>                     
                        <!--------------------------------------------/employeee Add---------------------->
                             <table align="right" width="28%" style="font-size: 10px;">
                                <tr>
                                <td  width="7%"><a href="#" class="badge badge-primary">Active</a></td><td>Active</td>
                                    <td  width="7%"> <a href="#" class="badge badge-danger">Inactive</a></td><td>Inactive</td>
                                
                                </tr>
                            </table>
                            <br>
                        <div class="card mb-4">
                                      <div class="card-body">
                             
                                <div class="table-responsive">
                                     <?php if($msg){?><div class="succWrap"><strong>SUCCESS</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>
<!--                                    <table id="mytable" class="table table-bordred table-striped">-->
                                    
                                    <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        
                                        <thead>
                                              <tr style="background-color:#c2c2c7">
                                      <th>#</th>
                                            <th>සම්පූර්ණ නම</th>
                                            <th>අංශය</th>
                                            <th>තනතුර</th>
                                             <th>Status</th>
                                    
<!--                                            <th>Action</th>-->
                                            
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                           <?php 
//    if($depEMP=='PL003'){
//         $sql = "SELECT * from tblemployees where Department='PL003' and roleId<>1000";
//    }
//    else if($depEMP!='PL003'){
//    $sql = "SELECT * from tblemployees where Department<>'PL003' and roleId<>1000";
//    }
 $sql = "SELECT * from tblemployees where roleId<>1000";
//    
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               
  $DID5=$result->Department;
$sql5 = "SELECT * from tbldepartments where DepartmentCode=:DID5";
$query5 = $dbh -> prepare($sql5);
$query5->bindParam(':DID5',$DID5,PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
foreach($results5 as $result5)
{	 
$department = $result5->DepartmentName;	  
  
                                           // $querydep=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$dep'");
//                                                      $fech_rowdep=mysqli_fetch_array($querydep);                    
                                            
                                            ?>  
                                        <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                           
                                            <td><a href="editemployee.php?EmpId=<?php echo htmlentities($result->EmpId);?>"><?php echo htmlentities($result->FirstName);?>&nbsp;(<?php echo htmlentities($result->EmpId);?>)</a>
                                                </td>
                                            <td><?php echo $department;?></td>
                                            <td><?php echo htmlentities($result->designation);?></td>
                                            <?php 

    
    $stats=$result->roleId;?>
                                         

                                             
                                            <td align="center">
<!--                                                <a href="editemployee.php?EmpId=<?php //echo htmlentities($result->id);?>"><i class="fa fa-edit"></i></a>-->
                                        <?php if($result->roleId==0)
                                            {
                                                ?>
                                                <a href="editemployee.php?EmpId=<?php echo htmlentities($result->EmpId);?>" onClick="return confirm('Are you sure you want active this Employee? then set a role');"  class="badge badge-danger">Inactive </a>
                                                    <?php } else {?>

                                             <a href="editemployee.php?EmpId=<?php echo htmlentities($result->EmpId);?>" onClick="return confirm('Are you sure you want Inactive this Employee? then remove the role');" class="badge badge-primary">Active</a>
                                            <?php } ?> 
											<a href="employeedetails.php?EmpId=<?php echo htmlentities($result->EmpId);?>" class="badge badge-success">View details</a>
                                                </td>
                            </tr>
                                         <?php $cnt++;} }}?>
                                        </tbody>
                                    </table>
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
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
        <script>
$('.modalLink').click(function(){
    var lid=$(this).attr('data-id');
   
    $.ajax({url:"leave_edit.php?lid="+lid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
        <script>          
   function ADDEMP(){
//             document.getElementById("").style.display="block";
              var x = document.getElementById("addEMPLOYEE");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
          }
        </script>
        
                        <script>
                    
   function hideId(){
        var s=document.getElementById("roleId").value;
//          var s2 = document.getElementById("PERDISPLAY");
          
          if(s!=0 && s<=6){

              document.getElementById("PERDISPLAY1").style.display="block";
              document.getElementById("PERDISPLAY2").style.display="none";
              document.getElementById("PERDISPLAY3").style.display="none";
			  document.getElementById("PERDISPLAY4").style.display="block";
             
          }
          else if(s!=0 && s==10){

                document.getElementById("PERDISPLAY1").style.display="none";
                document.getElementById("PERDISPLAY3").style.display="block";
                document.getElementById("PERDISPLAY2").style.display="none";
				document.getElementById("PERDISPLAY4").style.display="none";
              
              }
       else if(s!=0 && s==11){

                document.getElementById("PERDISPLAY2").style.display="block";
                document.getElementById("PERDISPLAY3").style.display="none";
                document.getElementById("PERDISPLAY1").style.display="none";
				document.getElementById("PERDISPLAY4").style.display="none";
              
              }  
     
       else if(s!=0 && s<=9){

                document.getElementById("PERDISPLAY1").style.display="none";
                document.getElementById("PERDISPLAY3").style.display="none";
                document.getElementById("PERDISPLAY4").style.display="block";
				document.getElementById("PERDISPLAY2").style.display="none";
              
              }
      
       else{
           document.getElementById("PERDISPLAY1").style.display="none";
                document.getElementById("PERDISPLAY2").style.display="none";
                document.getElementById("PERDISPLAY3").style.display="none";
                document.getElementById("PERDISPLAY4").style.display="none";
                document.getElementById("PERDISPLAY5").style.display="none";
       }
       
       if(s!=0){
            document.getElementById("PASS").style.display="block";
            document.getElementById("PASS2").style.display="block";
          
       }
       else{
           document.getElementById("PASS").style.display="none";
            document.getElementById("PASS2").style.display="none";
       }
     
       
    }   

</script>
    </body>
</html>
<?php } ?>