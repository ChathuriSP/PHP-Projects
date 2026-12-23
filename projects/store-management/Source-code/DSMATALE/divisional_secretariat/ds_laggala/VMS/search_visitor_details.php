<?php
    $key=$_GET['nic'];
include('includes/connectiondb.php');

mysqli_set_charset($con,"utf8");
$query=mysqli_query($con,"select * from vms_visitor where nic='$key'");
$rowcount=mysqli_num_rows($query);
$fech_row=mysqli_fetch_array($query);
if($rowcount>0){
                                    echo'<div class="row form-group">
                                                <div class="col col-md-1">
                                                    <label for="text-input" class="small mb-1"> Name</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="fullname" name="fullname" placeholder="Full Name" class="form-control" required="" value="'.$fech_row['FullName'].'">
                                                    
                                                </div>
                                                <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Mobile Number</label>
                                                </div>
                                                <div class="col-12 col-md-2">
                                                    <input type="text" id="mobilenumber" name="mobilenumber" placeholder="Mobile Number" class="form-control" maxlength="10" value="'.$fech_row['MobileNumber'].'">
                                                    
                                                </div>
                                                 <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">GS Division</label>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <input type="text" id="gsdivision" name="gsdivision" placeholder="Gramaniladhari division" class="form-control"  value="'.$fech_row['gs_division'].'">
                                                    
                                                </div>
                                            </div> 
                                           
                                          
                                            <div class="row form-group">
                                            <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">Institute</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <input type="text" id="institute" name="institute" placeholder="Institute" class="form-control"  value="'.$fech_row['Institute'].'">
                                                    
                                                </div>
                                                <div class="col col-md-1">
                                                    <label for="textarea-input" class="small mb-1">Address</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <textarea name="address" id="address"  rows="1" placeholder="Enter Visitor Address..." class="form-control">'.$fech_row['Address'].'</textarea>
                                                </div>
                                              </div>  
                                                 
                                            </div>';
}
else{
     echo'<div class="row form-group">
                                                <div class="col col-md-1">
                                                    <label for="text-input" class="small mb-1"> Name</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="fullname" name="fullname" placeholder="Full Name" class="form-control" required="">
                                                    
                                                </div>
                                                <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Mobile Number</label>
                                                </div>
                                                <div class="col-12 col-md-2">
                                                    <input type="text" id="mobilenumber" name="mobilenumber" placeholder="Mobile Number" class="form-control" maxlength="10" >
                                                    
                                                </div>
                                                 <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">GS Division</label>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <input type="text" id="gsdivision" name="gsdivision" placeholder="Gramaniladhari division" class="form-control"  >
                                                    
                                                </div>
                                            </div> 
                                           
                                          
                                            <div class="row form-group">
                                            <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">Institute</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <input type="text" id="institute" name="institute" placeholder="Institute" class="form-control">
                                                    
                                                </div>
                                                <div class="col col-md-1">
                                                    <label for="textarea-input" class="small mb-1">Address</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <textarea name="address" id="address"  rows="1" placeholder="Enter Visitor Address..." class="form-control"></textarea>
                                                </div>
                                              </div>  
                                                 
                                            </div>';
}

   // echo json_encode($array);

?>
