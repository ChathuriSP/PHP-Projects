<?php
    $key=$_GET['dep_id'];
include('includes/connectiondb.php');
mysqli_set_charset($con,"utf8");
$query=mysqli_query($con,"select * from tblsubject where dep_id='$key'");
$rowcount=mysqli_num_rows($query);

if($rowcount>0){
    echo' <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="password-input" class=" form-control-label">Whom to Meet</label>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <select id="whomtomeet" name="whomtomeet" placeholder="Whom to Meet" class="form-control">
                                                    <option value=""> Whom to Meet</option>';
                                                        
                                                    while($fech_row=mysqli_fetch_array($query)){
                                                        echo'<option value="'.$fech_row['sub_id'].'">'.$fech_row['sub_name'].'</option>';
                                                    }
                                                        
                                                        
                                                   echo' </select>
                                                    
                                                </div>
                                            </div>';
}
else{
                echo'<div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="password-input" class=" form-control-label">Whom to Meet</label>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <select id="whomtomeet" name="whomtomeet" placeholder="Whom to Meet" class="form-control">
                                                       <option value="0"> Whom to Meet</option>';
                                                          
                                                            $query=mysqli_query($con,"select * from tblsubject");
                                                            while($fech_row=mysqli_fetch_array($query)){
                                                                echo'<option value="'.$fech_row['sub_id'].'">'.$fech_row['sub_name'].'</option>';
                                                            }
                                                        
                                                     echo'</select>
                                                    
                                                </div>
                                            </div>';
}
   // echo json_encode($array);

?>
