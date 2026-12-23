<?php
    $key=$_GET['nic'];
include('includes/connectiondb.php');

mysqli_set_charset($con,"utf8");
$queryvi=mysqli_query($con,"select * from vms_visitor where nic='$key'");
$fech_rowvi=mysqli_fetch_array($queryvi);
$query=mysqli_query($con,"select * from vms_meet where nic='$key' order by id DESC");
$rowcount=mysqli_num_rows($query);
$fech_row=mysqli_fetch_array($query);
if($rowcount>0){
                                    echo'<div class="row form-group">
                                                <div class="col col-md-1">
                                                    <label for="text-input" class="small mb-1"> Visitor Name</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="fullname" name="fullname" placeholder="Full Name" class="form-control" readonly value="'.$fech_rowvi['FullName'].'" tabindex="3">
                                                    
                                                </div>
                                                 <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Mobile Number</label>
                                                </div>
                                                <div class="col-12 col-md-2">
                                                    <input type="text" id="mobilenumber" name="mobilenumber" placeholder="Mobile Number" class="form-control" readonly value="'.$fech_rowvi['MobileNumber'].'">
                                                    
                                                </div>
                                                 <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">GN Division</label>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <input type="text" id="gsdivision" name="gsdivision" placeholder="Gramaniladhari division" class="form-control" readonly value="'.$fech_rowvi['gs_division'].'">
                                                    
                                                </div>
                                            </div> 
                                           
                                           <div class="row form-group">
                                                <div class="col col-md-1">
                                                    <label for="gs-input" class="small mb-1">Institute</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <input type="text" id="institute" name="institute" placeholder="Institute" class="form-control" readonly value="'.$fech_rowvi['Institute'].'">
                                                    
                                                </div>
                                               <div class="col col-md-1">
                                                    <label for="textarea-input" class="small mb-1">Address</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <textarea name="address" id="address" rows="1" placeholder="Enter Visitor Address..." class="form-control" readonly>'.$fech_rowvi['Address'].'</textarea>
                                                </div>
                                            </div>
                                           
                                       
                                             
                                            
                                            
                                                <div class="row form-group">
                                                <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Reason To Meet</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <input type="text" list="reasontomeet" name="reasontomeet" class="form-control" readonly value="'.$fech_row['ReasontoMeet'].'"/>
                                                  
                                                    
                                                </div>
                                                    <div class="col col-md-1">
                                                    <label for="password-input" class="small mb-1">Department</label>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    
                                                     <select id="department" name="department" placeholder="Department" class="form-control" required="" onchange="seachSubFun(this.value)" readonly>
                                                          <option value="'.$fech_row['dep_id'].'"> '.$fech_row['dep_id'].'</option>
                                                       
                                                    </select>
                                                    
                                                </div>
                                            </div>
                                             <div class="row form-group">
                                               
                                                  <div id="SUBJECTS" class="col-12 col-md-6">
                                                      <div class="row form-group">
                                                  <div class="col col-md-2">
                                                    <label for="password-input" class="small mb-1">Whom to Meet</label>
                                                </div>
                                                <div class="col-12 col-md-10">
                                                    <select id="whomtomeet" name="whomtomeet" placeholder="Whom to Meet" class="form-control" readonly>
                                                        <option value="'.$fech_row['sub_id'].'"> '.$fech_row['sub_id'].'</option>
                                                       
                                                    </select>
                                                    
                                                </div>
                                                    </div>
                                            </div>
                                                 </div>';
}
else{
     echo'<p>Check National ID Card Number Again</p>';
}

   // echo json_encode($array);

?>
