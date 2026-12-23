<?php
session_start();
error_reporting(0);

include('includes/config.php');
include('includes/connectiondb.php');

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
      
        $sqlloginch=mysqli_query($conn,"SELECT * FROM login where EmpId='$empid'");
    $selrow=mysqli_num_rows($sqlloginch);
    if($selrow>0){
        $sqllogin=mysqli_query($conn,"UPDATE login SET userName='$nic',Password=md5('$nic'),roleId='$roleID' where EmpId='$empid'");
     
    }
    else{
        $sqllogin=mysqli_query($conn,"INSERT INTO login(EmpId,userName,Password,roleId) VALUES('$empid','$nic',md5('$nic'),'$roleID')");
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
                     
                     $sqlper=mysqli_query($conn,"INSERT INTO tblpermission(NIC,perRoleId,perModule,perId) VALUES('$nic','$roleID','$perModule','$permID')");
                     
                 }
$msg="Employee record added Successfully";
}
else 
{
$error="Something went wrong. Please try again";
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
        <title>Employee - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
<!--        <link href="css/styles2.css" rel="stylesheet" />-->
        
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        

	<script type="text/javascript">
        $(document).ready(function() {
	$('#example').DataTable();
} );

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
                           <h4 class="mt-4 ">Employee</h4>
                        <div class="bs-example">
                           
                        <button class="btn btn-sm btn-success" onclick="ADDEMP();" >+ Add Employee</button>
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
        $date=$result->Dob;
        $date=date("Y-m-d",strtotime($date));
    }}
    
    ?>                 
                        <div class="card mb-4"  id="addEMPLOYEE" style="display: none">
                            <div class="col-lg-12">
                              <div class="card-body">
                                  
     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <form id="needs-validation" method="post" name="addemp" enctype = "multipart/form-data">
                                        
                                            <div class="form-row">
                                                
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="validationCustom01">Employee ID(Must be unique)</label>
                                                        <input class="form-control " name="empcode" id="validationCustom01"  type="text" required>
                                                        <div class="invalid-feedback">
                                                           Please provide Employee ID
                                                          </div>
                                                    </div>
                                                </div>  
                                                 <div class="col-md-7">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">Employee Name</label>
                                                    
                                                        <input class="form-control" id="firstName" name="firstName"type="text" required>
                                                    </div>
                                                </div>
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="nic">Employee NIC</label>
                                                        <input class="form-control" name="nic" id="nicId" type="text" required >
                                                    </div>
                                                     <div id="msg">
                                                     </div>
                                                </div>  
                                                     
                                            </div>  
                                            <div class="form-row">
                                                 
                                                 <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="email">Email</label>
                                                    
                                                        <input class="form-control" name="email" type="email" id="email" onBlur="checkAvailabilityEmailid()" autocomplete="off" >
                                                    </div>
                                                </div>
                                                  <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">Role</label>
                                                      
                                                    <select  class="form-control" id="role" name="role" autocomplete="off" onchange="hideId()">
                                                        <option value="0">Role</option>
                                                        <?php $sql = "SELECT * from tblrole order by roleDesc";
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
                                                        <label class="small mb-1" for="role">Supervicing Officer</label>
                                                      
                                                    <select  class="form-control" id="supervice" name="supervice" autocomplete="off" >
                                                        <option value="0">Supervising Officer</option>
                                                        <?php $sqlsu = "SELECT * from tblemployees WHERE roleId<6 || roleId=12";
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
                                                <input type="submit" name="addEMP"  id="add" class="btn btn-primary btn-sm" value="ADD NEW EMPLOYEE">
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
                                            <th>Full Name</th>
                                            <th>Department</th>
                                            <th>Designation</th>
                                             <th>Status</th>
                                    
<!--                                            <th>Action</th>-->
                                            
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                           <?php 
    if($depEMP=='PL003'){
         $sql = "SELECT EmpId,FirstName,Department,roleId,RegDate,id,designation from tblemployees where Department='PL003' and roleId<>1000";
    }
    else if($depEMP!='PL003'){
    $sql = "SELECT EmpId,FirstName,Department,roleId,RegDate,id,designation from tblemployees where Department<>'PL003' and roleId<>1000";
    }
//     $sql = "SELECT EmpId,FirstName,Department,roleId,RegDate,id,designation from tblemployees where roleId<>1000";
//    
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               
    $dep=$result->Department;
                                            $querydep=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$dep'");
                                                      $fech_rowdep=mysqli_fetch_array($querydep);                    
                                            
                                            ?>  
                                        <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                           
                                            <td><a href="editemployee.php?empid=<?php echo htmlentities($result->id);?>"><?php echo htmlentities($result->FirstName);?>&nbsp;(<?php echo htmlentities($result->EmpId);?>)</a>
                                                </td>
                                            <td><?php echo $fech_rowdep['DepartmentShortName'];?></td>
                                            <td><?php echo htmlentities($result->designation);?></td>
                                            <?php 

    
    $stats=$result->roleId;?>
                                         

                                             
                                            <td align="center">
<!--                                                <a href="editemployee.php?empid=<?php //echo htmlentities($result->id);?>"><i class="fa fa-edit"></i></a>-->
                                        <?php if($result->roleId==0)
                                            {
                                                ?>
                                                <a href="editemployee.php?empid=<?php echo htmlentities($result->id);?>" onclick="return confirm('Are you sure you want active this Employee? then set a role');"  class="badge badge-danger">Inactive </a>
                                                    <?php } else {?>

                                             <a href="editemployee.php?empid=<?php echo htmlentities($result->id);?>" onclick="return confirm('Are you sure you want Inactive this Employee? then remove the role');" class="badge badge-primary">Active</a>
                                            <?php } ?> 
                                                </td>
                            </tr>
                                         <?php $cnt++;} }?>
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
       else if(s!=0 && s==11){

                document.getElementById("PERDISPLAY1").style.display="block";
                document.getElementById("PERDISPLAY2").style.display="none";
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