<?php
//session_start();
//$admin=$_SESSION['admin'];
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
    
{           
     
                            $Emp_Name=$result->FirstName;     
                            $Emp_Id=$result->EmpId;     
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
                            <div class="sb-sidenav-menu-heading">Interface </div>
                              
                            <?php
                         
                            
                       if($Roleid==5){
                           echo ' <a class="nav-link " href="managedepartments.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                               Departments
                                  
                            </a>
                           ';
                           echo ' <a class="nav-link " href="manageemployee.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                               Employees
                                  
                            </a>
                           ';
                           
                       }
                            
                            
                if($Roleid==4 || $Roleid==5){
                        echo'<a class="nav-link " href="advance_program.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-digital-tachograph"></i></div>
                                Advance Program
                            </a>';
                           
                           echo'<a class="nav-link " href="program_done.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                              Program Diary
                                  
                            </a>';
                   } 
                      
                if($Roleid<4){
                        echo'<a class="nav-link " href="advance_program.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-digital-tachograph"></i></div>
                                Advance Program
                            </a>';
                           
                           echo'<a class="nav-link " href="program_done.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                              Program Diary
                                  
                            </a>';
                     echo'<a class="nav-link " href="signature.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-sign"></i></div>
                            signature
                                  
                            </a>';
                   } 
                            
                    
                            
                if($Roleid==1000){
                 echo ' <a class="nav-link " href="managedepartments.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                               Departments
                                  
                            </a>
                           ';
                           echo ' <a class="nav-link " href="manageemployee.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                               Employees
                                  
                            </a>
                           ';
           echo'<a class="nav-link " href="advance_program.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-digital-tachograph"></i></div>
                                Advance Program
                            </a>';
                           
                           echo'<a class="nav-link " href="program_done.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                              Program Diary
                                  
                            </a>';
                    echo'<a class="nav-link " href="signature.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                            signature
                                  
                            </a>';
                            }
     ?>
              
  
                            
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <?php echo $Emp_Name;?>
                    </div>
                </nav>