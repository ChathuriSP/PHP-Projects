<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(isset($_POST['signin']))
{
$uname=$_POST['username'];
$password=md5($_POST['password']);
$sql ="SELECT userName,Password,roleId,id FROM login WHERE userName=:uname and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':uname', $uname, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
  $results=$query->fetchAll(PDO::FETCH_OBJ);  

if($query->rowCount() > 0)
{
 foreach ($results as $result) {
    $status=$result->roleId;
    $_SESSION['eid']=$result->userName;
    $_SESSION['roleId']=$result->roleId;
   
  }
if($status==0)
{
$msg="Your account is Inactive. Please contact admin";
    
}
else if($status>0){
$_SESSION['emplogin']=$_POST['username'];
    $_SESSION['alogin']=$_POST['username'];
    
echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
}

else{
 
  echo "<script>alert('Invalid Details');</script>";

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
        <title>Login - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        <style>
        a:hover {
  background-color: yellow;
}
        </style>
    </head>
    <body  style="background-image:url(assets/img/imgbackground.png);">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                          <div  class="row justify-content-center my-4">
                               <img src="assets/img/logo.png" width="100" height="150">
                            </div>
                         <div  class="row justify-content-center">
                            <h3 class="text-center font-weight-bold my-4">
                                  <b><font color="white">DISTRICT SECRETARIATE - MATALE</font></b>
                                  <br><b><font color="white">දිස්ත්‍රික් ලේකම් කාර්යාලය - මාතලේ</font></b></h3>
                         
                            </div>
                         
                        <div class="row justify-content-center">
                           
                            <div class="col-lg-3" >
                                <a href="WMSDSM">
                                <div class="card shadow-lg border-0 rounded-lg mt-5" >
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">WMSDSM</h3></div>
                                    <div class="card-body">
                                      
                                    </div>
                                </div>
                                         </a>
                            </div>
                       
                            <div class="col-lg-3">
                                <a href="DOMS">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">DOMS</h3></div>
                                    <div class="card-body">
                                      
                                    </div>
                                </div>
                                    </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="VMS">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">VMS</h3></div>
                                    <div class="card-body">
                                      
                                    </div>
                                </div>
                                    </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="#">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">CMSDS</h3></div>
                                    <div class="card-body">
                                      
                                    </div>
                                </div>
                                    </a>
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
