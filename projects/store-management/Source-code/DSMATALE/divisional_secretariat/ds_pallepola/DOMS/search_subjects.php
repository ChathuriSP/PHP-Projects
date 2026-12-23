<?php
    $key=$_GET['dep_id'];
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
$querydep=mysqli_query($conn,"select * from tbldepartments where id='$key'");
$fech_rowdep=mysqli_fetch_array($querydep);
    

$query=mysqli_query($conn,"select * from tblemployees where Department='".$fech_rowdep['DepartmentCode']."'");
$rowcount=mysqli_num_rows($query);

if($rowcount>0){
    echo'
                                                  <div class="form-group">
                                                        <label class="small mb-1" for="emp">Subject Employee</label>
                                                         <select id="emp" name="emp" placeholder="Employee" class="form-control" required="">';
                                                        
                                                    while($fech_row=mysqli_fetch_array($query)){
                                                        echo'<option value="'.$fech_row['EmpId'].'">'.$fech_row['FirstName'].'</option>';
                                                    }
                                                        
                                                        
                                                   echo' </select>
                                                    
                                                </div>
                                            ';
}
 // echo json_encode($array);

?>
