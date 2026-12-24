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
if(isset($_POST['add']) )
{
$deptname=$_POST['departmentname'];
$deptshortname=$_POST['departmentshortname'];
$deptcode=$_POST['deptcode'];   
$sql="INSERT INTO tbldepartments(DepartmentName,DepartmentCode,DepartmentShortName) VALUES(:deptname,:deptcode,:deptshortname)";
$query = $dbh->prepare($sql);
$query->bindParam(':deptname',$deptname,PDO::PARAM_STR);
$query->bindParam(':deptcode',$deptcode,PDO::PARAM_STR);
$query->bindParam(':deptshortname',$deptshortname,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msgDep="Department Created Successfully";

}
else 
{
$errorDep="Something went wrong. Please try again";
}
header('Location: managedepartments.php');
}
    
 if(isset($_POST['addSubject']))
{
     
     $querySubject=mysqli_query($conn,"select id from tblsubject order by id DESC");
        $fech_row_sub=mysqli_fetch_array($querySubject);
        $sub=(int)$fech_row_sub['id'];
    $subID=$sub+1;
    
$deptID=$_POST['department'];
$empID=$_POST['emp'];
$subname=$_POST['subname'];   
$sql="INSERT INTO tblsubject(dep_id,sub_id,sub_name,emp_no) VALUES(:deptID,:subID,:subname,:empID)";
$query = $dbh->prepare($sql);
$query->bindParam(':deptID',$deptID,PDO::PARAM_STR);
$query->bindParam(':subID',$subID,PDO::PARAM_STR);
$query->bindParam(':subname',$subname,PDO::PARAM_STR);
$query->bindParam(':empID',$empID,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msgSub="Subject Created Successfully";
}
else 
{
$errorSub="Something went wrong. Please try again";
}
header('Location: managedepartments.php');
}   

if(isset($_POST['update']))
{

 $did=intval($_GET['subid']);    
$deptID=$_POST['department'];
$empID=$_POST['emp'];
$subname=$_POST['subname'];  
    
$sql="UPDATE tblsubject SET emp_no=:empID WHERE id=:did";
$query = $dbh->prepare($sql);
//$query->bindParam(':deptID',$deptID,PDO::PARAM_STR);
//
//$query->bindParam(':subname',$subname,PDO::PARAM_STR);
$query->bindParam(':empID',$empID,PDO::PARAM_STR);
    $query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();

if($sql)
{
$msgSub="Subject updated Successfully";
}
else 
{
$errorSub="Something went wrong. Please try again";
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
                           <h4 class="mt-4 ">Departments/ Subjects</h4>
                        <div class="bs-example">
  
   
                            </div>
                        
                        
                      
                        <!------------------------modal2 Add Department-------------------------------->

    <!-- Modal HTML -->
    <div id="myModalDepartment" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                
                       
                                       <form id="example-form" method="post" name="addemp">
                                          
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Department</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
  
                                                         <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="departmentname">Department Name</label>
                                                        <input class="form-control" id="departmentname" type="text"  class="validate" autocomplete="off" name="departmentname"  required/>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                              <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="departmentname">Department Short Name</label>
                                                        <input class="form-control" id="departmentshortname" type="text"  class="validate" autocomplete="off" name="departmentshortname"  required/>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                             <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="departmentname">Department Code</label>
                                                        <input class="form-control" id="deptcode" type="text" name="deptcode" class="validate" autocomplete="off" required/>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                           
                                           
                                        
                                      
                                            
                                        
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                   <button type="submit" name="add" id="add" class="btn btn-primary">ADD</button>
                </div>
                </form>
                                 
            </div>
        </div>
    </div>
                        
                        
                        <!--------------------------/modal2 Add Subject------------------>
                            <!-- Modal HTML -->
    <div id="myModalAddSub" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                
                       
                                       <form id="example-form" method="post" name="addemp">
                                          
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Subjects</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
  
                                                       <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">Department Name</label>
                                                         <select id="department" name="department" placeholder="Department" class="form-control" required="" onchange="seachSubFun(this.value)">
                                                         <?php
                                                            $query=mysqli_query($conn,"select * from tbldepartments");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['id'].'">'.$fech_row['DepartmentName'].'</option>';
                                                            }                     
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                              <div class="form-row">
                                               <div class="col-md-12" id="SUBJECTS" >
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="emp">Subject Employee</label>
                                                         <select id="emp" name="emp" placeholder="Employee" class="form-control" required="">
                                                         <?php
                                                            $query2=mysqli_query($conn,"select * from tblemployees");
                                                            while($fech_row2=mysqli_fetch_array($query2)){
                                                                if($fech_row2[id]!=1){
                                                                echo'<option value="'.$fech_row2['EmpId'].'">'.$fech_row2['FirstName'].'</option>';
                                                                }
                                                            }                     
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                              <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="subname">Subject Name</label>
                                                        <input class="form-control" id="subname" type="text"  class="validate" autocomplete="off" name="subname"  required/>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                           
                                         
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                   <button type="submit" name="addSubject" id="addSubject" class="btn btn-primary">ADD SUBJECT</button>
                </div>
                </form>
                                 
            </div>
        </div>
    </div>
                        
                        
                        <!--------------------------/modal2 Add Department------------------>
                        
                                                
                        <!------------------------Edit Subject modal2-------------------------------->

                       <!-- Modal HTML -->
<div id="myModalEditSUB" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
           
        </div>
    </div>
</div>
                        
                        <!---------------------------/Edit Subject Modal2---------------------------------->
                        
                        
          <div class="container">
  <div class="row">
    <div class="col-sm-6">
        
        <div class="card mb-4">
             
                            <div class="card-body">
                                <a href="#myModalDepartment" role="button" class="btn btn-sm btn-success" data-toggle="modal">+ Add Deparment</a>
                                <br>
                            <table align="right" width="28%" style="font-size: 10px;">
                                <tr>
                                <td style="background-color:#bfc7f4" width="7%"></td><td>Edit</td>
                              
                                </tr>
                            </table>
                                <div class="table-responsive">
                                     <?php if($errorDep){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($errorDep); ?> </div><?php } 
                else if($msgDep){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msgDep); ?> </div><?php }?>
                                    
                                    
                                    
                                    <table id="employee_grid" class="table table-condensed table-hover table-striped bootgrid-table" width="100%" cellspacing="0">
   
                                   <thead>
                                              <tr style="background-color:#c2c2c7">
                                            <th>Dept Name</th>
                                            <th>Dept Short Name</th>
                                            <th>Dept Code</th>

                                            </tr>
                                        </thead>
                                        
                                        <tbody id="_editable_table">
                                           <?php
    $sql = "SELECT * from tbldepartments";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>  
                                        <tr data-row-id="<?php echo htmlentities($result->id);?>">
                                            <td style="background-color:#bfc7f4" class="editable-col" contenteditable="true" col-index='0' oldVal ="<?php echo htmlentities($result->DepartmentName);?>"><?php echo htmlentities($result->DepartmentName);?></td>
                                            <td style="background-color:#bfc7f4" class="editable-col" contenteditable="true" col-index='1' oldVal ="<?php echo htmlentities($result->DepartmentShortName);?>"><?php echo htmlentities($result->DepartmentShortName);?></td>
                                            <td><?php echo htmlentities($result->DepartmentCode);?></td>

                                        </tr>
                                         <?php $cnt++;} }?>
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
              
    </div>
    <div class="col-sm-6">
              <div class="card mb-4">
       <div class="card-body">
           <a href="#myModalAddSub" role="button" class="btn btn-sm btn-success" data-toggle="modal">+ Add Subject</a>
           <br><br>
                                <div class="table-responsive">
                                      <?php if($errorSub){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($errorSub); ?> </div><?php } 
                else if($msgSub){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msgSub); ?> </div><?php }?>
                                    <table class="table table-bordered"  width="100%" cellspacing="0" id='dataTable'>
                                        <thead>
                                             <tr style="background-color:#c2c2c7">

                                            <th>Department</th>
                                            
                                            <th>Subject</th>
                                            <th>Employee</th>

                                        </tr>
                                        </thead>
                                        
                                        <tbody>
                                           <?php
    $eid=$_SESSION['alogin'];
