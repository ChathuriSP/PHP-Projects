<?php
session_start();
//error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
$FirstName=0;
$designation=0;
$department=0;
$numDaysCA=0;
$numDaysME=0;
$numDaysOT=0;
$numDaysOTH=0;
$sumofleaves=0;
//$reorder_level=0;



if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}

else{
if(isset($_POST['add']))
{
//$supplier_id=$_POST['supplier_id']; 

$FirstName_arr=($_POST['FirstName']);
$designation_arr=($_POST['designation']);   
$department_arr=($_POST['department']); 
$numDaysCA_arr=($_POST['numDaysCA']); 
$numDaysME_arr=($_POST['numDaysME']); 
$numDaysOT_arr=($_POST['numDaysOT']);
$numDaysOTH_arr=($_POST['numDaysOTH']);
$sumofleaves_arr=($_POST['sumofleaves']);

//$checkbox=($_POST['select']);


//print_r ($sumofleaves_arr);
 $item_length=count($checkbox);
	for ($i=0;$i<=$item_length-1;$i++){
		$sumofleaves=mysqli_real_escape_string($conn,$sumofleaves_arr[$i]);
		$EmpId=$EmpId_arr[$i];
		$numDaysCA=$numDaysCA_arr[$i];
		$numDaysME=$numDaysME_arr[$i];
		$numDaysOT=$numDaysOT_arr[$i];
		$numDaysOTH=$numDaysOTH_arr[$i];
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
        <title>WMS - Stores</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
<!--				<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
		
	

<style>
    
	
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
 <?php //include('includes/header.php');?>
 
		<!--sidebar-->
		
		<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php //include('includes/sidebar.php');?>
            </div>
		
			
			
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h4 class="mt-4">සේවක විස්තරය</h4><a href="order_for_purchase.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4><br>
						<!---->					
		                    
						
	<!---->		
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body" >

										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4">

                            <div class="card-body" id="GFG">
                                <div class="table-res">
								<form method="post" action="#" name="" > 
 

											

								   <table class="table table-bordered"  width="100%" cellspacing="0" id="printTable" border="1px" style="font-size:12px;">
								   
                                       <thead >
                                              <tr style="background-color:#c2c2c7">
                                      <th rowspan="2">#</th>
                                            <th rowspan="2">සම්පූර්ණ නම</th>
											<th rowspan="2">තනතුර</th>
                                            <th rowspan="2">අංශය</th>
											<th colspan="5">නිවාඩු</th>
											<!--<th rowspan="2" ></th>-->
											<tr style="background-color:#c2c2c7">
													<th>අනියම්</th>
													<th>වෛද්‍ය</th>
													<th>රාජකාරී</th>
													<th>වෙනත්</th>
													<th>මුළු නිවාඩු සංඛ්‍යාව</th>
											</tr>
                                             
                                    

                                            </tr>
                                            
                                        </thead>
									
									<tbody>
                                       
<?php 
// 	$item_length=count($checkbox);
//	for ($i=0;$i<=$item_length-1;$i++){
//	 $EmpId=$checkbox[$i];
//$cnt=1;
 $sql2 = "SELECT * from tblemployees where roleId<>1000 and EmpId=:EmpId";
//$sql2 = "SELECT * from tblstores_items where item_id=:itemID";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':EmpId',$EmpId,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
 $Lnic =$result2->NIC;           
  $DID5=$result2->Department;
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
											<td> <?php echo htmlentities($i+1);?></td>
                                            <td><?php echo htmlentities($result2->FirstName);?>
											<input id="item_name" type="text" name="FirstName[]" value="<?php echo htmlentities($result2->FirstName);?>" hidden/>
											</td>
											<td ><?php echo htmlentities($result2->designation);?>
											<input id="view_total" type="text" name="designation[]" value="<?php echo htmlentities($result2->designation);?>" hidden/>

											</td>
											<td ><?php echo $department;?>
											<input id="reorder_level" type="text" name="department[]" value="<?php echo htmlentities($result5->department);?>" hidden/>

											</td>
										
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
											
											<td><?php echo $numDaysCA;?>
											<input id="numDaysCA" type="text" name="numDaysCA[]" value="<?php echo $numDaysCA;?>" hidden/></td>
											<td><?php echo $numDaysME;?>
											<input id="numDaysME" type="text" name="numDaysME[]" value="<?php echo $numDaysME;?>" hidden/></td>
											<td><?php echo $numDaysOT;?>
											<input id="numDaysOT" type="text" name="numDaysOT[]" value="<?php echo $numDaysOT;?>" hidden/></td>
											<td><?php echo $numDaysOTH;?>
											<input id="numDaysOTH" type="text" name="numDaysOTH[]" value="<?php echo $numDaysOTH;?>" hidden/></td>
                                            <td><?php echo $sumofleaves;?>
											<input id="sumofleaves" type="text" name="sumofleaves[]" value="<?php echo $sumofleaves;?>" hidden/></td>
                                            <?php 

    
    $stats=$result->roleId;?>
                                         

                                             
                                            <td align="center">
<input type="checkbox" name="select[]" value="<?php echo htmlentities($result->EmpId); ?>" />	

	</td>
                            </tr>
                                         <?php $cnt++;} }}?>
                                    </tbody>
									
                                </table>
								
</form>
			  </div>
                                </div>
								
                            </div>
						<!--<button class="btn btn-sm" onClick="javascript:window.print();" style="float:right; background-color:#71A0F9; color:#ffffff;">Print Purchas Orders</button> -->
						<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button>
                        </div>
  <!----------->
                            </div>
							</div>      
   <!----------->                         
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