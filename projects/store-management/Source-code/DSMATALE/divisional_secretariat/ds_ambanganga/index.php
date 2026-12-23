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
              
a:link {
  text-decoration: none;
}

a:visited {
  text-decoration: none;
}

a:hover {
  text-decoration: none;
}

a:active {
  text-decoration: none;
    
}
              .wordart {
  font-family: Arial, sans-serif;
  font-size: 2.7em;
  font-weight: bold;
                  text-align: center;
  position: relative;
  z-index: 1;
  display: inline-block;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

/*
.wordart {
  font-family: Arial, sans-serif;
  font-size: 4em;
  font-weight: bold;
  position: relative;
  z-index: 1;
  display: inline-block;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}
*/

.wordart.blues .text {
    font-family: Impact, sans-serif;
    color: #24c0fd;
    -webkit-text-stroke: 0.01em #d8e2eb;
    filter: progid:DXImageTransform.Microsoft.Glow(Color=#d8e2eb,Strength=1);
    text-shadow: 0.13em -0.13em 0px #d8e2eb;
    letter-spacing: -0.05em;
}
        </style>
    </head>
    <body  style="background-image:url(assets/img/bg17.jpg); background-position: center;background-repeat: no-repeat;background-size: cover; ">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                          <div  class="row justify-content-center my-1">
                               <img src="assets/img/logo.png" width="100" height="150">
                            </div>
                         <div  class="row justify-content-center">
                            <h3 class="text-center font-weight-bold my-2">
                                  <b><font color="white" size='6px'>INFORMATION MANAGEMENT SYSYTEM</font></b>
                                  <br><b><font color="white">DIVISIONAL SECRETARIAT - YATAWATTA</font></b>
                                  <br><b><font color="white"> ප්‍රාදේශීය ලේකම් කාර්යාලය - අඹන්ගඟකෝරලේ</font></b></h3>
                         
                            </div>
                         
                        <div class="row justify-content-center">
                           
                            <div class="col-lg-3" >
                                <a href="WMSDSM">
                                <div class="card shadow-lg border-0 rounded-lg mt-4" >
                                    <div class="card-header wordart blues"><span class="text">WMSDSM</span></div>
<!--                                    <div class="card-body" style="background-color:#ff9082">-->
                                   <div class="card-body" style="background-color:#8a97a5">
                                    </div>
                                </div>
                                         </a>
                            </div>
                       
                            <div class="col-lg-3">
                                <a href="DOMS">
                                <div class="card shadow-lg border-0 rounded-lg mt-4">
                                   <div class="card-header wordart blues"><span class="text">DOMS</span></div>
<!--                                    <div class="card-body" style="background-color:#ff9082">-->
                                   <div class="card-body" style="background-color:#8a97a5">
                                      
                                    </div>
                                </div>
                                    </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="VMS">
                                <div class="card shadow-lg border-0 rounded-lg mt-4">
                                    <div class="card-header wordart blues"><span class="text">VMS</span></div>
<!--                                    <div class="card-body" style="background-color:#ff9082">-->
                                   <div class="card-body" style="background-color:#8a97a5">
                                      
                                    </div>
                                </div>
                                    </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="#">
                                <div class="card shadow-lg border-0 rounded-lg mt-4">
                                   <div class="card-header wordart blues"><span class="text">CMSDS</span></div>
<!--                                    <div class="card-body" style="background-color:#ff9082">-->
                                   <div class="card-body" style="background-color:#8a97a5">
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
