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
    $l_reg=" ";
      date_default_timezone_set('Asia/Colombo');
     $createdDate=date("Y-m-d");
 if(isset($_POST['addSubmit']))
  {

$cvmsaid=$_SESSION['alogin'];
       
       

 $receive_type=$_POST['receiveType'];
$important=$_POST['impotant'];       
$l_date=$_POST['letter_date'];
$l_reg=$_POST['reg_no'];
$l_no=$_POST['my_no'];
$topic=$_POST['topic'];
$from=$_POST['where'];
$receive_date=$_POST['receive_date'];
$division=$_POST['department'];

        $filetemp=$_FILES['image']['tmp_name'];
                  $filename=$_FILES['image']['name'];
                  $filetype=$_FILES['image']['type'];
                  $filepath='Letters/'.$filename;
                  move_uploaded_file($filetemp, $filepath);


  $query2=mysqli_query($conn,"insert into postal_letter_details(l_date,l_reg_no,l_my_no,receive_type,l_recieve_date,l_topic,l_from,division,important,l_file,l_file_path,l_file_type,created_date,created_id) value('$l_date','$l_reg','$l_no','$receive_type','$receive_date','$topic','$from','$division','$important','$filename','$filepath','$filetype','$createdDate','$cvmsaid')");

      $queryREAS=mysqli_query($conn,"select * from postal_address where address='$from'");
        $rowcountREAS=mysqli_num_rows($queryREAS);

    if($rowcountREAS==0){
         $queryre=mysqli_query($conn,"insert into postal_address(address) value('$from')");
    
    } 
     
    if ($query2) {
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
    }
header('Location:postal_management.php');
 }
  
if(isset($_POST['EditSubmit']))
  {
$lid=intval($_GET['lid']);    
$cvmsaid=$_SESSION['alogin'];
       
        $createdDate=date("Y-m-d");
 
       

        
$l_date=$_POST['letter_date'];
$l_reg=$_POST['reg_no'];
$l_no=$_POST['my_no'];
$topic=$_POST['topic'];
$from=$_POST['where'];
$receive_type=$_POST['receiveType'];
$receive_date=$_POST['receive_date'];
$division=$_POST['department'];
$important=$_POST['impotant'];

        $filetemp=$_FILES['image']['tmp_name'];
                  $filename=$_FILES['image']['name'];
                  $filetype=$_FILES['image']['type'];
                  $filepath='Letters/'.$filename;
                  move_uploaded_file($filetemp, $filepath);



if(!empty($filename)){
    
  $query2=mysqli_query($conn,"UPDATE postal_letter_details SET l_date='$l_date',l_reg_no='$l_reg',l_my_no='$l_no',receive_type='$receive_type',l_recieve_date='$receive_date',l_topic='$topic',l_from='$from',division='$division',important='$important',l_file='$filename',l_file_path='$filepath',l_file_type='$filetype',created_date='$createdDate',created_id='$cvmsaid' WHERE id='$lid'");

    }
    else{
       $query2=mysqli_query($conn,"UPDATE postal_letter_details SET l_date='$l_date',l_reg_no='$l_reg',l_my_no='$l_no',receive_type='$receive_type',l_recieve_date='$receive_date',l_topic='$topic',l_from='$from',division='$division',important='$important',created_date='$createdDate',created_id='$cvmsaid' WHERE id='$lid'");

    }

   $queryREAS=mysqli_query($conn,"select * from postal_address where address='$from'");
        $rowcountREAS=mysqli_num_rows($queryREAS);

    if($rowcountREAS==0){
         $queryre=mysqli_query($conn,"insert into postal_address(address) value('$from')");
    
    }
    if ($query2) {
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
    }
header('Location:postal_management.php');
 }
  
$eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT FirstName,EmpId,Department,roleId from  tblemployees where NIC=:eidemp";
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
            $EmpID=$resultemp->EmpId;
            $EmpDep=$resultemp->Department;
            $Emprole=$resultemp->roleId;
                       
                        }}

    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Postal Management - WMS</title>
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
                           <h4 >Postal Management</h4>

                        
                        <!---------------------------Divisional Letter details---------------------------------->
                <div id="myModalReport" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                                     <?php 
