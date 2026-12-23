<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
$error="";
$msg="";
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
    date_default_timezone_set('Asia/Colombo');
$eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT * from  tblemployees where NIC=:eidemp";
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
             $InitialName=$resultemp->InitialName;  
			  $NIC=$resultemp->NIC;            
                        }}


if(isset($_POST['add']))
{
$name=$_POST['name'];
$date_of_appo=$_POST['date_of_appo'];
$reg_no=$_POST['reg_no'];   
$FromDate=$_POST['FromDate'];   
$ToDate=$_POST['ToDate'];  
$leave_type=$_POST['leave_type'];   
$leave_days=$_POST['leave_days'];   
$reason=$_POST['reason'];
$medical_status=$_POST['medical_status'];   
$acting_des=$_POST['acting_des'];    
$PostingDate=date("Y-m-d h:i:sa");  
$nic=$_POST['nic']; 

  $sqlr=mysqli_query($conn,"INSERT INTO tbl_leave(name,date_of_appo,reg_no,FromDate,ToDate,leave_type,leave_days,medical_status,acting_des,PostingDate,reason,leave_status,nic) value('$name','$date_of_appo','$reg_no','$FromDate','$ToDate','$leave_type','$leave_days','$medical_status','$acting_des','$PostingDate','$reason','0','$nic')");
  print $name;

    if ($sqlr) {
	
    $msg="නිවැරදිව තොරතුරු ඇතුලත් කලා";
  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
    }
//header('Location:add_records.php');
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
        <title>WMS - Leaves</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>
		
		<script>
    $(document).ready(function(){
        $("#modalbtn").click(function(){
            $("#myModal").modal('show');
        });
    });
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
	.pb-4, .py-4{
padding-bottom: 0.75rem!important;
    
    padding-top: 0.75rem!important;
}
	
</style>

		
    </head>
    <body class="sb-nav-fixed">
 <?php include('includes/header.php');?>
 
		<!--sidebar-->
		
		<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php include('includes/sidebar.php');?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
					
                        <h4 class="mt-4">නිවාඩු කළමනාකරණය</h4>
						<div class="row">
						     <table align="right" width="100%" style="font-size: 10px;">
                                <tr>
								<td  width="72%"></td><td></td>
                                <td style="background-color:#82d382" width="2%"></td><td>Approved</td>
                                <td style="background-color:#ed4848" width="2%"></td><td>Not Approved</td>
                                <td style="background-color:#ebb34b" width="2%"></td><td>Please Call</td>
                                <td style="background-color:#9cb2e5" width="2%"></td><td>Waiting</td>
                                </tr>
                            </table>
</div>

                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
											<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

<div class=" card mb-4"><div class="btnpopup">
                         <div>
<!---------->
							<button type="button" id="modalbtn" class="btn-sm btn btn-success" style="float: right; " data-toggle="modal">+ නිවාඩු ඉල්ලීම</button>
							<!-- Modal HTML -->
   <!-- Modal HTML -->
    <div id="myModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">නිවාඩු ඉල්ලීම</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
				
                <div class="modal-body">
										<div class="col">
<?php 

$sql1 = "SELECT * from tblemployees WHERE NIC=:NIC";
$query1 = $dbh -> prepare($sql1);
$query1-> bindParam(':NIC',$NIC, PDO::PARAM_STR);
$query1->execute();
$results1=$query1->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query1->rowCount() > 0)
{
foreach($results1 as $result1)
{  	
$nic = $result1->NIC;	
$InitialName	= $result1->InitialName;							
 ?> 
										
										
                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row col-md-12">
                                              
                                                <!--<div class="col-md-12">-->
												<div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="EmpName">නම</label>
													<input class="form-control py-4" id="name" readonly name="name" type="text" required value="<?php echo $InitialName;?>"/>
													<!--<input class="form-control py-4 " id="nic" name="nic" type="text" value="<?php //echo $nic;?>" hidden /><?php //}}?>-->
													</div>
                                                </div>
												<div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="nic">හැදුනුම්පත් අංකය</label>
													
													<input class="form-control py-4 " id="nic" name="nic" readonly type="text" value="<?php echo $nic;?>"  /><?php }}?>
													</div>
                                                </div>
                                                    <!--<div class="form-group"><label class="small mb-1" for="name">නම</label>-->

												
												    <div class="col-md-6">
                                                    <div class="form-group">
                                                     <label class="small mb-1" for="date_of_appo">වර්තමාන සේවයට මුල්වරට පත්වූ දිනය</label>
                                                  
                                                       <input class="form-control py-4 " id="date_of_appo" name="date_of_appo" type="date" class="form-control" autocomplete="off" required>
                                                    </div>
                                                </div>
												
                                                <div class="col-md-6">
                                                    <div class="form-group"><label class="small mb-1" for="reg_no">ලි.ප. අංකය</label>
													<input class="form-control py-4 " id="reg_no" name="reg_no" type="text" placeholder="ලියාපදිංචි අංකය ඇතුලත් කරන්න" required/>
													</div>
                                                </div>
												
                                                    <div class="col-md-12"><label class="small mb-1">නිවාඩු ඉල්ලන දින</label></div>
													
													<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="FromDate">සිට</label>
													<input class="form-control py-4" id="FromDate" name="FromDate" type="date"  required/>
													</div></div>
													<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="ToDate">දක්වා</label>
													<input class="form-control py-4" id="ToDate" name="ToDate" type="date"  required/>
