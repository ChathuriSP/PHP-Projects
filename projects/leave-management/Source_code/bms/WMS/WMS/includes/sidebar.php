<?php
//session_start();

$eid=$_SESSION['alogin'];
//$admin=$_SESSION['admin'];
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
                            
                            <?php
 //To all except Principal                           
                             if($Roleid!=1){
                                 ?>
                              <a class="nav-link " href="manageleave.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-digital-tachograph"></i></div>
                                My Leave
                            </a>   
                            <?php
                             }
 //Principal                         
                             if($Roleid==1){
                       
                  echo ' <a class="nav-link " href="employee_details.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Employee Details
                                  
                            </a>
                           ';
						   
                   echo'<a class="nav-link " href="inventory.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></i></div>
                                Inventory Book
                                  
                            </a>';
							 echo'<a class="nav-link" href="inventory_details.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                                Inventory Details
                            </a>';						   
                            }
							
                            
                       
                            ?>
                            
 <?php
 //Leave Management System Operator
                   
                         if($Roleid==11){
//                        echo'<a class="nav-link " href="leaves.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-legal"></i></div>
//                                Leave Management
//                                  
//                            </a>';
                           
                   } ?>
				   
 <?php
 //Store Management System Operator
                   
                         if($Roleid==10){
//                    echo'<a class="nav-link" href="orders.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
//                                Orders
//                            </a>';
//						 echo'<a class="nav-link" href="managestores.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
//                                Store Management
//                            </a>';

                           
                   } 
                            
   
 //Admin                           
                            if($Roleid==1000){
                                
                  echo ' <a class="nav-link " href="leaves_Approval.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Leave Approval
                                  
                            </a>
                           ';
           

           
                echo ' <a class="nav-link " href="manageemployee.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                               Employees
                                  
                            </a>
                           ';
						   
						    echo ' <a class="nav-link " href="employee_details.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Employee Details
                                  
                            </a>
                           ';
                
              echo '  <a class="nav-link" href="leaves.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-diagnoses"></i></div>
                                Leave Managment
                                
                            </a>';
                
                    
                    echo'<a class="nav-link " href="inventory.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                                Inventory Book
                                  
                            </a>';
                    
                    echo'<a class="nav-link" href="inventory_details.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                                Inventory Details
                            </a>';
                
                            }
                            else{
                            
$sql2 = "SELECT perId,perModule from tblpermission where perRoleId=:Roleid and NIC=:eid";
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
//Leave Approval            
             if($perModule==7 && $userPer==1){
                 // echo ' <a class="nav-link " href="leaves_Approval.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
//                                Leave Approval
//                                  
//                            </a>
//                           ';
						   
             }
//Leave Management System Operator
            else if($perModule==7 && $userPer==3 ){
              //echo '  <a class="nav-link" href="leaves.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-diagnoses"></i></div>
//                                Leave Managment
//                                
//                            </a>';
            }
 //Store Items Request           
              else if($perModule==8 && $userPer==2 ){
                    //echo'<a class="nav-link" href="orders.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
//                                Orders
//                            </a>';
                
             } 
 //Store Management System Operator
            else if($perModule==8 && $userPer==1 ){
			                   // echo'<a class="nav-link" href="orders.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
//                                Orders
//                            </a>';
//
//            
//						 echo'<a class="nav-link" href="managestores.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
//                                Store Management
//                            </a>';
            
                
             }
        
       }
}
   
                                        
                            }
     ?>
              
  
                            
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <?php echo $Emp_Name;?>
                    </div>
                </nav>