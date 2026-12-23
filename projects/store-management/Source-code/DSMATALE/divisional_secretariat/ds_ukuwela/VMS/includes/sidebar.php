<?php
//session_start();

$eid=$_SESSION['alogin'];
$sql = "SELECT * from tblemployees where NIC=:eid";
$query = $dbh -> prepare($sql);
$query->bindParam(':eid',$eid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;$Roleid=0;
if($query->rowCount() > 0)
{
foreach($results as $result)
    
{  ?>
<!--
<aside id="slide-out" class="side-nav white fixed">
                <div class="side-nav-wrapper">
                   <div class="sidebar-profile">
                        <div class="sidebar-profile-image">
                            <img src="assets/profile_images/<?php //echo htmlentities($result->ImgFile);  ?>" class="circle" alt="">
                        </div>
                        <div class="sidebar-profile-info">
-->
<?php           
     
                            $Emp_Name=$result->FirstName;     
                            $Emp_Id=$result->EmpId;     
                            $Roleid=$result->roleId;     
                            
                            ?>
<!--
                                <p><?php //echo htmlentities($result->FirstName." ".$result->LastName);?></p>
                                <span><?php //echo htmlentities($result->EmpId)?></span>
                                <span><?php //echo htmlentities($Roleid)?></span>
-->
            <?php }} ?>
<!--
                        </div>
                    </div>
-->
                    
     <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link" href="visitor_form.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                                Visitors
                            </a>
                            <a class="nav-link" href="manage_visitors.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Manage Visitors 
                            </a>
                            <a class="nav-link" href="reports.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-search"></i></div>
                                Search Visitors 
                            </a>
                            <a class="nav-link" href="feedback.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                                Feedback 
                            </a>
                            

              
  
                            
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <?php// echo $Emp_Name;?>
                    </div>
                </nav>