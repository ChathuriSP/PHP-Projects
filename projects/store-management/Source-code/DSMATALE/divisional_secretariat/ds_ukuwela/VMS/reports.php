<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($con,"utf8");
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
        <?php
    date_default_timezone_set('Asia/Colombo');
    $date=date('Y-m-d');
    $V_NO=0;
     $queryNO=mysqli_query($con,"select ID from vms_visitor where EnterDate like '$date%' order by ID DESC");
        $Count_NO=mysqli_num_rows($queryNO);
//        $NO=$fech_NO['ID'];
    if($queryNO){
        $V_NO=(int)$Count_NO+1;
    
    }
    ?>        
            </div>
            <div id="layoutSidenav_content">
               <main>
                    <div class="container-fluid">
                        <h4 class="mt-4 ">Visitors Info</h4>
                        <div class="card mb-4">
                          <div class="col-lg-12">
                              <div class="card-body">
                        <form method="post" enctype="multipart/form-data" class="form-horizontal" name="bwdatesreport" action="bwdates-reports-details.php">
                                            <p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>

   
                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="text-input" class=" form-control-label">From Date</label>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <input type="date" id="fromdate" name="fromdate" value="" class="form-control" >
                                                    
                                                </div>
                                                <div class="col col-md-2">
                                                    <label for="email-input" class=" form-control-label">&nbsp;&nbsp;&nbsp;To Date</label>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <input type="date" id="todate" name="todate" value="" class="form-control" >
                                                    
                                                </div>
                                            </div>
                                             <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="password-input" class=" form-control-label">Department</label>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                     <select id="department" name="department" placeholder="Department" class="form-control" required="" onchange="seachSubFun(this.value)">
                                                          <option value="0"> Department</option>
                                                         <?php
                                                            $query=mysqli_query($con,"select * from tbldepartments");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['id'].'">'.$fech_row['DepartmentName'].'</option>';
                                                            }                     
                                                        ?>
                                                    </select>
                                                    
                                                </div>
                                            </div>
                                            <div id="SUBJECTS">
                                             <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="password-input" class=" form-control-label">Whom to Meet</label>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <select id="whomtomeet" name="whomtomeet" placeholder="Whom to Meet" class="form-control">
                                                        <option value="0"> Whom to Meet</option>
                                                        v  <?php
                                                            $query=mysqli_query($con,"select * from tblsubject");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['sub_id'].'">'.$fech_row['sub_name'].'</option>';
                                                            } 
                                                        ?>
                                                        
                                                    </select>
                                                    
                                                </div>
                                            </div>
                                           </div>
                                            
                                        
                                       <p style="text-align: center;"><button type="submit" name="submit" id="submit" class="btn btn-primary btn-block">Search
                                        </button></p>
                                   
                                        </form>
                                    </div>
                            </div>  
                              
                            </div>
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
  <script>
     function seachSubFun(str) {
    if (str == "") {
        document.getElementById("SUBJECTS").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("SUBJECTS").innerHTML = this.responseText;
//                document.getElementById("sup_address").value()=this.responseText;
            }
        };
        xmlhttp.open("GET","search_subjects.php?dep_id="+str,true);
        xmlhttp.send();
    }
         
}
</script>
    </body>
</html>
<?php } ?>