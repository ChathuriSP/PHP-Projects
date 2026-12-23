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
                            <a class="nav-link" href="../dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
                            
                            <?php
                            
                             if($Roleid!=1){
                                 ?>
                              <a class="nav-link " href="manageleave.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-digital-tachograph"></i></div>
                                My Leave
                            </a>   
                            <?php
                             }
                            
                             if(($Roleid>1 && $Roleid<=5) || $Roleid==11|| $Roleid==12){
                       
//                                echo'<a class="nav-link " href="supervicersign.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-american-sign-language-interpreting"></i></div>
//                                Supervicer Sign
//                                  
//                            </a>';
//                                 echo'<a class="nav-link" href="acting.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-american-sign-language-interpreting"></i></div>
//                                Acting Sign
//                                  
//                            </a>';
                            }
                             if($Roleid>5 && ($Roleid!=11 || $Roleid==12)){
                               //echo'<a class="nav-link" href="acting.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-american-sign-language-interpreting"></i></div>
//                                Acting Sign
//                                  
//                            </a>';
                            }     
                            
                       
                            ?>
                            <!-- <a class="nav-link " href="../manage_visitors.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-smile"></i></div>
                                Visitors
                                  
                            </a>-->
                            <?php 
                            //if($Roleid!=13){ ?>
                            <!--<a class="nav-link " href="../Postal/myletters.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                                My Letters
                                  
                            </a>
                            <a class="nav-link " href="../Files/managefiles.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-folder-open"></i></div>
                                My Files
                                  
                            </a>
                             <a class="nav-link " href="../Inventory/rep_e_employee_inv_details.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                                 Inventory &amp; repairs
                                  
                            </a>-->
                          <?php //} ?> 
                            
 <?php
                    
                         if($Roleid==11){
                        //echo'<a class="nav-link " href="../Store/orders_for_approval.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-legal"></i></div>
//                                Orders for Approval
//                                  
//                            </a>';
                           
//                            echo'<a class="nav-link " href="../Inventory/rep_e_employee_inv_details.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-legal"></i></div>
//                               Inventory
//                                  
//                            </a>';
                   } 
                            
                            if($Roleid==8){
                    
                          // echo'<a class="nav-link " href="../Inventory/inv_index.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-folder"></i></div>
//                               Inventory Management
//                                  
//                            </a>';
//                                  echo'<a class="nav-link " href="../Inventory/rep_index.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-tools"></i></div>
//                                Repair Management
//                                  
//                            </a>';
                   }   
                            
                            if($Roleid==1000){
                                
                  //echo ' <a class="nav-link " href="leave_for_approval.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
//                                Leave Approval
//                                  
//                            </a>
//                           ';
           
                 //echo ' <a class="nav-link " href="managedepartments.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
//                               Departments
//                                  
//                            </a>
//                           ';
           
                echo ' <a class="nav-link " href="../WMS/Leave/manageemployee.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                               Employees
                                  
                            </a>
                           ';
                
              echo '  <a class="nav-link" href="leaves.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-diagnoses"></i></div>
                                Leave Managment
                                
                            </a>';
                
                   
                 // echo'<a class="nav-link" href="../Postal/postal_management.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-envelope-open"></i></div>
//                                Postal Management
//                            </a>';
                
                    //echo' <a class="nav-link" href="../Postal/division_letters.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-telegram"></i></div>
//                                Letters
//                            </a>';
//                     echo' <a class="nav-link " href="../Postal/myletters.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
//                                My Letters
//                                  
//                            </a>';
                    
                    
                    
//                    echo'<a class="nav-link " href="../Store/orders_for_approval.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-legal"></i></div>
//                                Orders for Approval
//                                  
//                            </a>';
//                    echo'<a class="nav-link" href="../Store/orders.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
//                                Orders
//                            </a>';
//                    echo'<a class="nav-link" href="../Store/index.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
//                                Store Management
//                            </a>';
//                                
//                                echo'   <a class="nav-link " href="../Inventory/rep_e_employee_inv_details.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
//                                Inventory Items
//                                  
//                            </a>
//                            <a class="nav-link " href="../Inventory/">
//                                <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
//                                Repairs
//                                  
//                            </a>
//                            ';
//                    echo'<a class="nav-link " href="../Inventory/inv_index.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-legal"></i></div>
//                               Inventory Management
//                                  
//                            </a>';
                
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
            
             if($perModule==7 && $userPer==1){
//                  echo ' <a class="nav-link " href="leave_for_approval.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
//                                Leave Approval
//                                  
//                            </a>
//                           ';
             }
            else if($perModule==7 && $userPer==3 ){
//                 echo ' <a class="nav-link " href="managedepartments.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
//                               Departments
//                                  
//                            </a>
//                           ';
//           echo ' <a class="nav-link " href="manageemployee.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
//                               Employees
//                                  
//                            </a>
//                           ';
//                
//                echo '  <a class="nav-link" href="leaves.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-diagnoses"></i></div>
//                                Leave Managment
//                                
//                            </a>';
            }
            
              else if($perModule==9 && $userPer==1 ){
//                    echo'<a class="nav-link" href="../Postal/postal_management.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-envelope-open"></i></div>
//                                Postal Management
//                            </a>';
//                
//             }
//            else if($perModule==9 && $userPer==2 ){
//            
//            echo'<a class="nav-link" href="../Postal/division_letters.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
//                                Letters
//                            </a>';
//            
                
             } 
            else if($perModule==8 && $userPer==1 ){
            
//            echo'<a class="nav-link" href="../Store/index.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
//                                Store Management
//                            </a>';
//            
//                
//             }
//            else if($perModule==8 && $userPer==2 ){
//            
//            echo'<a class="nav-link" href="../Store/orders.php">
//                                <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
//                                Orders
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