<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(isset($_POST['go']))
{
$ds=$_POST['ds'];
    
 switch ($ds) {
                     case 'DSY':
                        echo "<script type='text/javascript'> document.location = 'ds_yatawatta'; </script>";
                        break;
                    case 'DSP':
                       echo "<script type='text/javascript'> document.location = 'ds_pallepola'; </script>";
                        break;
                    case 'DSN':
                       echo "<script type='text/javascript'> document.location = 'ds_naula'; </script>";
                        break;
                    case 'DSL':
                        echo "<script type='text/javascript'> document.location = 'ds_laggala'; </script>";
                        break;
                    case 'DSD':
                        echo "<script type='text/javascript'> document.location = 'ds_dambulla'; </script>";
                        break;
                    case 'DSM':
                        echo "<script type='text/javascript'> document.location = 'ds_matale'; </script>";
                        break;
                    case 'DSR':
                        echo "<script type='text/javascript'> document.location = 'ds_rattota'; </script>";
                        break;
                    case 'DSA':
                        echo "<script type='text/javascript'> document.location = 'ds_ambanganga'; </script>";
                        break;
                    case 'DSG':
                        echo "<script type='text/javascript'> document.location = 'ds_galewela'; </script>";
                        break;
                    case 'DSU':
                        echo "<script type='text/javascript'> document.location = 'ds_ukuwela'; </script>";
                        break;
                    case 'DSW':
                        echo "<script type='text/javascript'> document.location = 'ds_wilgamuwa'; </script>";
                        break;
                                                                                                                 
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
        <meta charset="utf-8">
 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </head>
    <body  style="background-image:url(../assets/img/bg18.jpg);background-position: center;background-repeat: no-repeat;background-size: cover; ">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                          <div  class="row justify-content-center my-1">
                               <img src="../assets/img/logo.png" width="100" height="150">
                            </div>
                         <div  class="row justify-content-center">
                            <h3 class="text-center font-weight-bold my-2">
                                <b><font color="white" size='6px'> WELCOME !</font></b>
                                <br><b><font color="white" >INFORMATION MANAGEMENT SYSTEM</font></b>
                                  <br><b><font color="white">DIVISIONAL SECRETARIAT </font></b>
                                 
                             </h3>
                        </div>
<!--                        <div class="row justify-content-center">-->
                           
                               <form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data">
                  
                   
                                        <div class="form-row justify-content-center my-4">
                                                
                                                 <div class="col-md-8">
                                                 
                                                     <div class="input-group">
                                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                                         <select  id="ds" name="ds" class="form-control form-control-lg " required placeholder="Select Your Divisional Secretariat" style=" line-height: 5em; ">
                                                            <option value="0">Select Your Divisional Secretariat</option>
                                                            <option value="DSY">Divisional Secretariat Yatawatta</option>
                                                            <option value="DSP">Divisional Secretariat Pallepola</option>
                                                            <option value="DSN">Divisional Secretariat Naula</option>
                                                            <option value="DSL">Divisional Secretariat Laggala</option>
                                                            <option value="DSD">Divisional Secretariat Dambulla</option>
                                                            <option value="DSM">Divisional Secretariat Matale</option>
                                                            <option value="DSR">Divisional Secretariat Rattota</option>
                                                            <option value="DSA">Divisional Secretariat Ambanganga</option>
                                                            <option value="DSG">Divisional Secretariat Galewela</option>
                                                            <option value="DSU">Divisional Secretariat Ukuwela</option>
                                                            <option value="DSW">Divisional Secretariat Wilgamuwa</option>
                                                            
                                                            ?>
                                                           
                                                        </select>
                                                      <button type="submit" class="btn btn-primary" name="go" id="go"> &nbsp;Go&nbsp; </button>
                                                    </div>
                                                     <div class="input-group">
                                                     </div>
                                                </div>  
                                          
 
                                         </div> 
                            </form>
<!--                        </div>-->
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
