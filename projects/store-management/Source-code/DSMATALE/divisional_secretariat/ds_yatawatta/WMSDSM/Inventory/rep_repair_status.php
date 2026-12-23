<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
$rep_status=0;
$cost_r=0;
$rep_serial_No="";
$res="";
$rep_history_id=0;

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
$eidemp=$_SESSION['alogin'];
$sqlemp = "SELECT FirstName,EmpId,Department from  tblemployees where NIC=:eidemp";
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
			$_SESSION['EmpID']=$EmpID;
            $EmpDep=$resultemp->Department;
 }}


if(isset($_POST['update']))
{

$item_id=intval($_GET['item_id']);
$rep_id=$_POST['rep_id'];
$status_type=$_POST['status_type'];
$solution=$_POST['solution'];
$cost=$_POST['cost'];
$com_date=$_POST['com_date'];
//$com_date=date("Y-m-d",strtotime($com_date));
$com_date=date($com_date);
$rep_history_id=$_POST['rep_history_id'];
$replaced_date=date("Y-m-d h:i:sa");
$item_cost=$_POST['item_cost'];
//$EmpId=$_POST['EmpID'];
if(!empty($com_date)){
$status_type=4;
}

	$sql_r="UPDATE inv_repair SET status_type='$status_type',solution='$solution',cost='$cost',com_date='$com_date',rep_status='$status_type' WHERE rep_id='$rep_id' ";
	if($status_type >1){
	$res= mysqli_query($conn, $sql_r) or die(mysqli_error());
	}
 
  $sql_c2=mysqli_query($conn,"UPDATE inv_rep_history SET cost='$cost' where rep_history_id='$rep_history_id' and rep_id='$rep_id'");  
  
    
$sql_r1=mysqli_query($conn,"UPDATE inv_issue_item SET rep_status='$status_type' where item_id='$item_id'");   


$rep_serial_No_arr=($_POST['rep_serial_No']);
$rep_Item_Name_arr=($_POST['rep_Item_Name']);
$item_cost_arr=($_POST['item_cost']);

 $item_length=count($rep_serial_No_arr);
	for ($i=0;$i<=$item_length-1;$i++){
		$rep_Item_Name=mysqli_real_escape_string($conn,$rep_Item_Name_arr[$i]);
		$rep_serial_No=$rep_serial_No_arr[$i];
		$item_cost=$item_cost_arr[$i];
 
 $sql_repitem="INSERT INTO inv_rep_item(rep_Item_Name,rep_serial_No,item_id,item_cost,rep_id,replaced_date) VALUES ('$rep_Item_Name','$rep_serial_No','$item_id','$item_cost','$rep_id','$replaced_date')";
	if($item_cost >0){
	$res= mysqli_query($conn, $sql_repitem) or die(mysqli_error());
	}
   
   
  $sql7 = "SELECT * from inv_rep_item where item_id=:item_id AND rep_id=:rep_id";
$query7 = $dbh -> prepare($sql7);
$query7->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query7->bindParam(':rep_id',$rep_id,PDO::PARAM_STR);
$query7->execute();
$results7=$query7->fetchAll(PDO::FETCH_OBJ);
foreach($results7 as $result7)
{
$item_id = $result7->item_id;
$rep_id = $result7->rep_id;
$rep_serial_No = $result7->rep_serial_No;
$rep_Item_Name = $result7->rep_Item_Name;
$item_cost = $result7->item_cost;
$replaced_date = $result7->replaced_date;
}      
  
   
   
 $sql_his="INSERT INTO inv_rep_history(rep_serial_No,rep_Item_Name,item_id,EmpId,rep_id,cost,date) VALUES('$rep_serial_No','$rep_Item_Name','$item_id','$EmpID','$rep_id','$item_cost','$replaced_date')";
		if($item_cost >0){
$res= mysqli_query($conn, $sql_his) or die(mysqli_error());
}


}
   
    
    if($res)
{
$msg="Repair status updated Successfully";
}
else 
{
$error="Something went wrong. Please try again";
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
        <title>Dashboard - PDS - DS Office Admin</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
		<style>
	 .btnpopup{ margin: 5px;
    }
	
	 .table td{	    padding: 0rem; padding-left:0.2rem;
		}
	
	.form-row {
                    padding-bottom:10px;
                     }
		

  .add-more , .remove-add-more { padding: 0;}

	.btn-group-lg>.btn, .btn-lg{
	padding: 0.25rem 0.5rem; 
	font-size: 1rem;
	}
	.table-responsive{ font-size: 13px;}
	
	
	.pb-4, .py-4{
padding-bottom: 0.75rem!important;
    font-size: small;
    padding-top: 0.75rem!important;
}
.form-control{
font-size :small;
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
                        <h4 class="mt-4">Update Items 
						<a href="rep_index.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4>
						<!--<a class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" onClick="history.back()" >Back</a></h4>-->
                        <div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body" style="background-color: #9FE7EC;">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<?php 
$item_id=intval($_GET['item_id']);
$sql = "SELECT * from inv_item WHERE item_id=:item_id";
$query = $dbh -> prepare($sql);
$query-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{             
$item_id=$result->item_id;   
$cat_id=$result->cat_id;  


$sql5 = "SELECT * from inv_catagory where cat_id=:cat_id";
$query5 = $dbh -> prepare($sql5);
$query5->bindParam(':cat_id',$cat_id,PDO::PARAM_STR);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
foreach($results5 as $result5)
{
$cat_id=$result5->cat_id; 
$category = $result5->cat_name;
}





  ?> 


                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row">
											
                                               <div class="col-md-12">
											 <table>
											 <tbody style="font-size: small;">
												 
												 <tr>
													 <td width="50%;"><label class=" mb-1" for="cat_id"><b>Category </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo $category;?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="item_name"><b>Item Name </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->item_name);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="brand"><b>Brand </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->brand);?></td>
												 </tr>
												 <tr>
													 <td><label class="mb-1" for="model"><b>Model </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->model);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="serial_No"><b>Serial Number </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->serial_No);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="price"><b>Price (Rs.) </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->price);?></td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="warranty"><b>Purchase Date </b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->date);?> </td>
												 </tr>
												 <tr>
													 <td><label class=" mb-1" for="warranty"><b>Warranty</b></label></td>
													 <td><b>:</b>&nbsp;<?php echo htmlentities($result->warranty);?></td>
												 </tr>
											 </tbody>
											 </table>
												
                                            	
											
                                            </div>
											<?php //}}?>
