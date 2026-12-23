<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
 date_default_timezone_set('Asia/Colombo');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - DOMS </title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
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
    
  <style>

  body {
    margin: 40px 10px;
    padding: 0;
    font-family: "Lucida Grande",Helvetica,Arial,Verdana,sans-serif;
    font-size: 14px;
  }

  #calendar {
    max-width: 900px;
    margin: 0 auto;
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
                
    <?php
    

  ////---------------------------------visitors Count -------------------------------------------- 
    
$empID=$_SESSION['alogin'];

    $suemp=mysqli_query($conn,"select * from tblemployees where NIC='$empID'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['EmpId'];
$EmpDep=$rowemp['Department'];
$roleId=$rowemp['roleId'];
    
 

    ?>
                
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
<!--                        <h3 class="mt-2">Dashboard</h3>-->
<!--
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
-->

                        <div class="row">
                            <div class="col-sm-12">
                             
                                <div class="card mb-4" >
             
                                    <div class="card-body"  >
                                   
                         
                                    </div>
                                </div>
              
                                </div>
                            
                        </div>
                    </div>
                </main>
     
                <?php
    include('includes/footer.php');
    
    ?>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<!--        <script src="assets/demo/chart-area-demo.js"></script>-->
<!--        <script src="assets/demo/chart-bar-demo.js"></script>-->
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
          <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
             

    </body>
</html>
<?php } ?>