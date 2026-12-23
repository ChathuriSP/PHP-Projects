<?php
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
                            <div class="sb-sidenav-menu-heading">Interface</div>
							    <a class="nav-link " href="myletters.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                                My Letters
                                  
                            </a>

                             <?php 
                            if($Roleid==7){ ?>
							<a class="nav-link " href="managedepartments.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                               Manage Departments
							   </a>
                             <a class="nav-link " href="managesubjects.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                               Manage Subjects
                            </a>
							  <a class="nav-link " href="manageemployee.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                              Manage Employees
                                  
                            </a>
							 <?php } ?>
							  
							  <?php 
							  
							  if($Roleid==1000){?>
							  
				      <a class="nav-link " href="managedepartments.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                               Manage Departments
                       </a>
							
					 <a class="nav-link " href="managesubjects.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                               Manage Subjects
                     </a>

               		<a class="nav-link " href="manageemployee.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                              Manage Employees
                            </a>
					<a class="nav-link" href="add_email.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope-open"></i></div>
                               Manage Emails
                            </a>
                
                    <a class="nav-link" href="division_letters.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
                                Letters
                            </a>
 								<?php } ?>
								<?php 
							  
								 if($Roleid==1){?>
					
					<a class="nav-link" href="all_letters.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope-open"></i></div>
                               All Emails
                            </a>
							  <?php } ?>
								 <?php
							  
$sql2 = "SELECT * from tblpermission where perRoleId=:Roleid and NIC=:eid";
$query2 = $dbh -> prepare($sql2);
$query2->bindParam(':Roleid',$Roleid,PDO::PARAM_STR);
$query2->bindParam(':eid',$eid,PDO::PARAM_STR);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);   
          
if($query2->rowCount() > 0)
{
        foreach($results2 as $result2)
        { 
          $userPer=$result2->perId;
          $perModule=$result2->perModule;

			if($perModule==9 && $userPer==1 ){
                    echo'<a class="nav-link" href="add_email.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope-open"></i></div>
                                Email Management
                            </a>';
             }
            else if($perModule==9 && $userPer==2 ){
            
            echo'<a class="nav-link" href="division_letter.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
                                Letters
                            </a>';
             }
       }
}
							     ?>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer" style="padding-left:10px;">
                        <div class="small">Logged in as:</div>
                        <?php  echo $Emp_Name;?>
                    </div>
                </nav>