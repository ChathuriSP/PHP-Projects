<?php 
include('includes/config.php');
include('includes/connectiondb.php');
$did=intval($_GET['lid']);
$sql = "SELECT * from tblleaves where id=:did";
$query = $dbh -> prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{
    $chk='';$leaveDays=0;
    
    $dates=$result->leave_days;
    
    if(strpos($dates,".") !== false){
    $leaveDays=(float)$dates-0.5;
        $chk='checked';
    }
    else{
        $leaveDays=$dates;
            $chk='';
    }
                                 $empNIC=$result->NIC;
                         $query2e=mysqli_query($conn,"select * from tblemployees where NIC='$empNIC'"); 
                        $fech_rowd2e=mysqli_fetch_array($query2e);
    
    
      $eidemp=$fech_rowd2e['supervise'];
    $EmpDep='';$EmpName='';
$sqlemp = "SELECT FirstName,EmpId,Department from  tblemployees where EmpId=:eidemp";
$queryemp = $dbh -> prepare($sqlemp);
$queryemp->bindParam(':eidemp',$eidemp,PDO::PARAM_STR);
$queryemp->execute();
$resultsemp=$queryemp->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryemp->rowCount() > 0)
{
foreach($resultsemp as $resultemp)
{               
            $EmpName=$resultemp->FirstName;
            $EmpID=$resultemp->EmpId;
            $EmpDep=$resultemp->Department;
                               
}}
?>   
 <form id="example-form" method="post" name="addemp" action="manageleave.php?lid=<?php echo $did; ?>">

<div class="modal-header">
                <h5 class="modal-title">Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                

                          
                                              <div class="form-row">
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="fromdate">අධීත්ෂණ නිලධාරී</label>
<!--                                                        <input class="form-control" type="text"  name="supervice" value="<?php //echo htmlentities($result->supervise);?>"  hidden />-->
                                                        
                                                        <input class="form-control" type="text"  name="superviceName" value="<?php  echo $fech_rowd2e['supervise'];?>" hidden="hidden" />
                                                        
                                                        <input class="form-control" type="text"  name="superviceName" value="<?php echo $EmpName;?>" readonly />
                                                    </div>
                                                </div>
                                                   <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">වැඩ බලන නිලධාරී</label>
                                                      
                                                    <select  class="form-control" id="acting" name="acting" autocomplete="off" >
                                                                                                      
                                                        <?php 
    
                                                         $acting=$result->acting_empID;  
    
                                                    $queryAC=mysqli_query($conn,"select * from tblemployees where EmpId='$acting'"); 
                                                    $fech_rowdAC=mysqli_fetch_array($queryAC);
                                                    $ACNAME=$fech_rowdAC['FirstName'];
   
    ?>
                                                        
                                                         <option value="<?php echo htmlentities($result->acting_empID);?>"><?php echo $ACNAME;?></option>
                                                        
                                                        <?php $sqlsu = "SELECT * from tblemployees WHERE roleId>5 and Department=:EmpDep";
    
                                                        $querysu = $dbh -> prepare($sqlsu);
                                                        $querysu->bindParam(':EmpDep',$EmpDep,PDO::PARAM_STR);
                                                        $querysu->execute();
                                                        $resultssu=$querysu->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($querysu->rowCount() > 0)
                                                        {
                                                        foreach($resultssu as $resultsu)
                                                        {  
                                                        if(($resultsu->id)!=1){?>                                            
                                                        <option value="<?php echo htmlentities($resultsu->EmpId);?>"><?php echo htmlentities($resultsu->FirstName);?></option>
                                                            <?php }}} ?>
                                                        </select>
                                                    </div>
                                                </div> 
                                                
                                            </div>
                                          
                                                 <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="role">නිවාඩු අනුමත කරන නිලධාරී</label>
                                                       <?php 
    
                                                         $approve=$result->approve_officer;  
   
                                                    $queryApp=mysqli_query($conn,"select * from tblemployees where EmpId='$approve'"); 
                                                    $fech_rowdApp=mysqli_fetch_array($queryApp);
                                                    $AppNAME=$fech_rowdApp['FirstName'];
   
    ?>
                                                    <select  class="form-control" id="app_officer" name="app_officer" autocomplete="off" >
                                                        <option value="<?php echo htmlentities($result->approve_officer);?>"><?php echo $AppNAME;?></option>
                                                        <option value="0">Leave Approve Officer</option>
                                                        <?php $sqlapr = "SELECT * from tblemployees WHERE roleId<5";
                                                        $queryapr = $dbh -> prepare($sqlapr);
                                                        $queryapr->execute();
                                                        $resultsapr=$queryapr->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($queryapr->rowCount() > 0)
                                                        {
                                                        foreach($resultsapr as $resultapr)
                                                        {  
                                                        ?>                                            
                                                        <option value="<?php echo htmlentities($resultapr->EmpId);?>"><?php echo htmlentities($resultapr->FirstName);?></option>
                                                            <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div> 
                                            </div>
              
                                            <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group"><label class="small mb-1" for="inputFirstName">නිවාඩුව</label>
                                                        <select class="form-control" name="leavetype" autocomplete="off">
                                                <option value="<?php echo htmlentities($result->LeaveType);?>"><?php echo htmlentities($result->LeaveType);?></option>
                                                            
                                                <?php 
                                                $sqll = "SELECT  LeaveType from tblleavetype";
                                                $queryl = $dbh -> prepare($sqll);
                                                $queryl->execute();
                                                $resultls=$queryl->fetchAll(PDO::FETCH_OBJ);
                                                $cnt=1;
                                                if($queryl->rowCount() > 0)
                                                {
                                                foreach($resultls as $resultl)
                                                {   ?>                                            
                                                <option value="<?php echo htmlentities($resultl->LeaveType);?>"><?php echo htmlentities($resultl->LeaveType);?></option>
                                                <?php }} ?>
                                                </select>
                                                    </div>




                  
                                                </div>
                                               
                                            </div>
                                           
                                            <div class="form-row">
                                                      <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="numdays">නිවාඩු ඉල්ලා සිටින දින ගණන&nbsp;&nbsp;<input class="col-md-3 " type="number"  name="numdays"  value="<?php echo $leaveDays; ?>" /></label>
<!--                                                        <input class="form-control col-md-4" type="number"  name="numdays"  />-->
                                                    </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="fromdate">Half Day&nbsp;&nbsp; <input  type="checkbox"  name="halfday" value="0.5" <?php echo $chk; ?> /> </label>
<!--                                                        <input class="form-control" type="checkbox"  name="halfday" value="0.5" />Half Day-->
                                                    </div>
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                      <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="fromdate">නිවාඩු පටන් ගන්නා දිනය</label>
                                                        <input class="form-control" type="date"  name="fromdate" class="masked" type="text" data-inputmask="'alias': 'date'" value="<?php echo htmlentities($result->FromDate);?>" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="todate">නැවත සේවටය පැමිණෙන දිනය</label>
                                                        <input class="form-control" type="date"  name="todate" class="masked" type="text" data-inputmask="'alias': 'date'"  value="<?php echo htmlentities($result->ToDate);?>" required/>
                                                    </div>
                                                </div>
                                                </div>
                                                <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="birthdate">නිවාඩු ඉල්ලීමට හේතුව</label>
                                                        <textarea id="textarea1" name="description"class="form-control" length="500" required><?php echo htmlentities($result->Description);?></textarea>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                           
                                        
                                  
                                  
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                 <button type="submit" name="EDIT" id="EDIT" class="btn btn-primary">UPDATE LEAVE</button>
            </div>
</form>
<?php }} ?>