$sqlemp = "SELECT * from tblemployees where NIC=:eid";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp -> bindParam(':eid',$eid, PDO::PARAM_STR);
$queryemp->execute();
$resultsemp=$queryemp->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryemp->rowCount() > 0)
{
    foreach($resultsemp as $resultemp){
        $depEMP=$resultemp->Department;
    
    }}
    
    if($depEMP=='PL003'){
        $sqlsub ="SELECT * from tblsubject where dep_id=3";
    }
    else if($depEMP!='PL003'){
        $sqlsub ="SELECT * from tblsubject where dep_id<>3";
    } 
//    $sqlsub = "SELECT * from tblsubject";
$querysub = $dbh -> prepare($sqlsub);
//$querysub -> bindParam(':eid',$eid, PDO::PARAM_STR);
$querysub->execute();
$resultssub=$querysub->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querysub->rowCount() > 0)
{
foreach($resultssub as $resultsub)
{              
                         $dep_id=$resultsub->dep_id;
                        $queryde=mysqli_query($conn,"select * from tbldepartments where id='$dep_id'");
                        $fech_rowde=mysqli_fetch_array($queryde);
    
                        $emp=$resultsub->emp_no;
    
                        $query2e=mysqli_query($conn,"select * from tblemployees where EmpId='$emp'"); 
                        $fech_rowd2e=mysqli_fetch_array($query2e);
                                            
                                            ?>  
                                            
                                        <tr>
                                            <td><?php echo $fech_rowde['DepartmentShortName'];?></td>
                                            
                                            <td><?php echo htmlentities($resultsub->sub_name);?></td>
                                            <td>
                                                <a class="modalLink" href="#myModalEditSUB"  data-id="<?php echo htmlentities($resultsub->id);?>" data-toggle="modal" > <i class=" fa fa-edit" style="color:#f85c5c;"></i> &nbsp;<?php echo $fech_rowd2e['FirstName'];?></a>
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