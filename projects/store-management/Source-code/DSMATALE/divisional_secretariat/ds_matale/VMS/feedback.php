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
    if(isset($_POST['submit']))
  {

$cvmsaid=$_SESSION['alogin'];
    $fullname=$_POST['fullname'];
 $nic=$_POST['nic'];

$job=$_POST['job'];
$service=$_POST['service'];
$feedback=$_POST['feedback'];

 $query=mysqli_query($con,"select * from vms_meet where nic='$nic' order by id DESC");

$fech_row=mysqli_fetch_array($query);

       
            $query2=mysqli_query($con,"update vms_meet set job='$job',service='$service',other='$feedback' where id='".$fech_row['id']."'");

    

    if ($query2) {
    $msg="Visitors Detail has been added.";
      
     
      }
  else
    {
      $error="Something Went Wrong. Please try again";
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
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
          <style>
    .table td{
    	padding: 0.2rem !important;
        font-size: 13px;
       
    }
    .table th{
    	padding: 0.25rem !important;
        font-size: 13px;
        
    }
    .table-responsive{
        font-size: 13px;
    }
    .bs-example{
    	margin: 20px;
    }
</style>
    </head>
    <body class="sb-nav-fixed" onKeyPress="return keyPressed(event)">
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
                        <h5 class="mt-4 "><strong>New Visitor No:&nbsp;&nbsp;&nbsp;<?php echo $V_NO;?> </strong> </h5>
                                             
                         <div class="card mb-4"  style="background-color:#35b6d4">
                          <div class="col-lg-12">
                              <div class="card-body">
                                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                   
                                            <div class="form-row">
                                                
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1">NIC</label>
                                                        <input type="text" id="nic" name="nic" placeholder="National Identity Card No" class="form-control" required="" onchange="seachVDetail(this.value)" tabindex="1" >
                                                     </div>
                                                </div>
                                            </div>
                                           
                                            <div id="VDETAIL">
               
                                            </div>
                                              <div style="background-color:#e9e9ed" class="col col-md-12">
                                            <div class="row form-group">
                                             <div class="col col-md-6">
                                                    <label for="password-input" class="small mb-1"><b>JOB</b></label>
                                                </div>
                                                <div class="col col-md-6">
                                                    <label for="password-input" class="small mb-1"><b>Service Satisfaction</b></label>
                                                </div>
                                            </div>
                                              <div class="row form-group">
                                            
                                                <div class="col-12 col-md-2" align="center">
                                                   <input type="radio" name="job" id="job" value="Completed" > Completed
                                                 
                                                </div>
                                                <div class="col-12 col-md-2" align="center">
                                            
                                                   <input type="radio" name="job" id="job" value="Not Completed"> Not Completed
                                                </div>
                                                  <div class="col-12 col-md-2" align="center">
                                            
                                                </div>
                                                  <div class="col-12 col-md-2" align="center">
                                                <input type="radio" name="service" id="job"  value="Excellent"> Excellent
                                                </div>
                                                  <div class="col-12 col-md-2" align="center">
                                                <input type="radio" name="service" id="job"  value="Good"> Good
                                                </div>
                                                  <div class="col-12 col-md-2" align="center">
                                                <input type="radio" name="service" id="job"  value="Bad"> Bad
                                                </div>
                                                
                                            </div> 
                                             <div class="row form-group">
                                             <div class="col col-md-6">
                                                    <label for="password-input" class="small mb-1"><b>OTHER COMMENTS</b></label>
                                                </div>
                                              
                                            </div>
                                            <div class="row form-group">
                                             
                                                <div class="col-12 col-md-8" align="center">
                                                   <textarea name="feedback" id="feedback" rows="2" placeholder="Enter Visitor Comment..." class="form-control" tabindex="2" ></textarea>
                                                   
                                                </div>
                                                <div class="col col-md-3">
                                                    <button type="submit" name="submit" id="submit" class="btn btn-primary ">Update Visitor Feedback
                                                            </button>
                                                </div>
                                            </div>
                                                  <br>
                                            </div>

                                           
                                        </form>
                                    </div>
                              
                             </div>
                              
                            </div> 
                    </div>
                                   <div class="row">
                    <div class="col-sm-12">
                    
                                                <div class="card-body">
                                <div class="table-responsive">
                                     <?php if($msg){?><div id="msg" class="succWrap" btn-success><strong>SUCCESS</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>

                                        <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            
                       <th>#</th>
            <th>NIC</th>
                  <th>Full Name</th>
              
              <th>Department</th>
              <th>Subject</th>
              <th>Whom to Meet</th>
               
              <th>ReasontoMeet</th>
              
              <th>EnterDate</th>
              <th>Job</th>
              <th>Service</th>
              <?php
                    if($_SESSION['alogin']=='VMSadmin'){
                        ?>
<!--                   <th>Action</th>-->
                <?php
                    }
                    ?>
                </tr>
                                        
                                        </thead>
                                        
                                       <tbody>
                                         <?php
$ret=mysqli_query($con,"select * from vms_visitor as v,vms_meet as vm, tblsubject as s where vm.nic=v.nic and vm.sub_id=s.sub_id  order by vm.EnterDate DESC");
$num=mysqli_num_rows($ret);
if($num>0){
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    
        
    
$su=mysqli_query($con,"select *from tblsubject where id='".$row['sub_id']."'");
    $rowsub=mysqli_fetch_array($su);
    
    $suemp=mysqli_query($con,"select * from tblemployees where EmpId='".$rowsub['emp_no']."'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['NIC'];
$EMP_Name=$rowemp['FirstName'];
    
$de=mysqli_query($con,"select *from tbldepartments where id='".$row['dep_id']."'");
    $rowdep=mysqli_fetch_array($de);

?>

              
                <tr>
                  <td><?php echo $cnt;?></td>
                    <td><?php  echo $row['nic'];?></td>
                  <td><?php  echo $row['FullName'];?></td>
                  <td><?php  echo $rowdep['DepartmentName'];?></td>
                  <td><?php  echo $rowsub['sub_name'];?></td>
                  <td><?php  echo $EMP_Name;?></td>
                <td><?php  echo $row['ReasontoMeet'];?></td>
                  <td><?php  echo $row['EnterDate'];?></td>
                  <td><?php echo $row['job']; ?>  </td>
                  <td><?php echo $row['service']; ?>  </td>
          
                </tr>
                 <?php
                $cnt=$cnt+1;
} } else { ?>
  <tr>
    <td colspan="8"> No record found against this search</td>

  </tr>
   
<?php } ?>
                                        
                                        </tbody>
                                              
                                    </table>
                                    </div>
                              
                        </div></div>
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
        <script>
     function seachVDetail(str2) {
    if (str2 == "") {
        document.getElementById("VDETAIL").innerHTML = "";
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
                document.getElementById("VDETAIL").innerHTML = this.responseText;
//                document.getElementById("sup_address").value()=this.responseText;
            }
        };
        xmlhttp.open("GET","search_visitor_to_feedback.php?nic="+str2,true);
        xmlhttp.send();
    }
         
}
</script>  
        <script>
//        
//        function keyPressed(e)
//{
//     var key;      
//     if(window.event)
//          key = window.event.keyCode; //IE
//     else
//          key = e.which; //firefox      
//
//     return (key != 13);
//}
        </script>
        <script>
        jQuery.extend(jQuery.expr[':'], {
    focusable: function (el, index, selector) {
        return $(el).is('a, button, :input, [tabindex]');
    }
});

$(document).on('keypress', 'input,select', function (e) {
    if (e.which == 13) {
        e.preventDefault();
        // Get all focusable elements on the page
        var $canfocus = $(':focusable');
        var index = $canfocus.index(document.activeElement) + 1;
        if (index >= $canfocus.length) index = 0;
        $canfocus.eq(index).focus();
    }
});
        
        </script>
    </body>
</html>
<?php } ?>