$xeid=$_SESSION['alogin'];
       ?>  
                       
                                        <form id="example-form" method="post" name="addemp" action="divisional_letter_print.php" target="_blank">
                                          
                                <div class="modal-header">
                                    <h6 class="modal-title">Print Documents</h6>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
 
                                    
                                    <div class="form-row">
                                                  <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="divison">Mail Type</label>
                                                      
                                                    <select  class="form-control" id="mail_type" name="mail_type" autocomplete="off" >
                                                        <option value="R">Registered</option>
                                                        <option value="N">Normal</option>
                                                        
                                                        </select>
                                                    </div>
                                                </div>
                                                </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="apply" id="apply" class="btn btn-primary ">Genaerate Report</button>
                </div>
                </form>
                                  <?php //}}?>
            </div>
        </div>
    </div>                  
                        
          <div class="container">
  <div class="row">
    <div class="col-sm-12" >
        <div align="right">
            <?php if($Emprole==10){ ?>
                            <a href="#myModalReport" role="button" class="btn btn-sm btn-warning" data-toggle="modal">Print Reports</a>
                        
                            
                        <?php }else{?>
                
            <a href="division_letters.php" role="button" class="btn btn-sm btn-dark">Letters</a>
             <?php }?>
                            <a href="all_letters.php" role="button" class="btn btn-sm btn-success">All Letters</a>
                        
                            </div>
        <br>
        <div class="card mb-4">
             
                            <div class="card-body" style="background-color:#8dc0d3">
                               
                                     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                     <form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data">
                  
                   
                                        <div class="form-row">
                                                
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="validationCustom01">ලිපියේ දිනය</label>
                                                        <input type="date" id="letter_date" name="letter_date" class="form-control" required=""> 
                                                        <div class="invalid-feedback">
                                                           Please provide Employee ID
                                                          </div>
                                                    </div>
                                                </div>  
                                               <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="reg_no">ලිපිය ලැබුණු දිනය</label>
                                                    
                                                         <input type="date" id="receive_date" name="receive_date" placeholder="මා/දි/අ" class="form-control" required=""> 
                                                </div>
                                                                                             
                                            </div>
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">ලැබුණු ක්‍රමය </label>
                                                    
                                                    <select class="form-control" onchange="hideREGno()" name="receiveType" id="receiveType">
                                                          <option value="Registered">Registered</option>
                                                        <option value="Normal">Normal</option>
                                                        <option value="Fax">By Fax</option>
                                                        <option value="Email">By Email</option>
                                                        <option value="Email">Other</option>
                                                    </select>
                                                </div>
                                                                                             
                                            </div> 
<!--                                            <div id="REGNO">-->
                                            <div class="col-md-2" id="REGNO" style="display: block">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="reg_no">ලියාපදිංචි අංකය</label>
                                                    
                                                        <input type="text" id="reg_no" name="reg_no" placeholder="ලිියාපදිංචි අංකය" class="form-control">
                                                </div>
                                                                                             
                                            </div> 
<!--                                            </div>-->
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="my_no"> යොමු අංකය</label>
                                                        <input type="text" id="my_no" name="my_no"  class="form-control"placeholder="My no" >
                                                    </div>
                                                </div>  
                                               
                                         </div>
                                       
                                         <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="topic">ලිපියේ මාතෘකාව</label>
                                                        <input type="text" id="topic" name="topic"  class="form-control" >
                                                    </div>
                                                </div>
                                               <div class="col-md-6">
                                                    
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="where">ලැබුනේ කාගෙන්ද?</label>
                                                        <input type="text" list="where" name="where" class="form-control" />
                                                        <datalist id="where">
                                                         <?php
                                                            $queryre=mysqli_query($conn,"select * from postal_address");
                                                            while($fech_rowre=mysqli_fetch_array($queryre)){
                                                                echo'<option>'.$fech_rowre['address'].'</option>';
                                                            }                     
                                                        ?>
                                                          
                                                     </datalist>
                                                    </div>
                                                </div>  
                                                
                                         </div> 
                                        
                                         <div class="form-row">
                                          <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">අංශය</label>
                                                     <select  class="form-control" name="department" autocomplete="off" onchange="seachSubFun(this.value)">
                                                        <option value="">Banch</option>
                                                        <?php $sqld = "SELECT DepartmentName,DepartmentCode from tbldepartments";
                                                        $queryd = $dbh -> prepare($sqld);
                                                        $queryd->execute();
                                                        $resultsd=$queryd->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($queryd->rowCount() > 0)
                                                        {
                                                        foreach($resultsd as $resultd)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($resultd->DepartmentCode);?>"><?php echo htmlentities($resultd->DepartmentName);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div>
                                             
                                               
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="where">Upload Letter?</label>
                                                        <input class="form-control" type="file"  name="image" id="image"  onchange="loadFile(event)">
<!--                                                        <img id="output" width="200px" height="250px"/>-->
                                                    </div>
                                                </div>
                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                    <br>
                                                    <br>
                                                       &nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input  type="checkbox"  name="impotant" id="impotant" value="important"><font color="#e81504"> ඉතා හදිසියි.</font>
                                                    </div>
                                                </div>
                                         </div>
                                        
                                         <div class="form-row">
                                                
                                                 <div class="col-md-6 col-md-offset-3">
                                                    <div class="form-group">
                                                        <input type="submit" name="addSubmit" value="Add Letter" class="btn btn-primary" id="addSubmit">
                                                    <button type="reset" class="btn btn-dark" >Reset</button>
                                                    </div>
                                                </div>  
                                                
                                         </div>
                                           

                       
                    </form>
              
                                
                            </div>
                        </div>
              
    </div>
              </div>
       <div class="row">
    <div class="col-sm-12">
              <div class="card mb-4">
       <div class="card-body">
            <table align="center" width="28%" style="font-size: 12px;">
                                <tr>
                                <td style="background-color:#fae0ae" width="7%"></td><td>නැවත එවන ලද ලිපි</td>
                                <td style="background-color:#e81504" width="7%"></td><td>ඉතා හදිසියි </td>
                                
                                </tr>
                            </table>
<!--           <a href="#myModalAddLetters" role="button" class="btn btn-sm btn-success" data-toggle="modal">+ Add Subject</a>-->
                                <div class="table-responsive">
                                      <?php if($errorSub){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($errorSub); ?> </div><?php } 
                else if($msgSub){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msgSub); ?> </div><?php }?>
                                     <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">
                  <th>අනු අංකය</th>
                <th> ලිපියේ දිනය</th>
              <th> ලැබුණු ක්‍රමය</th>
              <th>ලියාපදිංචි අංකය</th>
              <th> යොමු අංකය</th>
              
              <th>මාතෘකාව</th>
              <th>ලැබුනේ කොහෙන්ද?</th>
              
              <th> අංශය</th>
              <th> බලන්න</th>
