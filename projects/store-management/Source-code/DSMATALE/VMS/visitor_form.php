<?php
session_start();
//error_reporting(0);
include('includes/config.php');
 include('includes/connectiondb.php');
include_once('../sms/ESMSWS.php');
include_once('../sms/pass.php');

mysqli_set_charset($con,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
    $error='';
$msg='';
    date_default_timezone_set('Asia/Colombo');
    $date=date('Y-m-d');
    $V_NO=0;
     $queryNO=mysqli_query($con,"select ID from vms_meet where EnterDate like '$date%' order by ID DESC");
        $Count_NO=mysqli_num_rows($queryNO);
//        $NO=$fech_NO['ID'];
    if($queryNO){
        $V_NO=(int)$Count_NO+1;
    
    }
   

    if(isset($_POST['submit']))
  {

$cvmsaid=$_SESSION['alogin'];
    $fullname=$_POST['fullname'];
 $nic=$_POST['nic'];

$mobnumber=$_POST['mobilenumber'];
$gsdivision=$_POST['gsdivision'];
//$email='';
$add=$_POST['address'];
$whomtomeet=$_POST['whomtomeet'];
$department=$_POST['department'];
$reasontomeet=$_POST['reasontomeet'];
$Institute=$_POST['institute'];
        
        
        $querySe=mysqli_query($con,"select * from vms_visitor where nic='$nic'");
$rowcount=mysqli_num_rows($querySe);
        
$queryREAS=mysqli_query($con,"select * from vms_reasons where reasons='$reasontomeet'");
        $rowcountREAS=mysqli_num_rows($queryREAS);

    if($rowcountREAS==0){
         $queryre=mysqli_query($con,"insert into vms_reasons(reasons) value('$reasontomeet')");
    
    }

        if($rowcount==0){
              $query=mysqli_query($con,"insert into vms_visitor(FullName,nic,MobileNumber,Institute,gs_division,Address) value('$fullname','$nic','$mobnumber','$Institute','$gsdivision','$add')");
        
            $query2=mysqli_query($con,"insert into vms_meet(nic,dep_id,sub_id,ReasontoMeet) value('$nic','$department','$whomtomeet','$reasontomeet')");
        }
        else{
          
             $query2=mysqli_query($con,"insert into vms_meet(nic,dep_id,sub_id,ReasontoMeet) value('$nic','$department','$whomtomeet','$reasontomeet')");
        }
    
    


    if ($query2) {
         $searchsub=mysqli_query($con,"select * from tblsubject where sub_id='$whomtomeet'");
        $rowsssub=mysqli_fetch_array($searchsub);
        $subemp=$rowsssub['emp_no'];
        
        $EEsearchsub=mysqli_query($con,"select * from tblemployees where EmpId='$subemp'");
        $EErowsssub=mysqli_fetch_array($EEsearchsub);
        $EEsubemp=$EErowsssub['FirstName'];
        $EEsubempMoble=$EErowsssub['Phonenumber'];
        
        $DDDEEsearchsub=mysqli_query($con,"select * from tbldepartments where id='$department'");
        $DDDEErowsssub=mysqli_fetch_array($DDDEEsearchsub);
        $DDDEEsubemp=$DDDEErowsssub['DepartmentName'];

 $visitorsms='REFERENCE NO : '.$V_NO.'   YOUR NIC : '.$nic.'  OBA YA YUTHU ANSHAYA : '.$DDDEEsubemp.'  OBA HAMUWIYAYUTHU NIDHARIYA : '.$EEsubemp;    
 $empsms='You have a visitor for '.$reasontomeet;    
    
$session=createSession('',$smsuser,$smspwd,'');
$sts=sendMessages($session,'GA MATALE',$visitorsms,array($mobnumber),0); // 1 for promotional messages, 0 for normal message 
$sts=sendMessages($session,'GA MATALE',$empsms,array($EEsubempMoble),0); // 1 for promotional messages, 0 for normal message 
closeSession($session);
      
    $msg="Visitors Detail has been added.";
       header("Location: visitor_form.php");
     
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
                        <h5 class="mt-4 " ><strong>New Visitor No:&nbsp;&nbsp;&nbsp;<?php echo $V_NO;?> </strong> </h5>
                                             
                         <div class="card mb-4"  style="background-color:#f7da78">
                          <div class="col-lg-12">
                              <div class="card-body" >
                                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                   
                                            <div class="form-row">
                                                
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1">NIC</label>
                                                        <input type="text" id="nic" name="nic" placeholder="National Identity Card No" class="form-control" required="" onchange="seachVDetail(this.value)">
                                                     </div>
                                                </div>
                                            </div>
                                           
                                            <div id="VDETAIL">
                                            <div class="row form-group">
                                                <div class="col col-md-1">
                                                    <label for="text-input" class="small mb-1"> Visitor Name</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="fullname" name="fullname" placeholder="Full Name" class="form-control" required="">
                                                    
                                                </div>
                                                 <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Mobile Number</label>
                                                </div>
                                                <div class="col-12 col-md-2">
                                                    <input type="text" id="mobilenumber" name="mobilenumber" placeholder="Mobile Number" class="form-control" maxlength="10" required="">
                                                    
                                                </div>
                                                 <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">GN Division</label>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <input type="text" id="gsdivision" name="gsdivision" placeholder="Gramaniladhari division" class="form-control"  required="">
                                                    
                                                </div>
                                            </div> 
                                           
                                           <div class="row form-group">
                                                <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">Institute</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <input type="text" id="institute" name="institute" placeholder="Institute" class="form-control" required="">
                                                    
                                                </div>
                                               <div class="col col-md-1">
                                                    <label for="textarea-input" class="small mb-1">Address</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <textarea name="address" id="address" rows="1" placeholder="Enter Visitor Address..." class="form-control" required=""></textarea>
                                                </div>
                                            </div>
                                           
                                       
                                             
                                            
                                            </div>
                                                <div class="row form-group">
                                               
                                                    <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Department</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                     <select id="department" name="department" placeholder="Department" class="form-control" required="" onchange="seachSubFun(this.value)">
                                                          <option value="0"> Division</option>
                                                         <?php
                                                            $query=mysqli_query($con,"select * from tbldepartments");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['id'].'">'.$fech_row['DepartmentName'].'</option>';
                                                            }                     
                                                        ?>
                                                    </select>
                                                    
                                                </div>
                                                   <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Reason To Meet</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <input type="text" list="reasontomeet" name="reasontomeet" class="form-control" />
                                                        <datalist id="reasontomeet">
                                                         <?php
                                                            $queryre=mysqli_query($con,"select * from vms_reasons");
                                                            while($fech_rowre=mysqli_fetch_array($queryre)){
                                                                echo'<option>'.$fech_rowre['reasons'].'</option>';
                                                            }                     
                                                        ?>
                                                          
                                                     </datalist>
                                                    
                                                </div>
                                            </div>
                                             <div class="row form-group">
                                               
                                                    <div id="SUBJECTS" class="col-12 col-md-6">
                                                      <div class="row form-group">
                                                  <div class="col col-md-2">
                                                    <label for="password-input" class="small mb-1">Whom to Meet</label>
                                                </div>
                                                <div class="col-12 col-md-10">
                                                    <select id="whomtomeet" name="whomtomeet" placeholder="Whom to Meet" class="form-control" required="">
                                                        <option value="0"> Whom to Meet</option>
                                                         <?php
                                                            $query=mysqli_query($con,"select * from tblsubject order by id");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['id'].'">'.$fech_row['sub_name'].'</option>';
                                                            } 
                                                        ?>
                                                    </select>
                                                    
                                                </div>
                                                    </div>
                                            </div>
                                                  <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1"></label>
                                                </div>
                                                <div class="col-12 col-md-5" align="center">
                                                  
                                                    <button type="submit" name="submit" id="submit" class="btn btn-primary " onclick="PrintElem(DOCPRINT)">Enter New Visitor
                                                            </button>
                                                    <button type="reset" class="btn btn-dark" >Reset</button>
                                                </div>
                                            </div>
                                           
<!--     ////----------------------------------------------print form--------------------                                       -->
                                                
                                          
                                        
                                           
                                        </form>
                                    </div>
                             </div>
                              
                            </div> 
                    </div>
                </main>
                <div id="row" align="center">
                   <div style="background-color:#e9e9ed; display:none; align:right;" class="col col-md-4" id="DOCPRINT" >
                                                         <h5 align="center"  class="col col-md-12">DISTRIC SECRETARIAT MATALE </h5>
                                                         <h5 align="center"  class="col col-md-12">Fill Your Comment </h5>
                                            <div class="row form-group">
                                             <div class="col col-md-12">
                                                    <label for="password-input" class="small" id=""><b>Your No : &nbsp;<?php echo $V_NO;?> 
                                                 </b></label> 
                                                 
                                                </div>
                                            </div> 
                                                <div class="row form-group">
                                             <div class="col col-md-12">
                                                <label for="password-input" class="small" id=""><b>Your NIC :&nbsp;
                                                                </b></label><label for="password-input" class="small" id="fnic">
                                               </label>
                                               
                                                </div>
                                            </div>
                                                <div class="row form-group">
                                                <div class="col col-md-12">
                                                    <label for="password-input" class="small mb-1"><b>Your Name: &nbsp;
                                                        </b></label><label for="password-input" class="small mb-1" id="fname"></label>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                             <div class="col col-md-12">
                                                    <label for="password-input" class="small "><b>JOB</b></label><br>
                                                  <input type="radio" name="job" id="job" value="Completed" > Completed
                                                 <input type="radio" name="job" id="job" value="Not Completed"> Not Completed
                                                </div>
                                                
                                            </div>
                                              
                                             <div class="row form-group">
                                                 <div class="col col-md-12">
                                                    <label for="password-input" class="small mb-1"><b>Service Satisfaction</b></label><br>
                                                    <input type="radio" name="service" id="job"  value="Excellent"> Excellent
                                                     <input type="radio" name="service" id="job"  value="Good"> Good
                                                    <input type="radio" name="service" id="job"  value="Bad"> Bad
                                                </div>
                                                         </div>
                                             <div class="row form-group">
                                             <div class="col col-md-12">
                                                    <label for="password-input" class="small mb-1"><b>Other Comments</b></label>
                                                 <br>
                                                 <textarea name="feedback" id="feedback" rows="2" class="form-control" tabindex="2" ></textarea>
                                                </div>
                                              
                                            </div>
                                            
                                                  <br>
                                            </div>
                </div>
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
function PrintElem(elem) {
    
    document.getElementById("DOCPRINT").style.display="block";
    var name=document.getElementById('fullname').value;
    var nic=document.getElementById('nic').value;
    document.getElementById('fname').innerHTML=name;
    document.getElementById('fnic').innerHTML=nic;

    Popup($(elem).html());
}

function Popup(data) {
    var mywindow = window.open('', 'new div', 'height=600,width=1024','scrollbars=1');
    mywindow.document.write('<html><head><title></title>');
    mywindow.document.write('<link rel="stylesheet" href="css/midday_receipt.css" type="text/css" />');
    mywindow.document.write(' <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />');
    mywindow.document.write('</head><body >');
    mywindow.document.write(data);
    mywindow.document.write('</body></html>');

    mywindow.print();
    mywindow.close();

    return true;

        } 
        </script>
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
        xmlhttp.open("GET","search_visitor_details.php?nic="+str2,true);
        xmlhttp.send();
    }
         
}
</script>  
    </body>
</html>
<?php } ?>