<!---->						

							<div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="" width="75%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
                                            <th>Sub Item Serial Number</th>
                                            <th>Sub Item Name</th>
                                        </tr>
                                    </thead>
									<tbody>
<?php 
$item_id=intval($_GET['item_id']);
$sql2 = "SELECT * from inv_sub_item WHERE item_id=:item_id";
$query2 = $dbh -> prepare($sql2);
$query2-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query2->rowCount() > 0)
{
foreach($results2 as $result2)
{               ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo htmlentities($result2->sub_serial_No);?></td>
                                            <td><?php echo htmlentities($result2->sub_item_name);?></td>
                                        </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
                                </table>
						<hr style=" display: block; height: 1px; border: 0; border-top: 1px solid #000; margin: 1em 0; padding: 10px;" />
   <?php 
$item_id=intval($_GET['item_id']);  

$sql3 = "SELECT * from inv_repair WHERE item_id=:item_id";
$query3 = $dbh -> prepare($sql3);
$query3-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{             
  
$fault=$result3->fault; 
$rep_status=$result3->rep_status; 
$rep_id=$result3->rep_id; 
$status_type=$result3->status_type;
$solution=$result3->solution;
$cost=$result3->cost;
$com_date=$result3->com_date;
}

$sql4 = "SELECT * from inv_item where item_id=:item_id";
$query4 = $dbh -> prepare($sql4);
$query4->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
foreach($results4 as $result4)
{
$item = $result4->item_name;
}

$sql8 = "SELECT * from inv_issue_item WHERE item_id=:item_id";
$query8 = $dbh -> prepare($sql8);
$query8-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query8->execute();
$results8=$query8->fetchAll(PDO::FETCH_OBJ);
foreach($results8 as $result8)
{             
  
$EmpId=$result8->EmpId;   

}

 $sql6 = "SELECT * from inv_rep_item where item_id=:item_id";
$query6 = $dbh -> prepare($sql6);
$query6->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query6->execute();
$results6=$query6->fetchAll(PDO::FETCH_OBJ);
foreach($results6 as $result6)
{
$rep_serial_No= $result6->rep_serial_No;
$rep_Item_Name= $result6->rep_Item_Name;
$cost_r = $result6->item_cost;

}
//$total_cost=total_cost+($cost+$cost_r);
			
                                 
													
                                  if ($rep_status>=1){
                                   ?>
								   <div class="col-md-12">
									<b>Fault : </b>	&nbsp;&nbsp;&nbsp;<?php echo htmlentities($result3->fault);?><br><br>
								</div>
								<?php
								if ($rep_status>=1){
								?>
								<div class="col-md-12">
									<b>Repaired History : </b>	
									 <table class="table table-bordered" id="" width="75%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>Sr no</th>
                                            <th>Date</th>
                                            <th>Fault</th>
											<th>Repaired Item Name</th>
											<!--<th>Repaired Item cost</th>-->
											<th>Cost</th>
											
                                        </tr>
                                    </thead>
									<tbody>
									
<?php 
//$item_id=intval($_GET['item_id']);
$total_cost=0;
$sql_h = "SELECT * from inv_rep_history WHERE item_id=:item_id";
$query_h = $dbh -> prepare($sql_h);
$query_h-> bindParam(':item_id',$item_id, PDO::PARAM_STR);
$query_h->execute();
$results_h=$query_h->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query_h->rowCount() > 0)
{
foreach($results_h as $result_h)
{             
$date= $result_h->date;
$rep_Item_Name= $result_h->rep_Item_Name;
$cost= $result_h->cost;
$total_cost=$total_cost+$cost;
$rep_history_id	= $result_h->rep_history_id;						
	?>								
									
									
									
									
									<tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo $date;?></td>
											
											<td><?php echo htmlentities($result_h->fault);?></td>
											
											<td><?php echo htmlentities($result_h->rep_Item_Name);?></td>
											
											
                                            
											<td align="right"><?php echo number_format( $cost, 2 );?></td>
											
											
											
                                        </tr>
                                         
										 <?php 
										 $cnt++;
										 } ?>
										 <tr>
										 <td colspan="4"><b>Total Cost</b></td>
										 <td align="right"><b><?php echo number_format( $total_cost, 2 );?></b></td>
										 </tr>
                                    </tbody>
                                </table>
									
									
								</div>
								<?php }} ?>
<!-----status----->
									<div class="col-md-12">
									<!--<b>Add Status : </b><br>-->
									
<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-->


									<?php
											
											if($rep_status==3){
											
									?>
									<b>Add Status : </b><br>
									<input type="checkbox" id="Stores" name="status_type" value="3" checked><label for="Stores">&nbsp;&nbsp;&nbsp;Attend for job by Stores </label>
									<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>

									 <?php
									}
									else if($rep_status==1){
										 echo'<b>Add Status : </b><br><input id="Stores" type="checkbox" name="status_type" value="3" > &nbsp;&nbsp;&nbsp; Attend for job by Stores ';
									}
									?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									
									
									<?php
											
											if($rep_status==1){
											
									?>
<!---->									
								
									
									
									
									<br><br>
									Solution :
									<input class="form-control py-4"id="solution"  name="solution" type="text" value="<?php echo htmlentities($result3->solution);?>"/>
									<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>

									
									<br>
									<div class="form-row">
									<div class="col-md-6">
									Cost (Rs.) : 
									<input class="form-control py-4"id="cost"  name="cost" type="text" value="<?php echo htmlentities($result3->cost);?>"/>
									<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>

									</div>
									<div class="col-md-6">
									Completed date : 
									<input class="form-control py-4"id="com_date"  name="com_date" type="date" value="<?php echo htmlentities($result3->com_date);?>"/>
									<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/><br>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
									</div>
									</div>
									
<!---end-->									
									
	  <div class="form-group add-field card " style="background-color:#9FE7EC; border:#ffffff;">
									
                                           <div class="user">
											<div class="form-row">
										<div class="col-md-4" >
										<input class="form-control " id="rep_serial_No" name="rep_serial_No[]" type="text" placeholder="Repaired Item Serial Number" />
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
										<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									    <input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
										</div>
										<div class="col-md-4"> 
										<input class="form-control " id="rep_Item_Name" name="rep_Item_Name[]" type="text" placeholder="Repaired Item Name"  />
										<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									    <input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>

										</div>
										<div class="col-md-4"> 
										<input class="form-control " id="item_cost" name="item_cost[]" type="text" placeholder="Item Cost"  />
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
										<input id="rep_history_id" type="text" name="rep_history_id" value="<?php echo htmlentities($result_h->rep_history_id);?>" hidden/>
										
										</div>
		</div>
            
          </div>
		
		</div>
	  <div class="add-more btn"><span><img src="images/add-icon.png"/></span></div>
									
									
									
								</div>


<!-----end status----->							

                                    </div>
                                                </div></div>
												                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-primary">Update</button>

												<?php
									} ?>

<!---->										


<!---start--->
									<?php
											
											if($status_type==3){
											
									?>
<!---->									
								
									
									
									
									<br><br>
									Solution :
									<input class="form-control py-4"id="solution" required name="solution" type="text" value="<?php echo htmlentities($result3->solution);?>"/>
									<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>

									
									<br>
									<div class="form-row">
									<div class="col-md-6">
									Cost (Rs.) : 
									<input class="form-control py-4"id="cost" required name="cost" type="text" value="<?php echo htmlentities($result3->cost);?>"/>
									<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>

									</div>
									<div class="col-md-6">
									Completed date : 
									<input class="form-control py-4"id="com_date" required name="com_date" type="date" value="<?php echo htmlentities($result3->com_date);?>"/>
									<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/><br>
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
									</div>
									</div>
									
<!---end-->									
									
	  <div class="form-group add-field card " style="background-color:#9FE7EC; border:#ffffff;">
									
                                           <div class="user">
											<div class="form-row">
										<div class="col-md-4" >
										<input class="form-control " id="rep_serial_No" name="rep_serial_No[]" type="text" placeholder="Repaired Item Serial Number" />
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
										<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									    <input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
										</div>
										<div class="col-md-4"> 
										<input class="form-control " id="rep_Item_Name" name="rep_Item_Name[]" type="text" placeholder="Repaired Item Name"  />
										<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									    <input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>

										</div>
										<div class="col-md-4"> 
										<input class="form-control " id="item_cost" name="item_cost[]" type="text" placeholder="Item Cost"  />
									<input id="item_name" type="text" name="item_id" value="<?php echo htmlentities($result4->item_id);?>" hidden/>
									<input id="EmpId" type="text" name="EmpId" value="<?php echo htmlentities($result8->EmpId);?>" hidden/>
										<input id="rep_id" type="text" name="rep_id" value="<?php echo htmlentities($result3->rep_id);?>" hidden/>
										<input id="rep_history_id" type="text" name="rep_history_id" value="<?php echo htmlentities($result_h->rep_history_id);?>" hidden/>
										
										</div>
		</div>
            
          </div>
		
		</div>
	  <div class="add-more btn"><span><img src="images/add-icon.png"/></span></div>
									
									
									
								</div>


<!-----end status----->							

                                    </div>
                                                </div></div>
												                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-primary">Update</button>

												<?php
									} ?>




<!-----end---->

	
<!--                                            <div class="form-group mt-4 mb-0">
											<button type="submit" name="update" onClick="return valid();" id="update" class="btn btn-primary">Update</button>
-->											
											
                                                </div>
                                <?php }}}//}?>
                                        </form>
										
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                </main>
				<div><br></div>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2019</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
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
        
         var data_fo = $('.add-field').html();
    var sd = '<div class="remove-add-more btn btn-sm"><img src="images/remove-icon.png"/></div>';
	var data_combine = data_fo.concat(sd);
    var max_fields = 100; //maximum input boxes allowed
//    var wrapper2 = $(".form-row"); //Fields wrapper
	var wrapper = $(".user"); //Fields wrapper
    var add_button = $(".add-more"); //Add button ID

    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
        $(wrapper).append(data_combine); //add input box
//		$(wrapper2).append(data_combine); //add input box
        //$(wrapper).append('<div class="remove-add-more">Remove</div>')
      }
      // console.log(data_fo);
    });

    $(wrapper).on("click",".remove-add-more", function(e){ //user click on remove text
        e.preventDefault();
        $(this).prev('.user').remove();
        $(this).remove();
        x--;
    })
        </script>

		
		
		
    </body>
</html>
<?php } ?> 