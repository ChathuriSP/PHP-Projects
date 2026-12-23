<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

$eid=$_SESSION['alogin'];
$sql = "SELECT FirstName,EmpId from  tblemployees where NIC=:eid";
$query = $dbh -> prepare($sql);
$query->bindParam(':eid',$eid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               
            $EmpName=$result->FirstName;
             
                               
}
} 

if(isset($_GET['del']))
{
$id=$_GET['del'];
$sql = "delete from  tblleavetype  WHERE id=:id";
$query = $dbh->prepare($sql);
$query -> bindParam(':id',$id, PDO::PARAM_STR);
$query -> execute();
$msgLType="Leave type record deleted";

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
        <title>Leaves - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>
 
       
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
            .hide
  {
     display:none;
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
              <div id="myModalReport" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                                     <?php 
$xeid=$_SESSION['alogin'];
$sql = "SELECT * from tblemployees where NIC=:xeid";
$query = $dbh -> prepare($sql);
$query->bindParam(':xeid',$xeid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{              
    $EmpDep=$result->Department;
                        $empsupervice=$result->supervise;
                         $query2e=mysqli_query($conn,"select * from tblemployees where EmpId='$empsupervice'"); 
                        $fech_rowd2e=mysqli_fetch_array($query2e);
                                  ?>  
                       
                                        <form id="example-form" method="post" name="addemp" action="leave_report_month.php" target="_blank">
                                          
                                <div class="modal-header">
                                    <h6 class="modal-title">Mothly Leave Report Genarate</h6>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
  
                                              <div class="form-row">
                                                  <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="divison">Division</label>
                                                      
                                                    <select  class="form-control" id="divison" name="divison" autocomplete="off" >
                                                        <option value="0">Division</option>
                                                        <?php $sql = "SELECT * from tbldepartments";
                                                        $query = $dbh -> prepare($sql);
                                                        $query->execute();
                                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($query->rowCount() > 0)
                                                        {
                                                        foreach($results as $result)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($result->DepartmentCode);?>"><?php echo htmlentities($result->DepartmentName);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                </div>
                                              <div class="form-row">
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="Lyear">Monthy</label>
                                                           <div class="form-group">
                                                       
                                                    <select  class="form-control" id="Lyear" name="Lyear" autocomplete="off" >
                                                        <option value="0">Year</option>
                                                         <?php
                                                           for ($year = (int)date('Y'); 2019 <= $year; $year--): ?>
                                                             <option value="<?=$year;?>"><?=$year;?></option>
                                                           <?php endfor; ?>
                                                        </select>
                                                    </div>
                                                    </div>
                                                </div>
                                                   <div class="col-md-6">
                                                    <div class="form-group">
                                                       
                                                       <label class="small mb-1" for="Lmonth"></label>
                                                    <select  class="form-control" id="Lmonth" name="Lmonth" autocomplete="off" >
                                                        <option value="0">Month</option>
                                                        <option value="01">January</option>
                                                        <option value="02">February</option>
                                                        <option value="03">March</option>
                                                        <option value="04">Appril</option>
                                                        <option value="05">May</option>
                                                        <option value="06">June</option>
                                                        <option value="07">July</option>
                                                        <option value="08">August</option>
                                                        <option value="09">September</option>
                                                        <option value="10">October</option>
                                                        <option value="11">November</option>
                                                        <option value="12">December</option>
                                                        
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
                                  <?php }}?>
            </div>
        </div>
    </div>
            <div id="layoutSidenav_content">
                           <main>
<!------------------------------------------------Leaves-------------------------------------------------------------------->  
                    <div class="container-fluid">
                           <h4 class="mt-4 "> Leaves</h4>
                         <?php
                            $role=$_SESSION['roleId'];
                            if($role==7){
                            ?>
                        <div align="right">
                            <a href="#myModalReport" role="button" class="btn btn-sm btn-warning" data-toggle="modal">Reports</a>
                        <button class="btn btn-sm btn-success" onclick="hideId();" >Leave Types +</button>
                            
                            </div>
                           <div class="table-responsive" align="center" style="display: none" id="LeaveTypeTable">  

                            <div id="grid_table"></div>
                           </div>  
                               <br>
                        <?php
                            }
                            ?>
                        <div class="card mb-4">

                            <div class="card-body">
                       
                                 
                        <div class="bs-example">
                            <a href="leaves.php" class="btn btn-sm btn-info">All Leaves</a> 
                            
                            <?php
                            $role=$_SESSION['roleId'];
                            if($role==7){
                            ?>
                            <a href="leave_approved.php" class="btn btn-sm btn-success">Approved</a> 
                            <a href="leave_notapproved.php"  class="btn btn-sm btn-danger" >Not Approved</a> 
                            <a href="leave_call.php" class="btn btn-sm btn-warning" >Please Call</a> 
                            <a href="leave_waiting.php"  class="btn btn-sm btn-primary" >Waiting</a>
                            <?php }
                            else{?>
                            <a href="leave_for_approval.php"  class="btn btn-sm btn-primary" >For Aprroval</a>
                            <?php    
                            }?>
                            
                            <table align="right" width="28%" style="font-size: 10px;">
                                <tr>
                                <td style="background-color:#82d382" width="7%"></td><td>Approved</td>
                                <td style="background-color:#ed4848" width="7%"></td><td>Not Approved</td>
                                <td style="background-color:#ebb34b" width="7%"></td><td>Please Call</td>
                                <td style="background-color:#9cb2e5" width="7%"></td><td>Waiting</td>
                                </tr>
                            </table>
                        </div>
                                <div class="table-responsive">
                                     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            
<!--                                                <th>#</th>-->
                                            <th>Employee</th>
                                            <th>Leave Type</th>
                                            <th>Days</th>
                                             <th>Date of <br>Commencing Leave</th>
                                            <th>Date of <br>Recuming Duties</th>
                                            
                                             <th>Description</th>
<!--                                             <th>Posting Date</th>-->
                                            <th >Admin Remak</th>
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php 
    
   
//	function dateDiff($date1, $date2) 
//	{
//	  $date1_ts = strtotime($date1);
//	  $date2_ts = strtotime($date2);
//	  $diff = $date2_ts - $date1_ts;
//	  return round($diff / 86400);
//	}
	if($EmpDep=='PL003'){
        $sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblleaves.NIC,tblemployees.EmpId,tblemployees.id,tblleaves.LeaveType,tblleaves.leave_days,tblleaves.PostingDate,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Status,tblleaves.Description,tblemployees.Department from tblleaves join tblemployees on tblleaves.NIC=tblemployees.NIC where tblemployees.Department='PL003' order by lid desc";
    }
    else if($EmpDep!='PL003'){
         $sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblleaves.NIC,tblemployees.EmpId,tblemployees.id,tblleaves.LeaveType,tblleaves.leave_days,tblleaves.PostingDate,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Status,tblleaves.Description,tblemployees.Department from tblleaves join tblemployees on tblleaves.NIC=tblemployees.NIC where tblemployees.Department<>'PL003' order by lid desc";
       
    }
    
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{       
     $date1=$result->FromDate;
	$date2=$result->ToDate;
   $dateDiff=$result->leave_days;
      ?>  
       <tr>
<!--                                            <td> <b><?php //echo htmlentities($cnt);?></b></td>-->
                                               <td><a href="leavesemployees.php?empid=<?php echo htmlentities($result->NIC);?>" target="_blank"><?php echo htmlentities($result->FirstName);?>(<?php echo htmlentities($result->EmpId); ?>)</a></td>
                                              <td> <a href="leave-details.php?leaveid=<?php echo htmlentities($result->lid);?>&NIC=<?php echo htmlentities($result->NIC);?>" ><?php echo htmlentities($result->LeaveType);?></a></td>
                                              <td align="center"><?php echo $dateDiff;?> </td>
                                            <td><?php echo htmlentities($result->FromDate);?></td>
                                            <td><?php echo htmlentities($result->ToDate);?></td>
                                             <td><?php echo htmlentities($result->Description);?></td>
<!--                                            <td><?php //echo htmlentities($result->PostingDate);?></td>-->
                                           
                                        <?php
                                        $stats=$result->Status;
                                        if($stats==1){$color='#82d382'; } 
                                        if($stats==2)  { $color='#ed4848';  }
                                        if($stats==3)  {  $color='#ebb34b'; } 
                                        if($stats==0)  { $color='#9cb2e5';  } 

                                            ?>
                                              <td style="background-color:<?php echo $color; ?>"><?php 
                                                if($stats==1){ ?>
                                                 <span style="color: white">Approved</span>
                                                 <?php } if($stats==2)  {  ?>
                                                <span style="color: white">Not Approved</span>
                                                 <?php }if($stats==3)  {  ?>
                                                <span style="color: white">Please Call for Approval</span>
                                                 <?php } if($stats==0)  { ?>
                                                 <span style="color: white">waiting for approval</span>
                                           
                                                 <?php } ?>



                                             </td>

                                   
                                    </tr>
                                         <?php $cnt++;} }?>
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>         
                               
             <!-------------------------------/Leaves--------------------------------------->                    
     <!-------------------------------Leave Types--------------------------------------->  
                               <?php
                            $role=$_SESSION['roleId'];
                            if($role==7){
                            ?>
                           <div class="container">    
                               <button class="btn btn-sm btn-success" onclick="hideId();" >Leave Types +</button>
                 
                               </div>
                               <br>
                               <?php
                            }
                            ?>
     <script>
 
    $('#grid_table').jsGrid({

     width: "70%",
     filtering: true,
     inserting:true,
     editing: false,
     sorting: true,
     paging: true,
     autoload: true,
     pageSize: 10,
     pageButtonCount: 5,
//     deleteConfirm: "Do you really want to delete data?",

     controller: {
      loadData: function(filter){
       return $.ajax({
        type: "GET",
        url: "leavetypes_edit.php",
        data: filter
       });
      },
      insertItem: function(item){
       return $.ajax({
        type: "POST",
        url: "leavetypes_edit.php",
        data:item
       });
      },
//      updateItem: function(item){
//       return $.ajax({
//        type: "PUT",
//        url: "leavetypes_edit.php",
//        data: item
//       });
//      },
//      deleteItem: function(item){
//       return $.ajax({
//        type: "DELETE",
//        url: "leavetypes_edit.php",
//        data: item
//       });
//      },
     },

     fields: [
      {
       name: "id",
    type: "hidden",
    css: 'hide'
      },
      {
       name: "LeaveType", 
    type: "text", 
    width: 50, 
    validate: "required"
      },
      {
       name: "Description", 
    type: "text", 
    width: 150, 
    validate: "required"
      },
         {
       type: "control"
      }
     ]

    });

</script>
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
   function hideId(){
//             document.getElementById("").style.display="block";
              var x = document.getElementById("LeaveTypeTable");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
          }
        </script>
    </body>
</html>
<?php } ?>