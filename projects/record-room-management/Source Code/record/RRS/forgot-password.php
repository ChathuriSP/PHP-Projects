<?php
session_start();
error_reporting(0);
include('includes/config.php');
// Code for change password 
if(isset($_POST['submit']))
    {
$username=$_POST['empid'];
$emailid=$_POST['emailid'];

        $sql ="SELECT id,NIC FROM tblemployees WHERE NIC=:username and EmailId=:emailid";
$query= $dbh -> prepare($sql);
$query-> bindParam(':username', $username, PDO::PARAM_STR);
$query-> bindParam(':emailid', $emailid, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
 if($query -> rowCount() > 0)
{   
     foreach ($results as $result) {
         $_SESSION['emplogin']=$result->NIC;
    $_SESSION['alogin']=$result->NIC;
     }
     
    header("location:resetpassword.php");
     
 }
    else{
        $msg="User name or password is incorrect";
    }
//$con="update login set Password=:newpassword where userName=:empid";
//$chngpwd1 = $dbh->prepare($con);
//$chngpwd1-> bindParam(':empid', $empid, PDO::PARAM_STR);
//$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
//$chngpwd1->execute();
//$msg="Your Password succesfully changed";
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
        <title>Forgot Password - WMS</title>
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
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Password Recovery</h3></div>
                                    <div class="card-body">
                                        <div class="small mb-3 text-muted">Enter your email address and User Name to reset your password.</div>
                                                                             
                                           <form  name="signin" method="post">
                                               <?php if($msg){?><div class="succWrap"><strong>Success </strong> : <?php echo htmlentities($msg); ?> </div><?php }?>
                                            <div class="form-group">
                                                <label class="small mb-1" for="empid">User Name</label>
                                                <input class="form-control py-4" id="empid" type="text" name="empid" class="validate" autocomplete="off" required  required placeholder="Enter your NIC" />
                                            </div>
                                            <div class="form-group">
                                                <label class="small mb-1" for="inputEmailAddress">Email</label>
                                                <input class="form-control py-4" id="password" type="email" class="validate" name="emailid"  required placeholder="Enter email address" required />
                                            </div>
                                            
                                            <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="index.php">Return to login</a>
                                                 <input type="submit" name="submit" value="Reset Password" class="btn btn-primary">
<!--                                                <a class="btn btn-primary" href="login.html"></a>-->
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
