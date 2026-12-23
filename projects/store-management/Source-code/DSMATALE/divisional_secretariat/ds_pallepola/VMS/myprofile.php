<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($con,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:/index.php');
}
else{
  $eid=$_SESSION['alogin']; 
if(isset($_POST['update']))
{
  date_default_timezone_set('Asia/Colombo');
//include('includes/connectiondb.php'); 
    
$empid=$_POST['empcode'];
$fname=$_POST['firstName'];
$nic=$_POST['nic'];   
$email=$_POST['email']; 
$password=md5($_POST['password']); 
$gender=$_POST['gender']; 
$dob=$_POST['birthdate']; 
$dob=date("Y-m-d",strtotime($dob)); 
    
$department=$_POST['department']; 
$designation=$_POST['designation']; 
$address=$_POST['address']; 

$mobileno=$_POST['mobileno']; 
$roleID=$_POST['role'];
    
    $filetemp=$_FILES['image']['tmp_name'];
                  $filename=$_FILES['image']['name'];
                  $filetype=$_FILES['image']['type'];
                  $filepath='assets/profile_images/'.$filename;
                  move_uploaded_file($filetemp, $filepath);
  
    
    if(!empty($filename)){
         $sqlADDEMP=mysqli_query($conn,"update tblemployees set FirstName='$fname',EmailId='$email',Gender='$gender', Dob='$dob', Department='$department',designation='$designation',Address='$address',Phonenumber='$mobileno',ImgFile='$filename',ImgFilePath='$filepath',ImgFileType='$filetype' where NIC='$eid'");
     
    }
    else{
        $sqlADDEMP=mysqli_query($conn,"update tblemployees set FirstName='$fname',EmailId='$email',Gender='$gender',Dob='$dob',Department='$department',designation='$designation',Address='$address',Phonenumber='$mobileno' where NIC='$eid'");
    }
    
     
    


if($sqlADDEMP)
{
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
        <title>Dashboard - SB Admin</title>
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
                        <h2 class="mt-2 ">My Profile</h2>
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">My Profile</li>
                        </ol>
                          <div class="col-lg-12">
                              <div class="card-body">
                                  
     <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo $error; htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <form id="example-form" method="post" name="addemp" enctype = "multipart/form-data">
                                            <div class="form-row">
                                               <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input type="file"  name="image" id="image"  onchange="loadFile(event)">
                                                        <img src="assets/profile_images/<?php echo htmlentities($result->ImgFile);  ?>" id="output"  width="100px" height="100px"/>
                                                    </div>
                                                </div>
                                                
                                              
                                            </div> 
                                            <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">First Name</label>
                                                        <input id="nic" name="nic" value="<?php echo htmlentities($result->NIC);?>" type="text" required hidden>
                                                       
                                                        <input class="form-control" id="firstName" name="firstName" value="<?php echo htmlentities($result->FirstName);?>" type="text" required>
                                                    </div>
                                                </div>
                                                     <div class="col-md-6">
                                                    <label class="small mb-1" for="email">Email</label>
                                                <input class="form-control " id="email" name="email" type="email" value="<?php echo htmlentities($result->EmailId);?>" />
                                                     
                                                </div>
                                            </div>
                                        
                                           
                                            <div class="form-row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="gender">Gender</label>
                                                    <select class="form-control" id="gender" name="gender" autocomplete="off">
                                                        <option value="<?php echo htmlentities($result->Gender);?>"> 
                                                            <?php echo htmlentities($result->Gender);?>
                                                        </option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                
                                                    </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group"><label class="small mb-1" for="birthdate">Date of Birth</label>
                                                        <input class="form-control" id="birthdate" name="birthdate" value="<?php echo $date;?>" type="date" /></div>
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">Department</label>
                                                        <select class="form-control" id="department"  name="department" autocomplete="off">
                                                          <?php 
                                                         $dep=$result->Department;
                                                         $sqlrdep = "SELECT DepartmentName,DepartmentCode from tbldepartments where DepartmentCode=:dep";
                                                         $queryrdep = $dbh -> prepare($sqlrdep);
                                                         $queryrdep->bindParam(':dep',$dep,PDO::PARAM_STR);
                                                         $queryrdep->execute();
                                                        $resultsrdep=$queryrdep->fetchAll(PDO::FETCH_OBJ);
                                                        foreach($resultsrdep as $resulttrdep)
                                                        {
                                                         $Department=$resulttrdep->DepartmentName;
                                                        }
                                                         ?>
                                                        <option value="<?php echo htmlentities($result->Department);?>"><?php echo $Department;?></option>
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
                                                        <label class="small mb-1" for="designation">Designation</label>
                                                       
                                                        <input class="form-control" id="designation" name="designation" type="text" value="<?php echo htmlentities($result->designation);?>" type="text" required>
                                                    </div>
                                                </div>
                                                     <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="address">Address</label>
                                                    
                                                        <input class="form-control" id="address" name="address" type="text" value="<?php echo htmlentities($result->Address);?>" type="text" required>
                                                    </div>
                                                </div>
                                                     <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="phone">Mobile</label>
                                                        <input class="form-control" id="phone" name="mobileno" type="tel" maxlength="10" value="<?php echo htmlentities($result->Phonenumber);?>" type="text" required>
                                                    </div>
                                                </div>
                                                     
                                            </div>
                                            
                                            <div class="form-group ">
<!--                                                <a class="btn btn-primary btn-block" href="login.html">Create Account</a>-->
                                                <input type="submit" name="update"  id="update" class="btn btn-primary btn-block" value="Change Your Profile">
<!--                                                <button type="submit" name="update"  id="update" class="btn btn-primary btn-block">UPDATE</button>-->
                                            </div>
                                        </form>
                                    </div>
                                   
                              
                            </div>
        <?php
    }}
        ?>
                        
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
    </body>
</html>
<?php } ?>