<?php
session_start();
error_reporting(0);
include('includes/config.php');
 include('includes/connectiondb.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:/index.php');
}
else{
    $_SESSION['error_message']='';
    $error='';
$msg='';
  $eid=$_SESSION['alogin']; 
    
    
if(isset($_POST['update']))
{ 
  
  date_default_timezone_set('Asia/Colombo');
$nic=$_POST['nic'];   
$email=$_POST['email']; 

$address=$_POST['address']; 

$mobileno=$_POST['mobileno']; 
    
//    header('Content-Type: text/plain; charset=utf-8');

try {
   
    // Undefined | Multiple Files | $_FILES Corruption Attack
    // If this request falls under any of them, treat it invalid.
    if (
        !isset($_FILES['image']['error']) ||
        is_array($_FILES['image']['error'])
    ) {
        throw new RuntimeException('Invalid parameters.');
    }

    // Check $_FILES['upfile']['error'] value.
    switch ($_FILES['image']['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            throw new RuntimeException('No file sent.');
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException('Exceeded filesize limit.');
        default:
            throw new RuntimeException('Unknown errors.');
    }
    

    // You should also check filesize here.
    if ($_FILES['image']['size'] > 1000000) {
        throw new RuntimeException('Exceeded filesize limit.');
    }

    // DO NOT TRUST $_FILES['upfile']['mime'] VALUE !!
    // Check MIME Type by yourself.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    if (false === $ext = array_search(
        $finfo->file($_FILES['image']['tmp_name']),
        array(
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
        ),
        true
    )) {
        throw new RuntimeException('Invalid file format.');
    }

     $filename=sprintf('%s.%s',
            sha1_file($_FILES['image']['tmp_name']), $ext);
         
//    $filepath='assets/profile_images/'.$filename;
//                  move_uploaded_file($filetemp, $filepath);
    // You should name it uniquely.
//     DO NOT USE $_FILES['upfile']['name'] WITHOUT ANY VALIDATION !!
//     On this example, obtain safe unique name from its binary data.
    if (!move_uploaded_file(
        $_FILES['image']['tmp_name'],
        sprintf('assets/profile_images/%s.%s',
            sha1_file($_FILES['image']['tmp_name']),
            $ext
        )
    )) {
        throw new RuntimeException('Failed to move uploaded file.');
    }

//    echo 'File is uploaded successfully.';

} catch (RuntimeException $e) {

    echo $e->getMessage();

}
    
//    $error_types = array(
//    0 => 'There is no error, the file uploaded with success',
//    1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
//    2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
//    3 => 'The uploaded file was only partially uploaded',
//    4 => 'No file was uploaded',
//    6 => 'Missing a temporary folder',
//    7 => 'Failed to write file to disk.',
//    8 => 'A PHP extension stopped the file upload.',
//);
//   
//// Outside a loop...
//if ($_FILES['image']['error'] == 0) {
//                    $file_type = $_FILES['image']['type']; //returns the mimetype
//
//                $allowed = array("image/jpeg", "image/gif", "image/png");
//                if(!in_array($file_type, $allowed)) {
//                  $error_message = 'Only jpg, gif, and png files are allowed.';
//                $_SESSION['error_message']=$error_message;
//                header("Location:myprofile.php");
//
//
//                }else{
//                    unset($_SESSION['error_message']);
//                    
//                     
//                  $filename=$_FILES['image']['name'];
                  $filetype=$_FILES['image']['type'];
//                    $filetemp=$_FILES['image']['tmp_name'];
                  $filepath='assets/profile_images/'.$filename;
//                  move_uploaded_file($filetemp, $filepath);
//                }
//               
//    // here userfile is the name
//    // i.e(<input type="file" name="*userfile*" size="30" id="userfile">
//    echo $_FILES['image']['error'] ;
//} else {
//    $error_message = $error_types[$_FILES['image']['error']];
//    echo $error_message;
//    echo $_FILES['image']['error'];
//   
//}
//    
//    
   
    
    if(!empty($filename)){
         $sqlADDEMP=mysqli_query($conn,"update tblemployees set ImgFile='$filename',ImgFilePath='$filepath',ImgFileType='$filetype' where NIC='$eid'");
     
    }
    else{
        $sqlADDEMP=mysqli_query($conn,"update tblemployees set EmailId='$email',Address='$address',Phonenumber='$mobileno' where NIC='$eid'");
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
        <title>WMS - My Profile</title>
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
                                  
     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <form id="example-form" method="post" name="addemp" enctype = "multipart/form-data">
                                       <!--      <div class="col-md-4">
                                                    <div class="form-group">
                                                        <?php
//if(!empty($_SESSION['error_message'])){ echo $_SESSION['error_message'];}
    ?>
                                                        <input type="file"  name="image" id="image"  onchange="loadFile(event)">
                                                        
                                                        <img src="assets/profile_images/<?php //echo htmlentities($result->ImgFile);  ?>" id="output"  width="100px" height="100px"/>
                                                    </div>
                                                </div>-->
                                                
                                             
                                            <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">First Name</label>
                                                        <input id="nic" name="nic" value="<?php echo htmlentities($result->NIC);?>" type="text" required hidden>
                                                       
                                                        <input class="form-control" id="firstName" name="firstName" value="<?php echo htmlentities($result->FirstName);?>" type="text" required readonly>
                                                    </div>
                                                </div>
                                                     <div class="col-md-6">
                                                    <label class="small mb-1" for="email">Email</label>
                                                <input class="form-control " id="email" name="email" type="email" value="<?php echo htmlentities($result->EmailId);?>" />
                                                     
                                                </div>
                                            </div>
                                        
                                           
                                         
                                                 <div class="form-row">
                                                
                                                
                                                     <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="address">Address</label>
                                                    
                                                        <input class="form-control" id="address" name="address" type="text" value="<?php echo htmlentities($result->Address);?>" type="text" required>
                                                    </div>
                                                </div>
                                                     <div class="col-md-6">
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
//    unset($_SESSION['error_message']);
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