</div>
													
                                                </div>
												
												<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="leave_type">ඉල්ලුම් කරන නිවාඩු වර්ගය</label>
													<select  name="leave_type" autocomplete="off" class="form-control " required >
													<option value="">නිවාඩු වර්ගය තෝරන්න</option>
													<?php $sql = "SELECT * from tbl_leavetype";
													$query = $dbh -> prepare($sql);
													$query->execute();
													$results=$query->fetchAll(PDO::FETCH_OBJ);
													$cnt=1;
													if($query->rowCount() > 0)
													{
													foreach($results as $result)
													{   ?>                                            
													<option value="<?php echo htmlentities($result->leave_type);?>"><?php echo htmlentities($result->leave_type);?></option>
													<?php }} ?>
													</select>
													</div>
												</div>
                                            	<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="leave_days">නිවාඩු දින ගණන</label>
													<input class="form-control py-4" id="leave_days" name="leave_days" type="text" placeholder="නිවාඩු දින ගණන ඇතුලත් කරන්න"  required />
													</div>
                                                </div>
<!----->												 
												 
												 <div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="reason">නිවාඩු ඉල්ලීමට හේතුව</label>
													<input class="form-control py-4" id="reason" name="reason" type="text" placeholder=""  required />
													</div>
                                                </div>

												
												
												<div class="col-md-6">
													<div class="form-group"><label class="small mb-1" for="medical_status">වෛද්‍ය සහතික ඉදිරිපත් කරන්නේද?</label>
													<input class="form-control py-4" id="medical_status" name="medical_status" type="text" placeholder=""   />
													</div>
                                                </div>
												<div class="col-md-12">
													<div class="form-group"><label class="small mb-1" for="acting_des">වැඩ බැලීමට යොදා ඇති පිළිවෙල</label>
													<input class="form-control py-4" id="acting_des" name="acting_des" type="text" placeholder=""   />
													</div>
                                                </div>
												
												</div>
											
											<div class="form-group">
											
										<button   type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary">ADD</button>
											</div></form>
											</div></div></div> </div></div>
<!----->
</div>
							</div>
                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>අනු.අංකය</th>
                                            <th>නම</th>
											<th>මුල් පත්වීම් දිනය</th>
											<th>ලි.ප. අංකය</th>
                                            <th>නිවාඩු ඉල්ලන දින (සිට)</th>
                                            <th>නිවාඩු ඉල්ලන දින (දක්වා)</th>
                                            <th>ඉල්ලුම් කරන නිවාඩු වර්ගය</th>
                                            <th>නිවාඩු දින ගණන</th>
											<th>නිවාඩු ඉල්ලීමට හේතුව</th>
											<th>වෛද්‍ය සහතික ඉදිරිපත් කරන්නේද?</th>
											<th>වැඩ බැලීමට යොදා ඇති පිළිවෙල</th>
											<th>දිනය</th>
											<th>සටහන</th>
                                            <!--<th></th>-->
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
$InitialName=$resultemp->InitialName;
	
 $sqlle = "SELECT * from tbl_leave WHERE name=:InitialName ORDER BY PostingDate DESC" ;
$queryle = $dbh -> prepare($sqlle);
$queryle->bindParam(':InitialName',$InitialName,PDO::PARAM_STR);
$queryle->execute();
$resultsle=$queryle->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryle->rowCount() > 0)
{
foreach($resultsle as $resultle)
{               ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><a href="leaveDetails.php?leave_id=<?php echo htmlentities($resultle->leave_id);?>"><?php echo htmlentities($resultle->name);?></a></td>
                                            <td><?php echo htmlentities($resultle->date_of_appo);?></td>
                                            <td><?php echo htmlentities($resultle->reg_no);?></td>
                                            <td><?php echo htmlentities($resultle->FromDate);?></td>
                                            <td><?php echo htmlentities($resultle->ToDate);?></td>
                                            <td><?php echo htmlentities($resultle->leave_type);?></td>
                                            <td><?php echo htmlentities($resultle->leave_days);?></td>
											<td><?php echo htmlentities($resultle->reason);?></td>
                                            <td><?php echo htmlentities($resultle->medical_status);?></td>
                                            <td><?php echo htmlentities($resultle->acting_des);?></td>
                                            <td><?php echo htmlentities($resultle->PostingDate);?></td>
											   <?php 
                                                    $leave_status=$resultle->leave_status;
												?>	
                                 <?php if ($leave_status==0 ){  ?><td style="background-color:#9cb2e5"><span style="color: white">Waiting for Approval</span></td> <?php  } ?>
								<?php if ($leave_status==1 ){  ?><td style="background-color:#ebb34b"><span style="color: white">Please Call for Approval</span></td> <?php  } ?>
								<?php if ($leave_status==2 ){  ?><td style="background-color:#82d382"><span style="color: white">Approved </span></td> <?php  } ?>
								<?php if ($leave_status==3 ){  ?><td style="background-color:#ed4848"><span style="color: white">Not Approved</span></td> <?php  } ?>
    
												

                                            <!--<td><a href="editleave.php?leave_id =<?php //echo htmlentities($result->leave_id );?>"><img src="assets/img/edit.png"/></a></td>-->
                                        </tr>
                                         <?php $cnt++;} }}}?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
                            </div>
                                </div></div></div></div>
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
    </body>
</html>
<?php } ?> 