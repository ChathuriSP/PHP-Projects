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
header('location:../index.php');
}
else{
    date_default_timezone_set('Asia/Colombo');
    $eid=intval($_GET['EmpId']);
if(isset($_POST['update']))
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
//$Password=md5($_POST['Password']); 

  $sqlloginch=mysqli_query($conn,"SELECT * FROM login where EmpId='$EmpId'");
    $selrow=mysqli_num_rows($sqlloginch);
    if($selrow>0){
        $sqllogin=mysqli_query($conn,"UPDATE login SET userName='$NIC',Password=md5('$NIC'),roleId='$roleId' where EmpId='$EmpId'");
     
    }
    else{
        $sqllogin=mysqli_query($conn,"INSERT INTO login(EmpId,userName,Password,roleId) VALUES('$EmpId','$NIC',md5('$NIC'),'$roleId')");
    }
       
//    $sqlADDEMP=mysqli_query($conn,"update tblemployees set FirstName='$fname',Gender='$gender',Dob='$dob',Department='$department',designation='$designation',Address='$address',Phonenumber='$mobileno',DateofAppointment='$appdate',roleId='$roleID',supervise='$sup_OFF' where id='$eid'");




$sqlADDEMP=mysqli_query($conn,"update tblemployees set nicType='$nicType',NIC='$NIC',designation='$designation',level='$level',designation='$designation',InitialName='$InitialName',FirstName='$FirstName',type_of_appoinment='$type_of_appoinment',EmailId='$EmailId',Dob='$Dob',roleId='$roleId',supervise='$supervise',Gender='$Gender',ethnic_group='$ethnic_group',religion='$religion',marital_status='$marital_status',edu_q='$edu_q',prof_q='$prof_q',date_attached='$date_attached',service='$service',grade='$grade',DateofAppointment='$DateofAppointment',language='$language',classi_appo_sub='$classi_appo_sub' ,work_prograss_1='$work_prograss_1' ,section_1='$section_1' ,subject_1='$subject_1' ,sub_lang_1='$sub_lang_1' ,period_week_1='$period_week_1' ,work_prograss_2='$work_prograss_2' ,section_2='$section_2' ,subject_2='$subject_2' ,sub_lang_2='$sub_lang_2' ,period_week_2='$period_week_2' ,casual_leave='$casual_leave' ,vacation_leave='$vacation_leave' ,study_leave='$study_leave' ,meternity_leave='$meternity_leave' ,other_leave='$other_leave' ,Phonenumber='$Phonenumber' ,Address='$Address' ,city='$city' ,Department='$Department' where id='$eid'");     
  
    //$sqllogin=mysqli_query($conn,"update login set roleId='$roleID',Password=md5(123) where userName='$nic'");
    
  
    
  
     $arraychk=Array();

         $count=0;
		foreach($_POST['permission'] as $check)
		{
			$arraychk[$count]=$check;
			$count++;
		}  
                   
             if($count>0) {
                   $sqlperDE=mysqli_query($conn,"DELETE FROM tblpermission WHERE NIC='$NIC'");
                 
                 for($i=0; $i<count($arraychk);$i++){
                     
                     $sqlsearch=mysqli_query($conn,"SELECT * FROM tblpermissionmodule WHERE id='$arraychk[$i]'");
                   $searchRow=mysqli_fetch_assoc($sqlsearch);
                     $perModule=$searchRow['perModule'];
                     $permID=$searchRow['perId'];
                     
                     $sqlper=mysqli_query($conn,"INSERT INTO tblpermission(NIC,perRoleId,perModule,perId) VALUES('$NIC','$roleId','$perModule','$permID')");
                     
                 }
             }

if($sqlADDEMP)
{
 header("Location: manageemployee.php");
}
else 
{
$error="කරුණාකර නැවත උත්සාහ කරන්න";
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
        <title>WMS - Edit Employee</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>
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
                        <h4 class="mt-2 ">Edit Employee</h4>
						 <h6 style="color:#3333FF;"><i>Please Select "Role" again when you edit the Employee details.</i></h6>
                       
                          <div class="col-lg-12" >
                              <div class="card-body">
                                  
    <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
				<div class=" card mb-4" style="background-color:#ffc1075c;">
                            <div class="card-body">
                                  <?php 
$eid=intval($_GET['EmpId']);
$sql = "SELECT * from  tblemployees where EmpId=:eid";
$query = $dbh -> prepare($sql);
$query -> bindParam(':eid',$eid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{  
    $dateofBirth=$result->Dob;
        $dateofBirth=date("Y-m-d",strtotime($dateofBirth));
    
    $AppDATE=$result->DateofAppointment;
        $AppDATE=date("Y-m-d",strtotime($AppDATE));
    $date_attached=$result->date_attached;
        $date_attached=date("Y-m-d",strtotime($date_attached));		
		
		
    $PN=$result->NIC;
                                                           
														    ?> 

                                        <form id="example-form" method="post" name="addemp" >
                                        
                                            <div class="form-row">
                                                
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="empcode">අනුක්‍රමික අංකය (unique)</label>
                                                        <input id="nic" name="nic" type="text" value="<?php echo htmlentities($result->NIC);?>" autocomplete="off" hidden>
                                                        <input class="form-control" name="EmpId" id="EmpId"  type="text" value="<?php echo htmlentities($result->EmpId);?>" readonly>
                                                    </div>
                                                </div>  
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="nicType">ජා.හැ. වර්ගය</label>
                                                     <select  class="form-control" name="nicType" autocomplete="off">
													 <option value="<?php echo htmlentities($result->nicType);?>"><?php echo htmlentities($result->nicType);?></option>
													   <option value="0">-</option>
														<option value="නව">නව</option>
														<option value="පැරණි">පැරණි</option>

													  </select>
                                                       
                                                    </div>
                                                </div>
												 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="NIC">ජාතික හැඳුනුම්පත් අංකය</label>
                                                    
                                                        <input class="form-control" id="NIC" name="NIC"type="text" value="<?php echo htmlentities($result->NIC);?>" required>
                                                    </div>
                                                </div>
												<div class="col-md-5">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="designation">මෙම පාසලේ පූර්ණකාලීන ලෙස දරණ තනතුර</label>
                                                     <select  class="form-control" name="designation" autocomplete="off">
													 <option value="<?php echo htmlentities($result->designation);?>"><?php echo htmlentities($result->designation);?></option>
                                                        <option value="0">-</option>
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
                                                    <!--<div class="col-md-5">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="email">Email</label>
                                                    
                                                        <input class="form-control" name="email" type="email" id="email" onBlur="checkAvailabilityEmailid()" value="<?php //echo htmlentities($result->EmailId);?>" >
                                                    </div>
                                                </div>  
                                            </div>-->  
                                            <div class="form-row">
												<div class="col-md-1">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="level">තරාතිරම</label>
                                                     <select  class="form-control" name="level" autocomplete="off">
													 <option value="<?php echo htmlentities($result->level);?>"><?php echo htmlentities($result->level);?></option>
                                                        <option value="0">-</option>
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
                                                    
                                                        <input class="form-control" name="InitialName" id="InitialName"  type="text" value="<?php echo htmlentities($result->InitialName);?>" >
                                                    </div>
                                                </div>
 
												<div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="FirstName">සම්පූර්ණ නම</label>
                                                        <input class="form-control" name="FirstName" id="FirstName"  type="text" value="<?php echo htmlentities($result->FirstName);?>" >
                                                    </div>
                                                </div> 

                                             </div>   
											 
											 <div class="form-row">
												 <div class="col-md-9">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="type_of_appoinment">මෙම පාසලේ පත්වීම් ස්වභාවය</label>
                                                     <select  class="form-control" id="type_of_appoinment" name="type_of_appoinment" autocomplete="off" required>
													 <option value="<?php echo htmlentities($result->type_of_appoinment);?>"><?php echo htmlentities($result->type_of_appoinment);?></option>
                                                        <option value="0">-</option>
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
                                                        <input class="form-control" id="Dob" name="Dob" type="date" value="<?php echo $dateofBirth;?>" /></div>
                                                </div>
											 </div>
                                            <div class="form-row">
                                                 
                                                 <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="EmailId">ඊ-මේල් ලිපිනය</label>
                                                    
                                                       <input class="form-control" name="EmailId" type="email" id="EmailId" onBlur="checkAvailabilityEmailid()" value="<?php echo htmlentities($result->EmailId);?>" >
                                                    </div>
                                                </div>
                                                 
                                                    
													<div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="roleId">Role</label>
                                         
 
                                                    <select  class="form-control" id="roleId" name="roleId" autocomplete="off" onChange="hideId()">
                                                           <?php 
                                                     $roleId=$result->roleId;
                                                     $sqlro = "SELECT roleDesc from tblrole where roleId=:roleId";
                                                     $queryro = $dbh -> prepare($sqlro);
                                                     $queryro->bindParam(':roleId',$roleId,PDO::PARAM_STR);
                                                     $queryro->execute();
                                                    $resultsro=$queryro->fetchAll(PDO::FETCH_OBJ);
													if($queryro->rowCount() > 0)
													{
                                                    foreach($resultsro as $resulttro)
                                                    {
                                                     
                                                   
                                                     ?>
                                                        
                                                    <option value="<?php echo htmlentities($resulttro->roleId);?>"><?php echo htmlentities($resulttro->roleDesc);?></option>
													<?php }} ?>
                                                        <option value="0">Role</option>
                                                    <?php $sqlr = "SELECT * from tblrole";
                                                    $queryr = $dbh -> prepare($sqlr);
                                                    $queryr->execute();
                                                    $resultsr=$queryr->fetchAll(PDO::FETCH_OBJ);
                                                    $cnt=1;
                                                    if($queryr->rowCount() > 0)
                                                    {
                                                    foreach($resultsr as $resultr)
                                                    {   ?>                                            
                                                    <option value="<?php echo htmlentities($resultr->roleId);?>"><?php echo htmlentities($resultr->roleDesc);?></option>
                                                    <?php }} ?>
                                                    </select>
                                                    </div>
                                                </div> 
											
												<div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="supervise">අධීක්ෂණ නිලධාරී</label>
                                         
 
                                                    <select  class="form-control" id="supervise" name="supervise" autocomplete="off" >
                                                           <?php 
                                                        
                                                     $supervise=$result->supervise;
                                                     $sqlrsuper = "SELECT * from tblemployees where EmpId=:supervise";
                                                     $queryrsuper = $dbh -> prepare($sqlrsuper);
                                                     $queryrsuper->bindParam(':supervise',$supervise,PDO::PARAM_STR);
                                                     $queryrsuper->execute();
                                                    $resultsrsuper=$queryrsuper->fetchAll(PDO::FETCH_OBJ);
													if($queryrsuper->rowCount() > 0)
													{
                                                    foreach($resultsrsuper as $resulttrsuper)
                                                    {
                                                     
                                                     ?>
                                                     
                                                   
                                                     ?>
                                                        
                                                    <option value="<?php echo htmlentities($resulttrsuper->supervise);?>"><?php echo htmlentities($resulttrsuper->FirstName);?></option>
													<?php }} ?>
                                                        <option value="0"></option>
                                                     <?php $sqlsu = "SELECT * from tblemployees WHERE roleId<6";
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
                                                        <label  for="c_2">Stores System Operator</label>  
                                                       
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
														<option value="<?php echo htmlentities($result->Gender);?>"><?php echo htmlentities($result->Gender);?></option>
                                                        <option value="">-</option>                                          
                                                        <option value="පුරුෂ">පුරුෂ</option>
                                                        <option value="ස්ත්‍රී">ස්ත්‍රී</option>
                                                        </select>
                                                    </div>
                                                </div>	
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="ethnic_group">ජන වර්ගය</label>
                                                        
                                                        <select class="form-control" name="ethnic_group" autocomplete="off">
														<option value="<?php echo htmlentities($result->ethnic_group);?>"><?php echo htmlentities($result->ethnic_group);?></option>
                                                        <option value="">-</option>                                          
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
														<option value="<?php echo htmlentities($result->religion);?>"><?php echo htmlentities($result->religion);?></option>
                                                        <option value="">-</option>                                          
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
														<option value="<?php echo htmlentities($result->marital_status);?>"><?php echo htmlentities($result->marital_status);?></option>
                                                        <option value="">-</option>                                          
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
														<option value="<?php echo htmlentities($result->edu_q);?>"><?php echo htmlentities($result->edu_q);?></option>
                                                        <option value="">-</option>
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
														<option value="<?php echo htmlentities($result->prof_q);?>"><?php echo htmlentities($result->prof_q);?></option>
                                                        <option value="">-</option>                                          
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
														<input class="form-control" id="date_attached" name="date_attached" type="date" value="<?php echo $date_attached;?>" />
                                                    </div>
                                                </div>
                                            </div>
											<div class="form-row">											
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="service">පත්වීම් වර්ගීකරණය අනුව අයත්වන සේවය</label>
                                                   		<input class="form-control" name="service" id="service"  type="text" value="<?php echo htmlentities($result->service);?>" >
                                                    </div>
                                                </div>
											</div>
											 
											<div class="form-row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="grade">වර්තමාන තනතුර අයත් වන ශ්‍රේණිය</label>
                                                        
                                                        <select class="form-control" name="grade" autocomplete="off">
														<option value="<?php echo htmlentities($result->grade);?>"><?php echo htmlentities($result->grade);?></option>
                                                        <option value="">-</option>                                          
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
                                                  
                                                         <input id="DateofAppointment" name="DateofAppointment" type="date" class="form-control" value="<?php echo $AppDATE;?>" >
                                                    </div>
                                                </div>
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="language">වර්තමාන සේවයට පත්වූ භාෂා මාධ්‍යය</label>
                                                        <select class="form-control" name="language" autocomplete="off">
														<option value="<?php echo htmlentities($result->language);?>"><?php echo htmlentities($result->language);?></option>
                                                        <option value="">-</option>                                          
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
                                                   			 <input class="form-control" name="classi_appo_sub" id="classi_appo_sub"  type="text" value="<?php echo htmlentities($result->classi_appo_sub);?>" >
                                                    </div>
                                                </div>
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Department">අංශය</label>
                                                        <select class="form-control" name="Department" autocomplete="off">
														<option value="<?php echo htmlentities($result->Department);?>"><?php echo htmlentities($result->Department);?></option>
                                                        <option value="">-</option>                                          
                                                        <option value="PR001">ප්‍රාථමික (1-5 ශ්‍රේණි)</option>    
                                                        <option value="SC002">ද්වීතියික (6-11 ශ්‍රේණි)</option>                                          
                                                        <option value="AD003">උසස් පෙළ (12-13 ශ්‍රේණි)</option> 
														<option value="OT004">වෙනත් විශේෂිත රාජකාරී</option>                                        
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
                                                   			 <input class="form-control" name="work_prograss_1" id="work_prograss_1"  type="text" value="<?php echo htmlentities($result->work_prograss_1);?>" >
                                                    </div>
                                                </div>
											</div>
											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="section_1">උගන්වන විෂය අයත් අංශය</label>
                                                        <select class="form-control"  id="section_1" name="section_1" autocomplete="off">
														<option value="<?php echo htmlentities($result->section_1);?>"><?php echo htmlentities($result->section_1);?></option>
                                                        <option value="">-</option>                                          
                                                        <option value="ප්‍රාථමික (1-5 ශ්‍රේණි)">ප්‍රාථමික (1-5 ශ්‍රේණි)</option>    
                                                        <option value="ද්වීතියික (6-11 ශ්‍රේණි)">ද්වීතියික (6-11 ශ්‍රේණි)</option>                                          
                                                        <option value="උසස් පෙළ (12-13 ශ්‍රේණි)">උසස් පෙළ (12-13 ශ්‍රේණි)</option> 
														<option value="වෙනත් විශේෂිත රාජකාරී">වෙනත් විශේෂිත රාජකාරී</option>                                        
                                                        </select>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="subject_1">උගන්වන විෂය</label>
                                                   			<input class="form-control" name="subject_1" id="subject_1"  type="text" value="<?php echo htmlentities($result->subject_1);?>" >
                                                    </div>
                                                </div>
												
											</div>

											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="sub_lang_1">උගන්වන විෂය ඉගැන්වීම් කරන භාෂා මාධ්‍ය</label>
                                                        <select class="form-control" name="sub_lang_1" autocomplete="off">
														<option value="<?php echo htmlentities($result->sub_lang_1);?>"><?php echo htmlentities($result->sub_lang_1);?></option>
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
                                                   			<input class="form-control" name="period_week_1" id="period_week_1"  type="text" value="<?php echo htmlentities($result->period_week_1);?>" >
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
                                                   			<input class="form-control" name="work_prograss_2" id="work_prograss_2"  type="text" value="<?php echo htmlentities($result->work_prograss_2);?>" >
                                                    </div>
                                                </div>
											</div>
											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="section_2">උගන්වන විෂය අයත් අංශය</label>
                                                        <select class="form-control" id="section_2" name="section_2" autocomplete="off">
														<option value="<?php echo htmlentities($result->section_2);?>"><?php echo htmlentities($result->section_2);?></option>
                                                        <option value="">-</option>                                          
                                                        <option value="ප්‍රාථමික (1-5 ශ්‍රේණි)">ප්‍රාථමික (1-5 ශ්‍රේණි)</option>    
                                                        <option value="ද්වීතියික (6-11 ශ්‍රේණි)">ද්වීතියික (6-11 ශ්‍රේණි)</option>                                          
                                                        <option value="උසස් පෙළ (12-13 ශ්‍රේණි)">උසස් පෙළ (12-13 ශ්‍රේණි)</option> 
														<option value="වෙනත් විශේෂිත රාජකාරී">වෙනත් විශේෂිත රාජකාරී</option>                                        
                                                        </select>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="subject_2">උගන්වන විෂය</label>
                                                   			<input class="form-control" name="subject_2" id="subject_2"  type="text" value="<?php echo htmlentities($result->subject_2);?>" >
                                                    </div>
                                                </div>
												
											</div>

											<div class="form-row">											
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="sub_lang_2">උගන්වන විෂය ඉගැන්වීම් කරන භාෂා මාධ්‍ය</label>
                                                        <select class="form-control" name="sub_lang_2" autocomplete="off">
														<option value="<?php echo htmlentities($result->sub_lang_2);?>"><?php echo htmlentities($result->sub_lang_2);?></option>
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
                                                   			 <input class="form-control" name="period_week_2" id="period_week_2"  type="text" value="<?php echo htmlentities($result->period_week_2);?>" >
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
                                                   		<input class="form-control" name="casual_leave" id="casual_leave"  type="text" value="<?php echo htmlentities($result->casual_leave);?>" >
                                                </div>
												</div>
                                                   <div class="col-md-2">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="vacation_leave">විවේක  නිවාඩු</label>
                                                   		<input class="form-control" name="vacation_leave" id="vacation_leave"  type="text" value="<?php echo htmlentities($result->vacation_leave);?>" >
                                                    </div>
                                                </div>
                                                   <div class="col-md-2">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="study_leave">අධ්‍යයන  නිවාඩු</label>
                                                   		<input class="form-control" name="study_leave" id="study_leave"  type="text" value="<?php echo htmlentities($result->study_leave);?>" >
                                                    </div>
                                                </div>
                                                   <div class="col-md-2">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="meternity_leave">ප්‍රසූත  නිවාඩු</label>
                                                   		<input class="form-control" name="meternity_leave" id="meternity_leave"  type="text" value="<?php echo htmlentities($result->meternity_leave);?>" >
                                                    </div>
                                                </div>
                                                   <div class="col-md-3">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="other_leave">වෙනත්  නිවාඩු</label>
                                                   			<input class="form-control" name="other_leave" id="other_leave"  type="text" value="<?php echo htmlentities($result->other_leave);?>" >
                                                    </div>
                                                </div>
											</div>
                                            <div class="form-row">
                                                           <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Phonenumber">දුරකථන අංකය</label>
                                                       <input class="form-control" name="Phonenumber" id="Phonenumber"  type="text" value="<?php echo htmlentities($result->Phonenumber);?>" >
                                                    </div>
                                                </div>
                                                     
                                                     <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Address">ලිපිනය</label>
                                                        <input class="form-control" name="Address" id="Address"  type="text" value="<?php echo htmlentities($result->Address);?>" >
                                                    </div>
                                                </div>
                                              
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="city">නගරය</label>
                                                        <input class="form-control" name="city" id="city"  type="text" value="<?php echo htmlentities($result->city);?>" >
                                                    </div>
                                                </div>
                                            </div>
											 
											 
											 
                                       
                                           
                                            <div class="form-group ">

                                                <button type="submit" name="update"  id="update" class="btn btn-primary">යාවත්කාලීන කරන්න</button>
            </div>
                                        </form>
                                  <?php 

}
}?>
                                    </div>
                                   
                              
                            </div></div></div>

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
        
        
        <script type="application/javascript">
                               var loadFile = function(event) {
                                    var image = document.getElementById('output');
                                    image.src = URL.createObjectURL(event.target.files[0]);
                                };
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