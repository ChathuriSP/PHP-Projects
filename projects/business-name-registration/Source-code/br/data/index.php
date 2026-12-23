<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
$error="";
$msg="";

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>FDOTU</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
    </head>
    <body >
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
						<div>
						<br><br>


						<form id="example-form" method="POST" action="" name="search">
                                            <div class="form-row col-md-12">
											
											<div class="col-md-6"><img src="images/search2.png">
											</div>
											<div class="col-md-6">
											 <div align="right">
											 <a href="../"class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;">BACK TO HOME</a> <br></div>
											<label for="site-search">To check your membership details, please enter your National Identity Card (NIC) number here.</label><br>
											<div class="col-md-6">
<input type="text" id="searchfield" name="searchfield" value="" class="form-control" placeholder="Search Data..." /> 
<!--<input type="Submit" name="search" value="Search"/>-->
 <input type="submit" name="submit" value="Search" class="btn btn-primary">

</div>

<!--<button type="submit" name="search" id="search" class="btn btn-sm btn-primary">Search</button></div>
--><!---search details view--->


<?php 
if(isset($_POST['submit']))
{
$search=$_POST['searchfield'];
$sql = "SELECT * from tbl_member where nic=:search";
$query = $dbh -> prepare($sql);
$query->bindParam(':search',$search,PDO::PARAM_STR);

$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;

if($query->rowCount() > 0)
{
foreach($results as $result)
{ 
$nic=$result->nic ;
if($nic>0)
{
$msg="ඔබ ඇතුලත් කරන ලද ජාතික හැඳුනුම්පත් අංකයට අදාල විස්තර පහත දැක්වේ.";
}


       
  ?>  
<div class="col-md-12"><br>
										
										<?php 
                						if($msg){?>
										<div style="color:#0000FF;"><?php echo htmlentities($msg); ?> </div><?php }?>
	
	<label class="small mb-1" for="nic"><b>ජාතික හැඳුනුම්පත් අංකය:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->nic);?><br>
	<label class="small mb-1" for="name"><b>නම:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->name);?><br>
	<label class="small mb-1" for="address"><b>ලිපිනය:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->address);?><br>
	<label class="small mb-1" for="address"><b>දුරකථන අංකය:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->phone);?><br>
	<label class="small mb-1" for="address"><b>Whatsapp දුරකථන අංකය:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->whatsapp);?><br>
	<label class="small mb-1" for="address"><b>පත්වීම් අංකය:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->appoint_no);?><br>
	<label class="small mb-1" for="address"><b>සාමාජික අංකය:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->mem_no);?><br>
	<label class="small mb-1" for="address"><b>සේවා ස්ථානය:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->workplace);?><br>
	<label class="small mb-1" for="address"><b>අමාත්‍යාංශය/දෙපාර්තමේන්තුව:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->department);?><br>
	<label class="small mb-1" for="address"><b>මධ්‍යම රජය / පළාත් සභා:</b></label>&nbsp;&nbsp;<?php echo htmlentities($result->type);?><br>
	</div></div></form>

<?php }} ?>
<?php 
$nic=$result->nic ;
if($nic==0){?>
										<div style="color:#EA0000;"><strong>ඔබ ඇතුලත් කරන ලද ජාතික හැඳුනුම්පත් අංකය සාමාජිතත්වය ලබාගෙන නොමැත.</strong> </div><?php }?>
										<?php  }?>
</div>


											</div>
											
											</form>
						</div>

                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
               <?php
    include('includes/footer.php');
    
    ?>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
		   </body>
</html>
