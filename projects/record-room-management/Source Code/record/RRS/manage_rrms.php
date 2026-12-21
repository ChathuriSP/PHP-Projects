<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');

if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_GET['del']))
{
$tbl_record_id=$_GET['del'];
$sql = "delete from  tbl_record  WHERE tbl_record_id=:tbl_record_id";
$query = $dbh->prepare($sql);
$query -> bindParam(':tbl_record_id',$tbl_record_id, PDO::PARAM_STR);
$query -> execute();
$msg="Record Deleted Successfully";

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
        <title>Pallepola Divisional Secretariate</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
       <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>-->
	   		       <script src="js/all.min.js" crossorigin="anonymous"></script>
				   <script src="js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
				   <script src="js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
				   
				   
		    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

		    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">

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
padding-bottom: 0.5rem!important;
    
    padding-top: 0.5rem!important;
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
                        <h3 class="mt-4"><i>Record Room Management System</i></h3><br>
						<a href="manage_rrms_admin.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color:#3498db; color:#FFFFFF;">Admin</a>
						<a href="manage_rrms_accounts.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color:#e74c3c; color:#FFFFFF;">Accounts</a>
						<a href="manage_rrms_planning.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color:#F5C227; color:#FFFFFF;">Planning</a>
						<a href="manage_rrms_land.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color: #008C00; color:#FFFFFF;">Land</a>
						<a href="manage_rrms_samurdhi.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color: #D20069; color:#FFFFFF;">Samurdhi</a>
						<a href="manage_rrms_social.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color:#5B27F5; color:#FFFFFF;">Social Development</a>
						<a href="manage_rrms_it.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color:#D327F5; color:#FFFFFF;">IT & Media</a>
						<a href="manage_rrms_nic.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color:#F58427; color:#FFFFFF;">NIC</a>
						<a href="manage_rrms_registrar.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color:#59595E; color:#FFFFFF;">Registrar</a>
						<a href="manage_rrms_field.php" class="btn btn-sm active" role="button" aria-pressed="true" style="background-color: #920311; color:#FFFFFF;">Field</a>
						
						
						
						
						
						
						
						
						
									<div class="row" >

                            <div class=" col-lg-12">

                                    <div class="card-body" >	
										
										
			<!--table start-->							
			                        <div class="card mb-4" style="background-color: #FFFFBB;">
                            <div class="card-header"><i class="fas fa-table mr-1"></i>Record Room Management System</div>
							
			
						                            <div class="card-body">
                                <div class="table-responsive">

								   <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                      <thead>

										<tr class="table-active">
                                            <th>No.</th>
                                            <th>Archive No.</th>
                                            <th width="15%">Section</th>
                                            <th>File No.</th>
											<th>Shelf No.</th>
											<th width="20%">File Name</th>
											
											<!--<th>පිටු ගණන</th>-->
											<th>Time Duration</th>
											<th>Date for destruction</th>
											<th>Destroyed or Not</th>
											<th>Other</th>
											<th width="30px"></th>
                                        </tr>
                                    </thead>
									<tbody>
<?php $sql = "SELECT * from tbl_record ORDER BY tbl_record_id DESC";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{         
$deptID=$result->section;        
$sql3 = "SELECT * from tbldepartments where id=:deptID";
$query3 = $dbh -> prepare($sql3);
$query3->bindParam(':deptID',$deptID,PDO::PARAM_STR);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
foreach($results3 as $result3)
{
$section1 = $result3->DepartmentName;
}

      ?>  
 <tr>
                                            <td> <?php echo htmlentities($cnt);?></td>
                                            <td><?php echo htmlentities($result->record_room_no);?></td>
								        	<td><?php echo $section1;?></td>
											<td><?php echo htmlentities($result->file_no);?></td>
											<td><?php echo htmlentities($result->shelf_no);?></td>
											<td><?php echo htmlentities($result->file_name);?></td>
											
<!--											<td><?php //echo htmlentities($result->no_pages);?></td>
-->											<td><?php echo htmlentities($result->duration);?></td>
											<td><?php echo htmlentities($result->date_destroy);?></td>
											<td>
											<?php if($result->destroyed==1)
                                            {?>
                                                <a href="#" class="badge bg-warning text-dark">Yes (ඇත) </a>
                                                    <?php } else if($result->destroyed==2) { ?><a href="#" class="badge btn-dark">No (නැත)</a>
                                            <?php } ?> 
											
											
											
											
											
											
											<?php //echo htmlentities($result->destroyed);?></td>
											<td><?php echo htmlentities($result->other);?></td>
                                            
											
                                            <td><a href="editrecord.php?tbl_record_id=<?php echo htmlentities($result->tbl_record_id);?>"><img src="images/edit.png" style="height:75%; width:75%;"/></a>
											<a href="manage_rrms.php?del=<?php echo htmlentities($result->tbl_record_id);?>" onClick="return confirm('Do you want to delete?');"> <img src="images/delete.png" style="height:75%; width:75%;"/></a>
											<!--<a href="managecategories.php?del=<?php //echo htmlentities($result->category_id);?>" onClick="return confirm('Do you want to delete');"> <i class="material-icons">delete_forever</i></a>-->
											
											</td>
                                        </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
                                </table>

                                    </div>
                                </div>
						
						
						
						
						</div></div>
						
						
<!---->						
		
                       
                              
                        </div>
                    </div></div>
                </main>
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
<?php //} ?>