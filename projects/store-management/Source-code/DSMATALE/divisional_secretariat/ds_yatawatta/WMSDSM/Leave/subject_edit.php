<?php 
include('includes/config.php');
include('includes/connectiondb.php');

$did=intval($_GET['subid']);



$sql = "SELECT * from tblsubject WHERE id=:did";
$query = $dbh -> prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{

 
    $rowsub=$result->dep_id;
    

    
$de=mysqli_query($conn,"select *from tbldepartments where id='$rowsub'");
    $rowdep=mysqli_fetch_array($de);
 $depCODE=$rowdep['DepartmentCode'];
?>   
 <form id="example-form" method="post" name="addemp" action="managedepartments.php?subid=<?php echo $did; ?>">

<div class="modal-header">
                <h5 class="modal-title">Edit Empolyee Subject</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                
                                            
                                            <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">Department Name</label>
                                                         <select id="department" name="department" placeholder="Department" class="form-control" required="" readonly>
                                                            
                                                            <?php
                                                                $dep_id=$result->dep_id;
                                                            $queryde=mysqli_query($conn,"select * from tbldepartments where id='$dep_id'");
                                                            while($fech_rowde=mysqli_fetch_array($queryde)){
                                                                echo'<option value="'.$fech_rowde['id'].'">'.$fech_rowde['DepartmentName'].'</option>';
                                                            }
                                                            ?>
                                                 
                                                    </select>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                            <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="subname">Subject Name</label>
                                                        <input class="form-control" id="subname" type="text"  class="validate" autocomplete="off" name="subname" value="<?php echo htmlentities($result->sub_name);?>"  required readonly/>
                                                    </div>
                                                </div>
                                               
                                            </div>
                
                                              <div class="form-row">
                                               <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="emp">Subject Employee</label>
                                                         <select id="emp" name="emp" placeholder="Employee" class="form-control" required="">
                                                         <?php
                                                            $emp=$result->emp_no;
                                                            $query2e=mysqli_query($conn,"select * from tblemployees where EmpId='$emp'");
                                                            while($fech_row2e=mysqli_fetch_array($query2e)){
                                                                if($fech_row2e[id]!=1){
                                                                echo'<option value="'.$fech_row2e['EmpId'].'">'.$fech_row2e['FirstName'].'</option>';
                                                                }
                                                            }                     
                                                        ?>
                                                             <?php
                                                            $query2=mysqli_query($conn,"select * from tblemployees where Department='$depCODE'");
                                                            while($fech_row2=mysqli_fetch_array($query2)){
                                                                if($fech_row2[id]!=1){
                                                                echo'<option value="'.$fech_row2['EmpId'].'">'.$fech_row2['FirstName'].'</option>';
                                                                }
                                                            }                     
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                             
                                           
                                  
                                  
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                 <button type="submit" name="update" id="update" class="btn btn-primary">UPDATE EMP</button>
            </div>
</form>
<?php }} ?>