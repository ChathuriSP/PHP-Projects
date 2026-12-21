<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:../index.php');
}
else{
// Code for change password 
if(isset($_POST['change']))
    {

$password=md5($_POST['password']);
$newpassword=md5($_POST['newpassword']);
$confirmpassword=md5($_POST['confirmpassword']);
$username=$_SESSION['alogin'];
    
    if($newpassword!=$confirmpassword){
        $error="You Entered Password is not matched";
    }
    else{
        
   
    $sql ="SELECT Password FROM login WHERE UserName=:username and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':username', $username, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() > 0)
{
$con="update login set Password=:newpassword where UserName=:username";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':username', $username, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
$msg="Your Password succesfully changed";
}
else {
$error="Your current password is wrong";    
}
}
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
            <div id="layoutSidenav_content">
               <main>
                    <div class="container-fluid">
                        <h2 class="mt-4 ">Change Password</h2>
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Change Password</li>
                        </ol>
                          <div class="col-lg-12">
                              <div class="card-body">
                                         <form sname="chngpwd" method="post">
                                          <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="bg-danger"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                            <div class="form-row">
                                              <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="cpassword">Current Password</label>
                                                        <input class="form-control" id="cpassword" type="password"  class="validate" autocomplete="off" name="password"  required />
                                                  </div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                              <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="password">New Password</label>
                                                        <input class="form-control" id="password" type="password" name="newpassword" class="validate" autocomplete="off" required/>
                                                  </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-row">
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="inputConfirmPassword">Confirm Password</label>
                                                        <input class="form-control" id="inputConfirmPassword" type="password" name="confirmpassword" class="validate" autocomplete="off" required />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                
                                                <button type="submit" name="change" class="btn btn-primary btn-block" onclick="return valid();">Change Password</button>
<!--                                                <a class="btn btn-primary btn-block" href="login.html">Create Account</a>-->

                                            </div>
                                        </form>
                                    </div>
                                   
                              
                            </div>
<!--
                        <div style="height: 100vh;"></div>
                        <div class="card mb-4"><div class="card-body">When scrolling, the navigation stays at the top of the page. This is the end of the static navigation demo.</div>
                        </div>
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
    </body>
</html>
<?php } ?>