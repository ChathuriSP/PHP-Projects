<?php
session_start();
error_reporting(0);
include('includes/config.php');
 include('includes/connectiondb.php');
if(strlen($_SESSION['emplogin'])==0)
    {   
header('location:../index.php');
}
else{
    date_default_timezone_set('Asia/Colombo');
if(isset($_POST['addEMP']))
{
  
//include('includes/connectiondb.php'); 
    
$empid=$_POST['empcode'];
$fname=$_POST['firstName'];
$nic=$_POST['nic'];   
$email=$_POST['email']; 
$password=md5($_POST['password']); 
$gender=$_POST['gender']; 
$dob=$_POST['dob']; 
$department=$_POST['department']; 
$designation=$_POST['designation']; 
$address=$_POST['address']; 
$city=$_POST['city']; 
$appdate=$_POST['appdate']; 
$supervise=$_POST['supervice']; 

$mobileno=$_POST['mobileno']; 
$roleID=$_POST['role']; 

     $sqlADDEMP=mysqli_query($conn,"INSERT INTO tblemployees(EmpId,FirstName,NIC,EmailId,Gender,Dob,Department,designation,DateofAppointment,Address,City,Phonenumber,roleId,supervise) VALUES('$empid','$fname','$nic','$email','$gender','$dob','$department','$designation','$appdate','$address','$city','$mobileno','$roleID','$supervise')");
     
    
  
if($sqlADDEMP)
{
      $sqllogin=mysqli_query($conn,"INSERT INTO login(EmpId,userName,Password,roleId) VALUES('$empid','$nic','$password','$roleID')");
    

    
  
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
                     
                     $sqlper=mysqli_query($conn,"INSERT INTO tblpermission(NIC,perRoleId,perModule,perId) VALUES('$nic','$roleID','$perModule','$permID')");
                     
                 }
$msg="Employee record added Successfully";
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
        <title>Add Employee - WMS</title>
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
            
        <?php 
$eid=$_SESSION['alogin'];
$sql = "SELECT * from tblemployees where NIC=:eid";
$query = $dbh -> prepare($sql);
$query -> bindParam(':eid',$eid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
    foreach($results as $result)
        $date=$result->Dob;
        $date=date("Y-m-d",strtotime($date));
{  
    
    ?>
            <div id="layoutSidenav_content">
               <main>
                    <div class="container-fluid">
                        <h2 class="mt-2 ">Add Employee</h2>
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active"> Employee Info</li>
                        </ol>
                          <div class="col-lg-12">
                              <div class="card-body">
                                  
     <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <form id="needs-validation" method="post" name="addemp" enctype = "multipart/form-data">
                                        
                                            <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="validationCustom01">Employee ID(Must be unique)</label>
                                                        <input class="form-control " name="empcode" id="validationCustom01"  type="text" required>
                                                        <div class="invalid-feedback">
                                                           Please provide Employee ID
                                                          </div>
                                                    </div>
                                                </div>  
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">Employee Name</label>
                                                    
                                                        <input class="form-control" id="firstName" name="firstName"type="text" required>
                                                    </div>
                                                </div>
                                                     
                                            </div>  
                                            <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="nic">Employee NIC</label>
                                                        <input class="form-control" name="nic" id="nic" type="text" autocomplete="off" required>
                                                    </div>
                                                </div>  
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="email">Email</label>
                                                    
                                                        <input class="form-control" name="email" type="email" id="email" onBlur="checkAvailabilityEmailid()" autocomplete="off" required>
                                                    </div>
                                                </div>
                                                     
                                            </div>
                                          <div class="form-row">
                                                
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">Role</label>
                                                      
                                                    <select  class="form-control" id="role" name="role" autocomplete="off" onchange="hideId()">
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
                                                
                                                     
                                            </div>   
                                            <div class="form-row">
                                                
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">Supervicing Officer</label>
                                                      
                                                    <select  class="form-control" id="supervice" name="supervice" autocomplete="off" >
                                                        <option value="0">Supervising Officer</option>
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
   <!--------------/Permissions----------------------------------->                                          
                                            <div class="form-row">
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="email">Designation</label>
                                                    
                                                        <input class="form-control" id="designation" name="designation" type="text" autocomplete="off" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">Department</label>
                                                     <select  class="form-control" name="department" autocomplete="off">
                                                        <option value="">Department</option>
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
                                               
                                                 </div>
                                            
                                                 <div class="form-row">
                                                      <div class="col-md-4">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="gender">Date of First Appointment</label>
                                                  
                                                        <input id="appdate" name="appdate" type="date" class="form-control" autocomplete="off" >
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="birthdate">Date of Birth</label>
                                                        <input class="form-control" id="birthdate" name="dob" type="date" /></div>
                                                </div>
                                                       <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="gender">Gender</label>
                                                        
                                                        <select class="form-control" name="gender" autocomplete="off">
                                                        <option value="">Gender</option>                                          
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                 
                                              
                                            </div>    
                                            <div class="form-row">
                                                           <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="phone">Mobile</label>
                                                        <input class="form-control" id="phone" name="mobileno" type="tel" maxlength="10" autocomplete="off" required>
                                                    </div>
                                                </div>
                                                     
                                                     <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="address">Address</label>
                                                    
                                                        <input class="form-control" id="address" name="address" type="text" autocomplete="off" required>
                                                    </div>
                                                </div>
                                              
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="city">City</label>
                                                    
                                                        <input class="form-control" id="city" name="city" type="text"  required>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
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
                                           
                                            <div class="form-group ">
<!--                                                <a class="btn btn-primary btn-block" href="login.html">Create Account</a>-->
                                                <input type="submit" name="addEMP"  id="add" class="btn btn-primary btn-block" value="ADD NEW EMPLOYEE">
<!--                                                <button type="submit" name="update"  id="update" class="btn btn-primary btn-block">UPDATE</button>-->
                                            </div>
                                        </form>
                                    </div>
                                   <script src="js/adcontrol.js"></script>
                              
                            </div>
        <?php
    }}
        ?>
                        <script src="js/adcontrol.js"></script>
                        
<!--
                        <div style="height: 100vh;"></div>
                        <div class="card mb-4"><div class="card-body">When scrolling, the navigation stays at the top of the page. This is the end of the static navigation demo.</div></div>
-->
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
          
          if(s!=0 && s<=4){

              document.getElementById("PERDISPLAY1").style.display="block";
              document.getElementById("PERDISPLAY2").style.display="none";
              document.getElementById("PERDISPLAY3").style.display="none";
             
          }
          else if(s!=0 && s==7){

                document.getElementById("PERDISPLAY1").style.display="none";
                document.getElementById("PERDISPLAY2").style.display="block";
                document.getElementById("PERDISPLAY3").style.display="none";
              
              }
       else if(s!=0 && s==8){

                document.getElementById("PERDISPLAY1").style.display="none";
                document.getElementById("PERDISPLAY2").style.display="none";
                document.getElementById("PERDISPLAY3").style.display="block";
              
              }
       else if(s!=0 && s==12){

                document.getElementById("PERDISPLAY1").style.display="none";
                document.getElementById("PERDISPLAY2").style.display="none";
                document.getElementById("PERDISPLAY3").style.display="none";
                document.getElementById("PERDISPLAY4").style.display="block";
              
              }
       else if(s!=0 && s==10){

                document.getElementById("PERDISPLAY1").style.display="none";
                document.getElementById("PERDISPLAY2").style.display="none";
                document.getElementById("PERDISPLAY3").style.display="none";
                document.getElementById("PERDISPLAY4").style.display="none";
                document.getElementById("PERDISPLAY5").style.display="block";
              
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