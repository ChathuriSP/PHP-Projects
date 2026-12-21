<?php
session_start();
error_reporting(0);
include('includes/config.php');
// Code for change password 
if(isset($_POST['change']))
    {

//$password=md5($_POST['password']);
$newpassword=md5($_POST['newpassword']);
$confirmpassword=md5($_POST['confirmpassword']);
$username=$_SESSION['alogin'];
    
    if($newpassword!=$confirmpassword){
        $error="You Entered Password is not matched";
    }
    else{
        
//   
//    $sql ="SELECT Password FROM login WHERE UserName=:username and Password=:password";
//$query= $dbh -> prepare($sql);
//$query-> bindParam(':username', $username, PDO::PARAM_STR);
//$query-> bindParam(':password', $password, PDO::PARAM_STR);
//$query-> execute();
//$results = $query -> fetchAll(PDO::FETCH_OBJ);
//if($query -> rowCount() > 0)
//{
$con="update login set Password=:newpassword where userName=:username";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':username', $username, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
        if($con){
$msg="Your Password succesfully changed";
}
else {
$error="Somthing Error";    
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
        <title>Forgot Password -EMS</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
    </head>
    <body  style="background-image:url(assets/img/imgbackground.png);">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                    <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Change Password </h3></div>
                                    <div class="card-body">
                                                                             
                                           <form class="col s12" name="signin" method="post">
                                               <?php if($error){?><div class="br-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="bg-primary"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                          
                                               <div class="form-group">
                                                <label class="small mb-1" for="password">New Password</label>
                                                        <input class="form-control" id="password" type="password" name="newpassword" class="validate" autocomplete="off" required/>
                                            </div>
                                            <div class="form-group">
                                                 <label class="small mb-1" for="inputConfirmPassword">Confirm Password</label>
                                                        <input class="form-control" id="inputConfirmPassword" type="password" name="confirmpassword" class="validate" autocomplete="off" required />
                                            </div>
                                            
                                            <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="index.php">Return to login</a>
                                                  <button type="submit" name="change" class="btn btn-primary" onClick="return valid();">Change Password</button>
                                            </div>
                                        </form>
                                    </div>
<!--
                                    <div class="card-footer text-center">
                                        <div class="small"><a href="register.html">Need an account? Sign up!</a></div>
                                    </div>
-->
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
               <?php
    include('includes/footer.php');
    
    ?>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
