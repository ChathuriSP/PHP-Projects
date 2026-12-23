<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
date_default_timezone_set("Asia/Colombo");
$error="";
$msg="";
$issue_qty=0;
$remark_status=0;
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_POST['add']))
{
$item_id=$_POST['item_id'];
$remark_type=$_POST['remark_type']; 
$remark=$_POST['remark']; 
$remove_qty=$_POST['remove_qty'];  
$date=date("Y-m-d h:i:sa");  


$sql3 = "SELECT * from inv_item where item_id=:item_id";
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{
$total = $result3->total_qty; 
} 

$new_total1=$total - $remove_qty;
$sql_t=mysqli_query($conn,"UPDATE inv_item SET total_qty='$new_total1' where item_id='$item_id'");

  $sql_s="INSERT INTO inv_stock(item_id,remove_qty,total_qty,remove_date,remark_type,remark) VALUES ('$item_id','$remove_qty','$new_total1','$date','$remark_type','$remark')";
$res5= mysqli_query($conn, $sql_s) or die(mysqli_error()); 


if($sql_s)
{


$msg="Item Removed Successfully";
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
        <title>IMS - SSB</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
		
<!--		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<!--		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>-->
		
		<script>
    $(document).ready(function(){
        $("#modalbtn").click(function(){
            $("#myModal").modal('show');
        });
    });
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
 <?php include('includes/header.php');?>
 
		<!--sidebar-->
		
		<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php include('includes/sidebar.php');?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
					
                        <h4 class="mt-4">ප්‍රයෝජනයට ගත නොහැකි භාණ්ඩ ලේඛනය</h4>
							<!---->					
		                     <div class="row">
			 <div class="card-body">
                 
				  
				 
				    <button type="button" class="btn btn-primary btn-sm" style="width:100px; height:30px;"><a href="inv_managecategories.php" style=" color:#FFFFFF;">Categories </a></button>
				   <button type="button" class="btn btn-success btn-sm" style="width:100px; height:30px;"><a href="inv_managesuppliers.php" style=" color:#FFFFFF;">Supplier </a></button>
				   <button type="button" class="btn btn-danger btn-sm" style="width:100px; height:30px;"><a href="inv_managereceiveitems.php" style=" color:#FFFFFF;">Items</a></button>
				   <button type="button" style=" background-color: #FF33FF; border: none; width:100px; height:30px;" class="btn btn-primary btn-sm"><a href="inv_receiveditems.php" style=" color:#FFFFFF;">Received Items </a></button>
				   <button type="button" style=" background-color: #9999FF; border: none; width:100px; height:30px;" class="btn btn-primary btn-sm"><a href="inv_issueitems.php" style=" color:#FFFFFF;">Issue Items </a></button>
				   <button type="button" style=" background-color: #AC5959; border: none; height:30px;" class="btn btn-primary btn-sm"><a href="inv_instock_items.php" style=" color:#FFFFFF;">In Stock Items </a></button>
				   
				    <button type="button" style=" background-color: #CC33CC; border: none;  height:30px;" class="btn btn-primary btn-sm"><a href="issued_details.php" style=" color:#FFFFFF;">Inventory Details </a></button>
					<button type="button" style=" background-color: #E67815; border: none;  height:30px;" class="btn btn-primary btn-sm"><a href="inv_removed_item_list.php" style=" color:#FFFFFF;">Removed Inventory Items </a></button>
                        </div>           </div>
						
	<!---->		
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
							<button type="button" id="modalbtn" class="btn-sm btn btn-success" style="float: right; " data-toggle="modal">+ ප්‍රයෝජනයට ගත නොහැකි භාණ්ඩ එක් කරන්න</button><br>
							<!-- Modal HTML -->
   <!-- Modal HTML -->
    <div id="myModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Remove Items</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
				
                <div class="modal-body">
										<div class="col">
                                         <form id="example-form" method="post" name="additems">
                                            <div class="form-row col-md-12">
                                              
                                                <div class="input-field col-md-12">
												   <div class="form-group"><label class="small mb-1" for="item_id">භාණ්ඩයේ නම</label><br>
												<select  name="item_id" autocomplete="off"  class="form-control" required>
													<option value="">Item Name</option>
													<?php 

$sql6 = "SELECT * from inv_item ";
$query6 = $dbh -> prepare($sql6);
$query6->execute();
$results6=$query6->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query6->rowCount() > 0)
{
foreach($results6 as $result6)
{  
$item_id=$result6->item_id;
$item_name = $result6->item_name;
$serial_No = $result6->serial_No;										
													
													 ?>   
                                         
													<option value="<?php echo htmlentities($result6->item_id);?>"><?php echo htmlentities($result6->item_name);?>&nbsp;(<?php echo htmlentities($result6->serial_No);?>)</option>
													<?php  }} //}?>
													</select>
												</div></div>
												
												<div class="input-field col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="remove_qty">ඉවත් කරන ප්‍රමාණය</label>
													<input class="form-control py-4" id="remove_qty" name="remove_qty" type="text" placeholder="Enter Remove Quantity"  />
													</div>
                                                </div>
												<div class="col-md-12">
									<b>Add Remark : </b><br>
									<input type="radio" id="S" name="remark_type" value="S"><label for="S">&nbsp;&nbsp;විකිණිය යුතු භාණ්ඩ (S)</label><br>
									<input type="radio" id="D" name="remark_type" value="D"><label for="D">&nbsp;&nbsp;විණාශ කොට දැමිය යුතු භාණ්ඩ (D)</label><br>
									<input type="radio" id="R" name="remark_type" value="R"><label for="R">&nbsp;&nbsp;ප්‍රතිසංස්කරණය කළ හැකි භාණ්ඩ (R)</label><br>
										<input type="radio" id="T" name="remark_type" value="T"><label for="T">&nbsp;&nbsp;ප්‍රසිද්ධ ටෙන්ඩර් මඟින් විකිණීම සඳහා (T)</label>
									
									</div>
												
												<div class="input-field col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="remark"><br>කිවයුතු විශේෂ කරුණු <br>
සැළකිය යුතුයි: භාණ්ඩ භාවිතා කරනු ලැබූ කාලපරිච්ඡේදය මෙහි සඳහන් කළ යුතුය</label>
													<input class="form-control py-4" id="remark" name="remark" type="text" placeholder="Enter Remarks"  />
													</div>
                                                </div>
													
                                             <div class="form-group modal-footer">
											
										<button   type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary">ADD</button>
											</div>
											</form>
											<!--<div class="form-group modal-footer">
											
										<button   type="submit" name="add" onClick="return valid();" id="add" class="btn btn-sm btn-primary">ADD</button>
											</div>-->
                    
                    </div>
											</div></div> </div></div>
<!----->
</div>
							</div>
                            <div class="card-body" id="GFG">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="" width="100%" cellspacing="0" border="1px" >
                                      <thead>

										<tr class="table-active">
                                            <th>අනු. අංකය</th>
                                            <th>භාණ්ඩ</th>
                                            <th>අංකය</th>
											<th>ලකුණ Sද,Dද,Rද,Tද යනු මෙහි සඳහන් කළ යුතුය</th>
											<!--<th>ඉවත් කරන ලද ප්‍රමාණය</th>-->
											<th>කිවයුතු විශේෂ කරුණු <br>
සැළකිය යුතුයි: භාණ්ඩ භාවිතා කරනු ලැබූ කාලපරිච්ඡේදය මෙහි සඳහන් කළ යුතුය</th>
											<!--<th>ඉවත් කරන ලද දිනය</th>-->
                                            <!--<th>Action</th>-->
                                        </tr>
                                    </thead>
									<tbody>
<?php 
$sql = "SELECT * from inv_stock";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{  
$remove_qty = $result->remove_qty; 
$item_id=$result->item_id ;   
     
$sql2 = "SELECT * from inv_item where item_id=:item_id";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':item_id',$item_id,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
foreach($results2 as $result2)
{
$item = $result2->item_name;
$serial_No = $result2->serial_No;
}

if ( $remove_qty>0 ){

     ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
											<td><a href="inv_view_item_details.php?item_id=<?php echo htmlentities($result->item_id);?>"><?php echo $item;?>&nbsp;(<?php echo $serial_No;?>)</a></td>
											<td><?php echo htmlentities($result->item_id);?></td>
											<td><center><?php echo htmlentities($result->remark_type);?></center></td>
											<!--<td><?php //echo htmlentities($result->remove_qty);?></td>-->
											<td><?php echo htmlentities($result->remark);?></td>
											
                                            <!--<td><a href="#.php?item_id=<?php //echo htmlentities($result->item_id);?>"><?php //echo htmlentities($result->item_name);?></a></td>-->
                                            <!--<td><?php //echo htmlentities($result->remove_date);?></td>-->
                                            <!--<td><a href="inv_editsuppliers.php?sup_id=<?php //echo htmlentities($result->sup_id);?>"><i class="material-icons">mode_edit</i></a></td>-->
                                        </tr>
                                         <?php $cnt++;}} }?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
                            </div>
                                </div></div></div>
								<button onClick="printDiv()"class="btn btn-sm" style="float:right; background-color:#71A0F9; color:#ffffff;">Print</button></div>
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
            a.document.write('<body ><center> <h3><u>ප්‍රයෝජනයට ගත නොහැකි භාණ්ඩ ලේඛනය</u></h3></center><br> අන්‍ය වූ ලිපියක් නොමැතිව භාණ්ඩාගාරය වෙත හෝ දෙපාර්තුමේන්තු ප්‍රධානියා වෙත හෝ ආණ්ඩුවේ ඒජන්ත වෙත හෝ යැවීම සඳහා වේ. (මු.රෙ. 877) <br><br> දෙපාර්තුමේන්තුව : ..................................................   <br><br>'); 
            a.document.write(divContents);
			a.document.write('<br><br>මුළු භාණ්ඩ ගණන අකුරෙන් සටහන් කළ යුතුය : .......................................................................................<br><br><br>')
			a.document.write('දිනය  20........................ මස........................දින  දීය.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;අත්සන :.......................................... <br><br><hr>'); 
			a.document.write('<p style="float:right;">දිනය  20........................ මස........................දින  දීය.</p><br><br><br>'); 
			a.document.write('877 මු.රෙ. අනුකූලව ඉහත සඳහන් වූණු භාණ්ඩ පරීක්ෂා කොට බලා ඉන් කුමක් විකිණිය යුතුද, කුමක් විනාශ කොට දැමිය යුතුද, කුමක් වරාය ඉංජිනේරු දෙපාර්තුමේන්තුවට යැවිය යුතුදැයි වාර්තා කිරීම සඳහා පහත දැක්වෙන මණ්ඩලය පත් කරන ලදි.<br>'); 
			a.document.write('මණ්ඩලය :......................................................................................................................................<br>යන අයගෙන් සමන්විතය.'); 
			
			a.document.write('<p style="float:right;">.......................................................<br>දෙපාර්තුමේන්තු ප්‍රධානියා</p><br><br><br><br>'); 
			a.document.write('<hr>'); 
			a.document.write('<center><h4>මණ්ඩලයේ වාර්තාව</h4></center>'); 
			a.document.write('<p>&nbsp;&nbsp;මෙම ලේඛනයේ සඳහන් වී ඇති භාණ්ඩ පරීක්ෂාකොට බැලූ මණ්ඩලය එම භාණ්ඩ අතරින් S අක්ෂරය යෙදූ භාණ්ඩ ප්‍රයෝජනයට ගත නොහැකි බැවින් විකිණිය යුතු බවත්, D අක්ෂරය යෙදූ භාණ්ඩ ප්‍රයෝජනයට ගත නොහැකි බැවින් විනාශ කොට දැමිය යුතු බවත්, R අක්ෂරය යෙදූ භාණ්ඩ ප්‍රතිසංස්කරනය කළ හැකි බැවින් ඉතිරි කොට තබා ගත යුතු බවත් , T අක්ෂරය යෙදූ භාණ්ඩ ප්‍රයෝජනයට ගත නොහැකි බැවින් ප්‍රසිද්ධ ටෙන්ඩර මඟින් විකිණීම සඳහා වරාය ඉංජිනේරු දෙපාර්තුමේන්තුව වෙත යැවිය යුතු බවත් වාර්තා කරමි.</p>'); 
			a.document.write('<p style="float:right;">(අත්සන් කළේ) :...................................................<br>පරීක්ෂක මණ්ඩලය<br></p><br><br>'); 
			a.document.write('දිනය  20........................ මස........................දින  දීය.<br><br>'); 
			a.document.write('<hr>');
			a.document.write('පහත සඳහන් රෙගුලාසි වලට හැකි තරම් අදාළ වන පරිදි මණ්ඩලයේ නිර්දේශනයට අනුකූලව මෙසේ නියෝග කරනු ලැබේ :- <br><br>'); 
			a.document.write('<ol><li>භාණ්ඩ විකිණීමේදී හා අනුමත කරන ලද පරිදි විනාශ කිරීමේදීද මණ්ඩලයේ සාමාජිකයෙක් ද එහි සිටිය යුතුය.</li>  <li>විකිණීමට නියමිත වූ එහෙත් , කිසිම ඉල්ලීමක් ඉදිරිපත් නොවුණු, නැතහොත් විකිණනු ලැබ මුදල් ද ගෙවූ, එහෙත් මිලයට ගත් තැනැත්තා විසින් ඉවත් කර ගනු නොලැබූ භාණ්ඩ, මණ්ඩලයේ සාමාජිකයකු ඉදිරිපිට දීම විනාශ කළ යුතුය.</li>  <li>විකුණන ලද භාණ්ඩ ද, ඉන් ලැබුණු මුළු මුදල ද විනාශ කරන ලද භාණ්ඩ ද පිළිබඳ සහතිකයක් මණ්ඩලයේ සාමාජිකයෙකු විසින් එම මණ්ඩලයේ වාර්තා සටහනට ඇමිණිය යුතුය.බඩු විකිණීම පිළිබඳ දැන්වීම සෑහෙන පමණ ප්‍රසිද්ධ කළ යුතුද වේ.</li> <li>උපකරණ කිසිවක් විකිණීම පිණිස ඇත්නම් ඒ සියල්ල විකිණීමට පෙර කොටස්වලට කඩා දැමිය යුතුය.</li><li>විකුණනු ලබන භාණ්ඩ වල ඇති ජනරජ ලාංචනය මණ්ඩලයේ සාමාජිකයෙකු ඉදිරියේදී මකා දැමිය යුතුය.තවද , එම සාමාජිකයා ඒ පිළිබඳ සහතිකයක් මණ්ඩලයේ වාර්තා සටහනට ඇමිණිය යුතුය.</li></ol>'); 
			a.document.write('විකුණන ලද හෝ විනාශ කරන ලද හෝ වර්ග ඉංජිනේරු දෙපාර්තුමේන්තුව වෙත ලද හෝ භාණ්ඩ සියල්ල දෙපාර්තුමේන්තුවේ බඩු ගබඩා විස්තර වාර්තාවන් කපා හරිනු ලැබේ.<br><br>'); 
			a.document.write('<p style="float:right;">.......................................................<br>දෙපාර්තුමේන්තු ප්‍රධානියා</p><br><br><br><br>'); 
			a.document.write('<p>දිනය  20........................ මස........................දින  දීය.</p><br><br><br>');
			a.document.write('<hr>'); 
			a.document.write('.............................................................................................ඉදිරියේදී ඉහතින් සඳහන් වූණු භාණ්ඩ අතරින් S අක්ෂරය ලකුණු කෙරුනු භාණ්ඩ විකුණූ බවත්, D අක්ෂරය ලකුණු කෙරුණු භාණ්ඩ විනාශ කළ බවත් , T අක්ෂරය ලකුණු කෙරුණු භාණ්ඩ වරාය ඉංජිනේරු දෙපාර්තුමේන්තුවට යැවූ බවත්, ඒ හැම අවස්ථාවක දීම එම භාණ්ඩයන්හි තිබුනු ජනරජ ලාංචනය මකා දැමූ බවත් මෙයින් සහතික කරමි.'); 
			a.document.write('<p style="float:right;">(අත්සන් කළේ) :...................................................<br>පරීක්ෂක මණ්ඩලය සාමාජික<br></p><br><br>'); 
			a.document.write('දිනය  20........................ මස........................දින  දීය.<br><br>'); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
		
		</script>
    </body>
</html>
<?php } ?> 