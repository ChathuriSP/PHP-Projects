<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
$msg="";
$error="";
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_GET['del']))
{
$mid=$_GET['del'];
$sql = "delete from  tbl_reg_member  WHERE mid=:mid";
$query = $dbh->prepare($sql);
$query -> bindParam(':mid',$mid, PDO::PARAM_STR);
$query -> execute();
$msg="Record Deleted Successfully";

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
        <title>App - BR</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		<link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>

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
	.btnpopup{padding-top: 8px;
    padding-right: 8px;}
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
                        <h4 class="mt-4">Manage Business Registration (Individual)<a href="managebr.php" class="btn btn-danger btn-sm active" role="button" aria-pressed="true" style="float:right;" >Back</a></h4><br>
						<a href="managebr_firm.php" class="btn btn-warning btn-sm active" role="button" aria-pressed="true" style="color:#FFFFFF;">Firm</a>

				<div class="row">

                            <div class=" col-lg-12">

                                    <div class="card-body">
										<?php if($error){?>
										<div class="errorWrap btn-sm btn btn-danger"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                						else if($msg){?>
										<div class="succWrap btn-sm btn btn-success"><strong>SUCCESS </strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<div class=" card mb-4">
  
                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>අනු.අං.</th>
											
											<th>සහතික පත්‍රයේ අංකය(No. of Certificate) :</th>
                                            <th>ජා.හැ.අං.(NIC)</th>
											<th>ව්‍යාපාර නාමය (The Business Name) :</th>
                                            <th>ව්‍යාපාරයේ සාමාන්‍ය ස්වභාවය(The General Nature of the Business )</th>
											<th>පුද්ගලයා දැනට පාවිච්චි කරන සම්පූර්ණ නාමය (The present Name of the individual)</th>
                                            <th>වසම(GN Division)</th>
											<th>ලියාපදිංචි කළ දිනය (Date of registration)</th>
											<th>ක්‍රියාකාරී තත්වය(Active/Inactive)</th>
                                            <th></th>
                                        </tr>
                                    </thead>
									<tbody>
<?php $sql = "SELECT * from tbl_reg_member where b_type = '2' ORDER BY date DESC;";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>  
 <tr>
                                <td> <?php echo htmlentities($cnt);?></td>
                                <td><?php echo htmlentities($result->no_certificate);?></td>
								<td><?php echo htmlentities($result->nic);?></td>
                                <td><?php echo htmlentities($result->b_name);?></td>
								<td><?php echo htmlentities($result->b_nature);?></td>
								<td><?php echo htmlentities($result->name);?></td>
								<td><?php echo htmlentities($result->gn_division);?></td>
								<td><?php echo htmlentities($result->submit_date);?></td>
								<td align="center">
								<?php if($result->activation==0)
                                            {?>
                                                <a href="editbr.php?mid=<?php echo htmlentities($result->mid);?>" onClick="return confirm('Are you sure you want active this Account? then set the field Activation');"  class="badge badge-danger">Inactive </a>
                                                    <?php } else {?><a href="editbr.php?mid=<?php echo htmlentities($result->mid);?>" onClick="return confirm('Are you sure you want Inactive this Account? then set the field Activation');" class="badge badge-primary">Active</a>
                                            <?php } ?> 
											<a href="brdetails.php?mid=<?php echo htmlentities($result->mid);?>" class="badge badge-success">View details</a><br>
                                             
											 <?php if($result->b_type==1)
                                            {?>
                                                <a href="#" class="badge bg-warning text-dark">Firm </a>
                                                    <?php } else if($result->b_type==2) { ?><a href="#" class="badge btn-dark">Individual</a>
                                            <?php } ?> 
						<!------------->
						
						
											 <?php if($result->b_type==1)
                                            {?>
                                                <a href="cert_firm.php?mid=<?php echo htmlentities($result->mid);?>" class="badge badge-primary">Print Certificate</a>
                                                    <?php } else if($result->b_type==2) { ?>
												<a href="cert_individual.php?mid=<?php echo htmlentities($result->mid);?>" class="badge badge-primary">Print Certificate</a>
                                            <?php } ?> 
						
						
						<!----------->					 
											 
										 
											 
											    
                                <td>
                                    <a href="editbr.php?mid=<?php echo htmlentities($result->mid);?>"><img src="images/edit2.png"/ style="width:20px;"></a>
									<a  href="managebr.php?del=<?php echo htmlentities($result->mid);?>" onClick="return confirm('Do you want to delete?');"> <img src="images/delete2.png"/></a>
                                   
     
                                </td>
                                        </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
                            </div>
                        </div>
							
                      </div></div></div>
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