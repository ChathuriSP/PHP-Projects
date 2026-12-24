<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
      date_default_timezone_set('Asia/Colombo');
     $EmpID='';$roleID=0;
    $eidemp=$_SESSION['alogin'];
    
$sqlemp = "SELECT FirstName,EmpId,Department,roleId from tblemployees where NIC=:eidemp";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp->bindParam(':eidemp',$eidemp,PDO::PARAM_STR);
$queryemp->execute();
$resultsemp=$queryemp->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryemp->rowCount() > 0)
{
foreach($resultsemp as $resultemp)
{               
            $EmpName=$resultemp->FirstName;
            $EmpDep=$resultemp->Department;
            $EmpID=$resultemp->EmpId;
            $roleID=$resultemp->roleId;
                               
}
} 
    
 if(isset($_POST['addfile']))
{
     
     $querySubject=mysqli_query($conn,"select id from files_file order by id DESC");
        $fech_row_sub=mysqli_fetch_array($querySubject);
        $sub=(int)$fech_row_sub['id'];
    $subID=$sub+1;
    
$subjectID=$_POST['subject'];
$empID=$EmpID;
$fileno=$_POST['fileno'];   
$sqlsi="INSERT INTO files_file(sub_id,file_no,emp_no) VALUES(:subjectID,:fileno,:empID)";
$querysi = $dbh->prepare($sqlsi);
$querysi->bindParam(':subjectID',$subjectID,PDO::PARAM_STR);
$querysi->bindParam(':fileno',$fileno,PDO::PARAM_STR);
$querysi->bindParam(':empID',$empID,PDO::PARAM_STR);
$querysi->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msgSub="Subject Created Successfully";
}
else 
{
$errorSub="Something went wrong. Please try again";
}
//header('Location: managefiles.php');
}   



   
 if(isset($_POST['sendTO'])) {
     $lid=intval($_GET['fileid']);    
        $isRead=1;
     $Sub=$_POST['sendTO'];

       $query2=mysqli_query($conn,"UPDATE files_file SET sent_status='$Sub' WHERE id='$lid'");

    if ($query2) {
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
        header('Location:managefiles.php');
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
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
        <title>Departments - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
<!--        <link href="css/styles2.css" rel="stylesheet" />-->
        
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        
	<script type="text/javascript">
        $(document).ready(function() {
	$('#example').DataTable();
} );

	</script>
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
                           
                                                
                        <!------------------------Edit Subject modal2-------------------------------->

                       <!-- Modal HTML -->
<div id="myModalEditSUB" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
           
        </div>
    </div>
</div>
                        
              
          <div class="container">
              
              <!--start Row -------------------------------------------------------------------->
              
              <?php if($roleID<=5 || $roleID==12 || $roleID==11){?>
        <div class="row" style="background-color:#378407">
    
              <div class="col-sm-12">
        <h4 class="mt-4 "> Receive Files </h4>
                       
              <div class="card mb-4">
       <div class="card-body" >
         
                   <div class="table-responsive">
                                      
                                    <table class="table table-bordered"  width="100%" cellspacing="0" id="dataTable">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">

                                            <th width="20%">From</th>
                                            <th width="20%">File No</th>
                                            <th width="20%">Received</th>
                                            <th width="40%">Send To</th>

                                        </tr>
                                        </thead>
                                        
                                        <tbody>
                                           <?php

$sqlsub = "SELECT * from files_file where sent_status='$EmpID'";
$querysub = $dbh -> prepare($sqlsub);
$querysub->execute();
$resultssub=$querysub->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querysub->rowCount() > 0)
{
foreach($resultssub as $resultsub)
{              
                         $sub_id=$resultsub->sub_id;
                         $status=$resultsub->sent_status;
                        $queryde=mysqli_query($conn,"select * from tblsubject where sub_id='$sub_id'");
                        $fech_rowde=mysqli_fetch_array($queryde);
    
                                  
                                            ?>  
                                            
                                        <tr>
                                            <td valign="middle"><?php echo $fech_rowde['sub_name'];?></td>
                                           
                                            <td>
                                              <?php echo htmlentities($resultsub->file_no);?>
                                            </td>
                                            <td>
                                              <?php if(!empty($status)){
                                                    $sID=$status;
                                                    $querysss=mysqli_query($conn,"select * from tblemployees where EmpId='$sID'");
                                                            $fech_rowsss=mysqli_fetch_array($querysss); echo $fech_rowsss['designation'].'('.$fech_rowsss['FirstName'].')';}?>
                                            </td>
                                            <td>
                    <form action="managefiles.php?fileid=<?php echo htmlentities($resultsub->id);?>" method="post" name="sendTO">
                      
                        <select id="sendTO" name="sendTO" placeholder="Send" class="form-control" onchange="this.form.submit()">
                             
                           <?php
                        if(!empty($status)){
                            $sID=$status;
                            $querysss=mysqli_query($conn,"select * from tblemployees where EmpId='$sID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                            ?>
                                    <option value="<?php echo $fech_rowsss['EmpId']; ?>"><?php echo $fech_rowsss['designation']; ?>(<?php echo $fech_rowsss['FirstName']; ?>)</option>
                            <?php
                        }
                        else{
                            ?>
                             <option value="0">file To</option>
                            <?php
                        }
                        
                        ?>
                            
                                                        <option value="0">file To</option>
                                                         <?php
                                                    
                                                            $query=mysqli_query($conn,"select * from  tblemployees where roleId<5 or roleId=12");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['EmpId'].'">'.$fech_row['designation'].'('.$fech_row['FirstName'].')</option>';
                                                            } 
                                                        ?>
                                                    </select>
                        
                        </form>
                    </td>
                               
                                        </tr>
                                         <?php $cnt++;} }?>
                                        </tbody>
                                    </table>
                                </div>
                  </div>
                  
                  </div>
            </div>
              </div>
              <!--End Row -------------->
        <br>      
        <br>      
   <?php }if(($roleID>=5 && $roleID!=11) || $roleID==12 ){ ?>
              <!--start Row -------------->
  <div class="row" >
 
    <div class="col-sm-5" style="background-color:#db8026">
        <h4 class="mt-4 ">Add Your Files</h4>
                       
              <div class="card mb-4">
       <div class="card-body" >
             <form id="example-form" method="post" name="addemp">
                  <?php if($errorSub){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($errorSub); ?> </div><?php } 
                else if($msgSub){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msgSub); ?> </div><?php }?>
                                        <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">Subject Name</label>
                                                       <select id="subject" name="subject" placeholder="subject" class="form-control" required="">
                                                        
                                                         <?php
                                                            $querys=mysqli_query($conn,"select * from tblsubject where emp_no='$EmpID'");
                                                            while($fech_rows=mysqli_fetch_array($querys)){
                                                                echo'<option value="'.$fech_rows['id'].'">'.$fech_rows['sub_name'].'</option>';
                                                            } 
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                   
                                              <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="fileno">File No - File Name</label>
                                                        <input class="form-control" id="fileno" type="text"  class="validate" autocomplete="off" name="fileno"  required/>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                                <div class="form-row">
                                               <div class="col-md-12">
                                                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" name="addfile" id="addFile" class="btn btn-primary">ADD FILE</button>
                                                </div>
                                               
                                            </div>
            
                                           
           </form>
                            </div>
        </div>
    </div>
       
    <div class="col-sm-7"  style="background-color:#a58c84">
        <h4 class="mt-4 ">Send Your Files</h4>
                       
              <div class="card mb-4" >
       <div class="card-body">
          
                   <div class="table-responsive">
                                      
                                    <table class="table table-bordered"  width="100%" cellspacing="0" id="dataTable">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">
                                            <th width="20%">Subject</th>
                                            <th width="20%">File No</th>
                                            <th width="20%">Received</th>
                                            <th width="40%">Send To</th>

                                        </tr>
                                        </thead>
                                        
                                        <tbody>
                                           <?php

$sqlsub = "SELECT * from files_file where emp_no='$EmpID'";
$querysub = $dbh -> prepare($sqlsub);
$querysub->execute();
$resultssub=$querysub->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querysub->rowCount() > 0)
{
foreach($resultssub as $resultsub)
{              
                         $sub_id=$resultsub->sub_id;
                         $status=$resultsub->sent_status;
                        $queryde=mysqli_query($conn,"select * from tblsubject where sub_id='$sub_id'");
                        $fech_rowde=mysqli_fetch_array($queryde);
    
                                  
                                            ?>  
                                            
                                        <tr>
                                            <td><?php echo $fech_rowde['sub_name'];?></td>
                                           
                                            <td>
                                              <?php echo htmlentities($resultsub->file_no);?>
                                            </td>
                                            <td>
                                              <?php if(!empty($status)){
                                                    $sID=$status;
                                                    $querysss=mysqli_query($conn,"select * from tblemployees where EmpId='$sID'");
                                                            $fech_rowsss=mysqli_fetch_array($querysss); echo $fech_rowsss['designation'].'('.$fech_rowsss['FirstName'].')';}?>
                                            </td>
                                            <td>
                    <form action="managefiles.php?fileid=<?php echo htmlentities($resultsub->id);?>" method="post" name="sendTO">
                      
                        <select id="sendTO" name="sendTO" placeholder="Send" class="form-control" onchange="this.form.submit()">
                             
                           <?php
                        if(!empty($status)){
                            $sID=$status;
                            $querysss=mysqli_query($conn,"select * from tblemployees where EmpId='$sID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                            ?>
                                    <option value="<?php echo $fech_rowsss['EmpId']; ?>"><?php echo $fech_rowsss['designation']; ?>(<?php echo $fech_rowsss['FirstName']; ?>)</option>
                            <?php
                        }
                        else{
                            ?>
                             <option value="0">file To</option>
                            <?php
                        }
                        
                        ?>
                            
                                                        <option value="0">file To</option>
                                                         <?php
                                                    
                                                            $query=mysqli_query($conn,"select * from  tblemployees where roleId<5 or roleId=12 or roleId=11");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['EmpId'].'">'.$fech_row['designation'].'('.$fech_row['FirstName'].')</option>';
                                                            } 
                                                        ?>
                                                    </select>
                        
                        </form>
                    </td>
                               
                                        </tr>
                                         <?php $cnt++;} }?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
        </div>
    </div>
    
  </div>
                <?php } ?>
              <!-----------end row--------------->
</div>              
                       
                      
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
        <script type="text/javascript">
            
$('.modalLink').click(function(){
    var subid=$(this).attr('data-id');
   
    $.ajax({url:"subject_edit.php?subid="+subid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
        
              <script type="text/javascript">
$(document).ready(function(){
  $('td.editable-col').on('focusout', function() {
    data = {};
    data['val'] = $(this).text();
    data['id'] = $(this).parent('tr').attr('data-row-id');
    data['index'] = $(this).attr('col-index');
      if($(this).attr('oldVal') === data['val']){
    return false;
      }
    $.ajax({   
          
          type: "POST",  
          url: "department_edit.php",  
          cache:false,  
          data: data,
          dataType: "json",       
          success: function(response)  
          {   
            //$("#loading").hide();
            if(response.status) {
              $("#msg").removeClass('alert-danger');
              $("#msg").addClass('alert-success').html(response.msg);
            } else {
              $("#msg").removeClass('alert-success');
              $("#msg").addClass('alert-danger').html(response.msg);
            }
          }   
        });
  });
});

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
    </body>
</html>
<?php } ?>