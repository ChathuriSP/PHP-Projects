<?php
session_start();
error_reporting(0);
include('includes/config.php');
 include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:../index.php');
}
else{
    date_default_timezone_set('Asia/Colombo');
    $eid=$_GET['empid'];
if(isset($_POST['update']))
{
  
//include('includes/connectiondb.php'); 
    
$empid=$_POST['empcode'];
$fname=$_POST['firstName'];
$nic=$_POST['nic'];   
$email=$_POST['email']; 
//$password=md5($_POST['password']); 
$gender=$_POST['gender']; 
$dob=$_POST['dob']; 
$supervice=$_POST['supervice']; 
$department=$_POST['department']; 
$designation=$_POST['designation']; 
$address=$_POST['address']; 
$appdate=$_POST['appdate']; 

$mobileno=$_POST['mobileno']; 
$roleID=$_POST['role']; 

    $sqlloginch=mysqli_query($conn,"SELECT * FROM login where EmpId='$empid'");
    $selrow=mysqli_num_rows($sqlloginch);
    if($selrow>0){
        $sqllogin=mysqli_query($conn,"UPDATE login SET userName='$nic',Password=md5('$nic'),roleId='$roleID' where EmpId='$empid'");
     
    }
    else{
        $sqllogin=mysqli_query($conn,"INSERT INTO login(EmpId,userName,Password,roleId) VALUES('$empid','$nic',md5('$nic'),'$roleID')");
    }
    
    
    $sqlADDEMP=mysqli_query($conn,"update tblemployees set FirstName='$fname',Gender='$gender',Dob='$dob',Department='$department',supervise='$supervice',designation='$designation',Address='$address',Phonenumber='$mobileno',DateofAppointment='$appdate',roleId='$roleID' where id='$eid'");
     
  
    echo $empid;
//    $sqllogin=mysqli_query($conn,"update login set roleId='$roleID',Password=md5(123) where userName='$nic'");
    
  
    
//  
//     $arraychk=Array();
//
//         $count=0;
//		foreach($_POST['permission'] as $check)
//		{
//			$arraychk[$count]=$check;
//			$count++;
//		}  
//                   
//             if($count>0) {
//                   $sqlperDE=mysqli_query($conn,"DELETE FROM tblpermission WHERE NIC='$nic'");
//                 
//                 for($i=0; $i<count($arraychk);$i++){
//                     
//                     $sqlsearch=mysqli_query($conn,"SELECT * FROM tblpermissionmodule WHERE id='$arraychk[$i]'");
//                   $searchRow=mysqli_fetch_assoc($sqlsearch);
//                     $perModule=$searchRow['perModule'];
//                     $permID=$searchRow['perId'];
//                     
//                     $sqlper=mysqli_query($conn,"INSERT INTO tblpermission(NIC,perRoleId,perModule,perId) VALUES('$nic','$roleID','$perModule','$permID')");
//                     
//                 }
//             }

if($sqllogin)
{
   
 header("Location: manageemployee.php");
}
else 
{
     
$error="Something went wrong. Please try again";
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
        <title>Edit Employee - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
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
                       
                          <div class="col-lg-12">
                              <div class="card-body">
                                  
    <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                  <?php 
$eid=intval($_GET['empid']);
$sql = "SELECT * from  tblemployees where id=:eid";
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
    $PN=$result->NIC;
                                                            ?> 

                                        <form id="example-form" method="post" name="addemp" >
                                        
                                            <div class="form-row">
                                                
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="empcode">Employee ID(Must be unique)</label>
                                                        <input id="nic" name="nic" type="text" value="<?php echo htmlentities($result->NIC);?>" autocomplete="off" hidden>
                                                        <input class="form-control" name="empcode" id="empcode"  type="text" value="<?php echo htmlentities($result->EmpId);?>" required readonly>
                                                    </div>
                                                </div>  
                                                 <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">Employee Name</label>
                                                    
                                                        <input class="form-control" id="firstName" name="firstName"type="text" value="<?php echo htmlentities($result->FirstName);?>" required>
                                                    </div>
                                                </div>
                                                    <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="email">Email</label>
                                                    
                                                        <input class="form-control" name="email" type="email" id="email" onBlur="checkAvailabilityEmailid()" value="<?php echo htmlentities($result->EmailId);?>" >
                                                    </div>
                                                </div>  
                                            </div>  
                                            <div class="form-row">
                                                 
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">Department</label>
                                                     <select  class="form-control" name="department" autocomplete="off">
                                                          <?php 
                                                     $dep=$result->Department;
                                                     $sqlrdep = "SELECT DepartmentName from tbldepartments where DepartmentCode=:dep";
                                                     $queryrdep = $dbh -> prepare($sqlrdep);
                                                     $queryrdep->bindParam(':dep',$dep,PDO::PARAM_STR);
                                                     $queryrdep->execute();
                                                    $resultsrdep=$queryrdep->fetchAll(PDO::FETCH_OBJ);
                                                    foreach($resultsrdep as $resulttrdep)
                                                    {
                                                     $Department=$resulttrdep->DepartmentName;
                                                    }
                                                     ?>
                                                    <option value="<?php echo $dep;?>"><?php echo $Department;?></option>
                                                        <?php $sqld = "SELECT DepartmentName,DepartmentCode from tbldepartments";
                                                        $queryd = $dbh -> prepare($sqld);
                                                        $queryd->execute();
                                                        $resultsd=$queryd->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($queryd->rowCount() > 0)
                                                        {
                                                        foreach($resultsd as $resultd)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($resultd->DepartmentCode);?>"><?php echo htmlentities($resultd->DepartmentName);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                  <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">Supervicing Officer</label>
                                                        <?php    
                                                     $Supervice=$result->supervise;
                                                     $sqlrsuper = "SELECT FirstName from tblemployees where EmpId=:Supervice";
                                                     $queryrsuper = $dbh -> prepare($sqlrsuper);
                                                     $queryrsuper->bindParam(':Supervice',$Supervice,PDO::PARAM_STR);
                                                     $queryrsuper->execute();
                                                    $resultsrsuper=$queryrsuper->fetchAll(PDO::FETCH_OBJ);
                                                    foreach($resultsrsuper as $resulttrsuper)
                                                    {
                                                     $SuperviceName=$resulttrsuper->FirstName;
                                                    }
                                                     ?>
                                                    
                                                    <select  class="form-control" id="supervice" name="supervice" autocomplete="off" >
                                                        <option value="<?php echo $Supervice;?>"><?php echo $SuperviceName;?></option>
                                                        <option value="0">Supervising Officer</option>
                                                        <?php $sqlsu = "SELECT * from tblemployees WHERE roleId<4";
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
                                          <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">Role</label>
                                                      
                                                    <select  class="form-control" id="role" name="role" autocomplete="off" onchange="hideId()">
                                                           <?php 
                                                     $rID=$result->roleId;
                                                     $sqlro = "SELECT roleDesc from tblrole where roleId=:rID";
                                                     $queryro = $dbh -> prepare($sqlro);
                                                     $queryro->bindParam(':rID',$rID,PDO::PARAM_STR);
                                                     $queryro->execute();
                                                    $resultsro=$queryro->fetchAll(PDO::FETCH_OBJ);
                                                    foreach($resultsro as $resulttro)
                                                    {
                                                     $role=$resulttro->roleDesc;
                                                    }
                                                     ?>
                                                        
                                                    <option value="<?php echo htmlentities($result->roleId);?>"><?php echo $role;?></option>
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
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="designation">Designation</label>
                                                    <input class="form-control" id="designation" name="designation" type="text" value="<?php echo htmlentities($result->designation);?>" type="text" required>
                                                    </div>
                                                </div>
                                                     
                                            </div>
                                        
   <!--------------Permissions----------------------------------->                                        
<!--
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
                                                        <label  for="c_2">Store Items System Operator</label>  
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-row" id="PERDISPLAY4" style="display: none">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="permission"> Permissions</label>
                                                        <input type="checkbox" name="permission[]" id="c_4" value="4">
                                                        <label  for="c_4">Store Items Request</label>  
                                                        &nbsp;&nbsp;
                                                        <input type="checkbox" name="permission[]" id="c_8" value="8">
                                                        <label  for="c_8">Mail Distribution</label> 
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-row" id="PERDISPLAY5" style="display: none">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="permission"> Permissions</label>
                                                        <input type="checkbox" name="permission[]" id="c_7" value="7">
                                                        <label  for="c_7">Mail Management Operator</label>
                                                       
                                                    </div>
                                                </div>
                                            </div>
-->
   <!--------------/Permissions----------------------------------->                                          
                                            <div class="form-row">
                                                  <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="gender">Gender</label>
                                                        
                                                        <select class="form-control" name="gender">
                                                            <option value="<?php echo htmlentities($result->Gender);?>">
                                                                <?php echo htmlentities($result->Gender);?>
                                                            </option>
                                                                                           
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="gender">Date of Appointment</label>
                                                  
                                                        <input id="appdate" name="appdate" type="date" class="form-control" value="<?php echo $AppDATE;?>" >
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="birthdate">Date of Birth</label>
                                                        <input class="form-control" id="birthdate" name="dob" type="date" value="<?php echo $dateofBirth;?>" /></div>
                                                </div>
                                                 </div>
                                            
                                                 <div class="form-row">
                                                    
                                                            <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="phone">Mobile</label>
                                                        <input class="form-control" id="phone" name="mobileno" type="tel" maxlength="10" value="<?php echo htmlentities($result->Phonenumber);?>" >
                                                    </div>
                                                </div>
                                                     
                                                     <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="address">Address</label>
                                                    
                                                        <input class="form-control" id="address" name="address" type="text" value="<?php echo htmlentities($result->Address);?>" >
                                                    </div>
                                                </div>
                                            
                                              
                                            </div>    
                                         
<!--
                                            <div class="form-row">
                                            
                                               <div class="col-md-6" id="PASS" style="display: none">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="password">Password</label>
                                                        <input class="form-control" id="password" name="password" type="password" autocomplete="off" required>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6" id="PASS2" style="display: none">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="phone">Confirm Password</label>
                                                        <input class="form-control" id="confirm" name="confirmpassword" type="password" autocomplete="off" required>
                                                    </div>
                                                </div>
                                            </div>
-->
                                           
                                            <div class="form-group ">

                                                <button type="submit" name="update"  id="update" class="btn btn-primary btn-block">UPDATE EMPLOYEE</button>
            </div>
                                        </form>
                                  <?php 

}
}?>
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
        
        
        <script type="application/javascript">
                               var loadFile = function(event) {
                                    var image = document.getElementById('output');
                                    image.src = URL.createObjectURL(event.target.files[0]);
                                };
                            </script>
        
        
                <script>
                    
   function hideId(){
        var s=document.getElementById("role").value;
//          var s2 = document.getElementById("PERDISPLAY");
//          
//          if(s!=0 && s<=4){
//
//              document.getElementById("PERDISPLAY1").style.display="block";
//              document.getElementById("PERDISPLAY2").style.display="none";
//              document.getElementById("PERDISPLAY3").style.display="none";
//             
//          }
//          else if(s!=0 && s==7){
//
//                document.getElementById("PERDISPLAY1").style.display="none";
//                document.getElementById("PERDISPLAY2").style.display="block";
//                document.getElementById("PERDISPLAY3").style.display="none";
//              
//              }
//       else if(s!=0 && s==8){
//
//                document.getElementById("PERDISPLAY1").style.display="none";
//                document.getElementById("PERDISPLAY2").style.display="none";
//                document.getElementById("PERDISPLAY3").style.display="block";
//              
//              }
//       else if(s!=0 && s==12){
//
//                document.getElementById("PERDISPLAY1").style.display="none";
//                document.getElementById("PERDISPLAY2").style.display="none";
//                document.getElementById("PERDISPLAY3").style.display="none";
//                document.getElementById("PERDISPLAY4").style.display="block";
//              
//              }
//      else if(s!=0 && s==10){
//
//                document.getElementById("PERDISPLAY1").style.display="none";
//                document.getElementById("PERDISPLAY2").style.display="none";
//                document.getElementById("PERDISPLAY3").style.display="none";
//                document.getElementById("PERDISPLAY4").style.display="none";
//                document.getElementById("PERDISPLAY5").style.display="block";
//              
//              }
//       else{
//           document.getElementById("PERDISPLAY1").style.display="none";
//                document.getElementById("PERDISPLAY2").style.display="none";
//                document.getElementById("PERDISPLAY3").style.display="none";
//                document.getElementById("PERDISPLAY4").style.display="none";
//                document.getElementById("PERDISPLAY5").style.display="none";
//       }
//       if(s!=0){
//            document.getElementById("PASS").style.display="block";
//            document.getElementById("PASS2").style.display="block";
//          
//       }
//       else{
//           document.getElementById("PASS").style.display="none";
//            document.getElementById("PASS2").style.display="none";
//       }
//     
//       
    }   

</script>
    </body>
</html>
<?php } ?>