<!--              <th> බාගතකරන්න</th>-->
              <th> ක්‍රියාව</th>
             
              
                </tr>
                                        
                                        </thead>
                                       <?php


                    $ret=mysqli_query($conn,"select * from  postal_letter_details where created_date='$createdDate'");


                    $cnt=1;$color='';
                    while ($row=mysqli_fetch_array($ret)) {
                        $isRead=$row['isRead'];
                        $important=$row['important'];

                        if($isRead==2){
                            $color='#fae0ae';
                        }
                        else{
                             $color='none';
                        } 
                        if($important=='important'){
                            $colorimp='#e81504';
                        }
                        else{
                             $colorimp='none';
                        }
                        ?>
              
                <tr style="background-color:<?php  echo $color; ?>">
                  <td><?php echo $cnt;?></td>
                  <td><?php echo $row['l_date']; ?></td>
                    <td><?php echo $row['receive_type']; ?></td>
                  <td><?php echo $row['l_reg_no']; ?></td>
                  <td><?php echo $row['l_my_no']; ?></td>
                  <td><?php echo $row['l_topic']; ?></td>
                  <td><?php echo $row['l_from']; ?></td>
                  
                  <td><?php  
                      $DepName=$row['division'];
$sqldep = "SELECT * from  tbldepartments where DepartmentCode=:DepName";
$querydep = $dbh -> prepare($sqldep);
$querydep->bindParam(':DepName',$DepName,PDO::PARAM_STR);
$querydep->execute();
$resultsdep=$querydep->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querydep->rowCount() > 0)
{
foreach($resultsdep as $resultdep)
{               
            $DepName=$resultdep->DepartmentShortName;
                      
}
}
                      echo $DepName; 
                      ?>
                    </td>
                    <td style="background-color:<?php  echo $colorimp; ?>"><a href="Letters/<?php echo $row['l_file']; ?>" target="_blank"><font color="<?php  if($colorimp=='#e81504'){echo'white';} ?>">View</font></a></td>

                    
                  <td><a class="modalLink" href="#myModalEditLetter"  data-id="<?php echo $row['id'];?>" data-toggle="modal"> <i class=" fa fa-edit" style="color:#5ca4f8;"></i></a></td>
                
                </tr>
                <?php 
                    $cnt=$cnt+1;
                    }?>
                                    </table>
                                </div>
                            </div>
        </div>
    </div>
    
  </div>
</div>              
                       
                      
                    </div>
                </main>
                                        
                          <!------------------------Edit Subject modal2-------------------------------->

                       <!-- Modal HTML -->
<div id="myModalEditLetter" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
           
        </div>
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
        
<script type="text/javascript">
            
$('.modalLink').click(function(){
    var lid=$(this).attr('data-id');
   
    $.ajax({url:"letter_edit.php?lid="+lid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
        
  <script>
                               var loadFile = function(event) {
                                    var image = document.getElementById('output');
                                    image.src = URL.createObjectURL(event.target.files[0]);
                                };
                            </script>
        
              <script>
     function hideREGno() {
    var s=document.getElementById("receiveType").value;
//          var s2 = document.getElementById("PERDISPLAY");
          
          if(s=='Registered'){

              document.getElementById("REGNO").style.display="block";
              
          }
         else{
             document.getElementById("REGNO").style.display="none";
         }
}
</script> 
    </body>
</html>
<?php } ?>