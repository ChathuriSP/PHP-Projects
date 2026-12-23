<?php
$eid=$_SESSION['alogin'];
$sql = "SELECT * from applogin ";
$query = $dbh -> prepare($sql);
//$query->bindParam(':username',$username,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;$Roleid=0;
if($query->rowCount() > 0)
{
foreach($results as $result)
{           
                            $Emp_Name=$result->username;     
                            //$Emp_Id=$result->EmpId;     
                            $Roleid=$result->roleId;     
                }} ?>
     <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
							<a class="nav-link" href="addbr.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-money-check"></i></div>
                                Add BR Details
                            </a>
							  <a class="nav-link " href="managebr.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-award"></i></div>
                                Manage BR
                                  
                            </a>
							 <!--<a class="nav-link " href="manage_cert_in.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-solid fa-certificate"></i></div>
                                Certificate Print
                                  
                            </a>-->

                            
								 
                        </div>
                    </div>
                    <div class="sb-sidenav-footer" style="padding-left:10px;">
                        <div class="small">Logged in as:</div>
                        <?php  echo $Emp_Name;?>
                    </div>
                </nav>