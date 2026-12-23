<?php
session_start();
error_reporting(0);

include('includes/config.php');
include('includes/connectiondb.php');
$error="";
$msg="";
mysqli_set_charset($conn,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
      date_default_timezone_set('Asia/Colombo');
if(isset($_POST['add']))
{
  
//include('includes/connectiondb.php'); 
    
$EmpId=$_POST['EmpId'];
$NIC=$_POST['NIC']; 
$designation=$_POST['designation']; 
$InitialName=$_POST['InitialName'];
$FirstName=$_POST['FirstName'];
$roleId=$_POST['roleId']; 
$service=$_POST['service']; 
$Department=$_POST['Department']; 
$numDaysCA=($_POST['numDaysCA']); 
$numDaysME=($_POST['numDaysME']); 
$numDaysOT=($_POST['numDaysOT']);
$numDaysOTH=($_POST['numDaysOTH']);
$sumofleaves=($_POST['sumofleaves']);

$sqlADDEMP=mysqli_query($conn,"SELECT * from tblemployees");
 print_r ($sqlADDEMP);    
    
  
//else{
//if(isset($_POST['add']))
//{
//$supplier_id=$_POST['supplier_id'];
//$item_id=$_POST['item_id'];   
//$total_qty=$_POST['total_qty'];   
//$reorder_level=$_POST['reorder_level'];   
//$reorder_quantity=$_POST['reorder_quantity'];   
//
//$sql = "SELECT * from tblemployees ";
//$query = $dbh->prepare($sql);
//
//$query->bindParam(':supplier_id',$supplier_id,PDO::PARAM_STR);
//$query->bindParam(':item_id',$item_id,PDO::PARAM_STR);
//$query->bindParam(':total_qty',$total_qty,PDO::PARAM_STR);
//$query->bindParam(':reorder_level',$reorder_level,PDO::PARAM_STR);
//$query->bindParam(':reorder_quantity',$reorder_quantity,PDO::PARAM_STR);
//$query->execute();
//$lastInsertId = $dbh->lastInsertId();
if($sqlADDEMP)
{
$msg="වාර්තාව සාර්ථකව එකතු කරන ලදී";
}
else 
{
$error="කරුණාකර නැවත උත්සාහ කරන්න";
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
        <title>WMS - Employees</title>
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
        

	<script type="text/javascript">
        $(document).ready(function() {
	$('#example').DataTable();
} );

	</script>
<style>
    .btnpopup{ margin: 5px;
    }
	
	 .table td{	    padding: 0rem; padding-left:0.2rem;
		}
	
	 .table th{	    padding: 0.25rem;}
		
	.btn-group-lg>.btn, .btn-lg{
	padding: 0.25rem 0.5rem; 
	font-size: 1rem;
	}
	.table-responsive{ font-size: 13px;}
	.card-body{
            
            padding : 0.5rem;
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
                           <h4 class="mt-4 ">සේවක කළමනාකරණය</h4>
                      
					   <div class="row">

                            <div class=" col-lg-12">

                                    

										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

    
                            
                                <div class="table-res">

 
					   
					  
   
                            
                            <br>
                        <div class="card mb-4">
                                      <div class="card-body" >
                             
                                <div class="table-responsive" >
                                     <?php if($msg){?><div class="succWrap"><strong>SUCCESS</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>

                                    <div  id="GFG">  
                                    <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%" border="1px">
                                      
                                        <thead >
                                              <tr style="background-color:#c2c2c7; text-align:center;">
                                      <th rowspan="2">#</th>
                                            <th rowspan="2">සම්පූර්ණ නම</th>
											<th rowspan="2">තනතුර</th>
                                            <th rowspan="2">අංශය</th>
                                                  <th colspan="5">නිවාඩු</th></tr>
											<!--<th rowspan="2" ></th>-->
											<tr style="background-color:#c2c2c7">
													<th>අනියම්</th>
													<th>වෛද්‍ය</th>
													<th>රාජකාරී</th>
													<th>වෙනත්</th>
													<th>මුළු නිවාඩු සංඛ්‍යාව</th>
											</tr>
                                             
                                    

                                           <!-- </tr>-->
                                            
                                        </thead>
                                        
                                        <tbody>
<?php 
 $sql = "SELECT * from tblemployees where roleId<>1000 and roleId<>0";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{  $Lnic =$result->NIC;           
  $DID5=$result->Department;
$sql5 = "SELECT * from tbldepartments where DepartmentCode=:DID5";
$query5 = $dbh -> prepare($sql5);
$query5->bindParam(':DID5',$DID5,PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
foreach($results5 as $result5)
{	 
$department = $result5->DepartmentName;	  
                                            
 ?>  
                                        <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                           
                                            <td><a href="employeedetails.php?EmpId=<?php echo htmlentities($result->EmpId);?>"><?php echo htmlentities($result->FirstName);?>&nbsp;(<?php echo htmlentities($result->EmpId);?>)</a>
                                                </td>
												<td><?php echo htmlentities($result->designation);?></td>
                                            <td><?php echo $department;?></td>
<?php 											
$numDaysCA=0;
    $numDaysME=0;
    $numDaysOTH=0;
    $numDaysOT=0;
$sqlnic ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Casual' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynic = $dbh -> prepare($sqlnic);
$querynic->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynic->execute();
$resultsnic=$querynic->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynic->rowCount() > 0)
{
foreach($resultsnic as $resultnic)
{ 
 
 $numDC=$resultnic->leave_days;
    $numDaysCA=$numDaysCA+$numDC;
}
}

    $sqlnicme ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Medical' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynicme = $dbh -> prepare($sqlnicme);
$querynicme->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynicme->execute();
$resultsnicme=$querynicme->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynicme->rowCount() > 0)
{
foreach($resultsnicme as $resultnicme)
{ 
    
    $numDM=$resultnicme->leave_days;
    $numDaysME=$numDaysME+$numDM;
}
}
   
    $sqlnicOT ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Duty' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynicOT = $dbh -> prepare($sqlnicOT);
$querynicOT->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynicOT->execute();
$resultsnicOT=$querynicOT->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynicOT->rowCount() > 0)
{
foreach($resultsnicOT as $resultnicOT)
{ 
    
    $numDOT=$resultnicOT->leave_days;
    $numDaysOT=$numDaysOT+$numDOT;
}
}
    $sqlnicOTH ="SELECT * from tbl_leave where nic=:Lnic and leave_type='Other' and YEAR(FromDate)=YEAR(CURDATE()) and leave_status=2";  
    
    $querynicOTH = $dbh -> prepare($sqlnicOTH);
$querynicOTH->bindParam(':Lnic',$Lnic,PDO::PARAM_STR);
$querynicOTH->execute();
$resultsnicOTH=$querynicOTH->fetchAll(PDO::FETCH_OBJ);
    
    
    if($querynicOTH->rowCount() > 0)
{
foreach($resultsnicOTH as $resultnicOTH)
{ 
    
    $numDOTH=$resultnicOTH->leave_days;
    $numDaysOTH=$numDaysOTH+$numDOTH;
}
}	
$sumofleaves = $numDaysCA + $numDaysME + $numDaysOT + $numDaysOTH ;

?>										
											
											<td><?php echo $numDaysCA;?></td>
											<td><?php echo $numDaysME;?></td>
											<td><?php echo $numDaysOT;?></td>
											<td><?php echo $numDaysOTH;?></td>
											<td><?php echo $sumofleaves;?></td>
                                            
                                            <?php 

    
    $stats=$result->roleId;?>
                                         

                                             
                                            <!--<td align="center">
<input type="checkbox" name="select[]" value="<?php //echo htmlentities($result->item_id); ?>" />	

	</td>-->
                            </tr>
                                         <?php $cnt++;} }}?>
                                        </tbody>
										
                                    </table></div>
									</div>
                            </div>
									<div class="form-group mt-4 mb-0">
											
											<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button>
											
											</div>
                                
                                    </div></div></div></div></div>
                  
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
		function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=3508, width=2480'); 
            a.document.write('<html>'); 
            a.document.write('<body ><center><h2>ශ්‍රී සංඝමිත්තා බාලිකා ජාතික පාසල,  මාතලේ</h2> <h3><u>සේවක විස්තරය</u></h3></center><br> <br>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>

        
                       
    </body>
</html>
<?php } ?>