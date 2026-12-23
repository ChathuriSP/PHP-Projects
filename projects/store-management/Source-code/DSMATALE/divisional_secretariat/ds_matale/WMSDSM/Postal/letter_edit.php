<?php 
include('includes/config.php');
include('includes/connectiondb.php');
$did=intval($_GET['lid']);
$sql = "SELECT * from postal_letter_details where id=:did and (isRead=0 or isRead=2)";
$query = $dbh -> prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{

?>   
 
<form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data" action="postal_management.php?lid=<?php echo $did; ?>">
<div class="modal-header" style="background-color:#8dc0d3">
                <h5 class="modal-title"> Letter Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="background-color:#8dc0d3">
                
                                            
                                               <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="validationCustom01">ලිපියේ දිනය</label>
                                                        <input type="date" id="letter_date" name="letter_date" class="form-control" required="" value="<?php echo htmlentities($result->l_date);?>"> 
                                                        
                                                    </div>
                                                </div>  
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">ලියාපදිංචි අංකය</label>
                                                    
                                                        <input type="text" id="reg_no" name="reg_no" placeholder="ලිියාපදිංචි අංකය" class="form-control" value="<?php echo htmlentities($result->l_reg_no);?>">
                                                </div>
                                                                                             
                                            </div> 
                                            </div>
                                                   <div class="form-row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="my_no"> යොමු අංකය</label>
                                                        <input type="text" id="my_no" name="my_no"  class="form-control"placeholder="My no" value="<?php echo htmlentities($result->l_my_no);?>">
                                                    </div>
                                                </div>  
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="reg_no">ලිපිය ලැබුණු දිනය</label>
                                                    
                                                         <input type="date" id="receive_date" name="receive_date" placeholder="මා/දි/අ" class="form-control" required="" value="<?php echo htmlentities($result->l_recieve_date);?>"> 
                                                </div>
                                                                                             
                                            </div> 
                                         </div>
                                       
                                         <div class="form-row">
                                                
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="topic">ලිපියේ මාතෘකාව</label>
                                                        <input type="text" id="topic" name="topic"  class="form-control" value="<?php echo htmlentities($result->l_topic);?>">
                                                    </div>
                                                </div>
                                                
                                                
                                         </div> 
                                         <div class="form-row">
                                                
                                              <div class="col-md-12">
                                                    <div class="form-group">
                                                           <div class="form-group">
                                                        <label class="small mb-1" for="where">ලැබුනේ කාගෙන්ද?</label>
                                                        <input type="text" list="where" name="where" class="form-control" value="<?php echo htmlentities($result->l_from);?>" />
                                                        <datalist id="where">
                                                            
                                                         <?php
                                                            $queryre=mysqli_query($conn,"select * from postal_address");
                                                            while($fech_rowre=mysqli_fetch_array($queryre)){
                                                                echo'<option>'.$fech_rowre['address'].'</option>';
                                                            }                     
                                                        ?>
                                                          
                                                     </datalist>
<!--                                                        <label class="small mb-1" for="where">ලැබුනේ කාගෙන්ද?</label>-->
<!--                                                        <input type="text" id="where" name="where"  class="form-control"  value="<?php //echo htmlentities($result->l_from);?>">-->
                                                    </div>
                                                </div>  
                                                
                                             </div> 
                </div>
                                         <div class="form-row">
                                          <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="department">අංශය</label>
                                                     <select  class="form-control" name="department" autocomplete="off" >
                                                          <?php 
    
                                                         $branch=$result->division;  
    
                                                    $queryAC=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$branch'"); 
                                                    $fech_rowdAC=mysqli_fetch_array($queryAC);
                                                    $BranchNAME=$fech_rowdAC['DepartmentName'];
   
                                                        ?>
                                                         <option value="<?php echo htmlentities($result->division);?>"><?php echo $BranchNAME;?></option>
                                                      
                                                        <?php $sqld = "SELECT DepartmentName,DepartmentCode from tbldepartments";
                                                        $queryd = $dbh -> prepare($sqld);
                                                        $queryd->execute();
                                                        $resultsd=$queryd->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt=1;
                                                        if($queryd->rowCount() > 0)
                                                        {
                                                        foreach($resultsd as $resultd)
                                                        {   ?>                                            
                                                        <option value="<?php echo htmlentities($resultd->DepartmentCode);?>"><?php echo htmlentities($resultd->DepartmentName);?></option>
                                                        <?php }} ?>
                                                        </select>
                                                    </div>
                                                </div>
                                             
                                               
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                         <label class="small mb-1" for="firstName">ලැබුණු ක්‍රමය </label>
                                                    
                                                    <select class="form-control" onchange="hideREGno()" name="receiveType" id="receiveType">
                                                          <option value="<?php echo htmlentities($result->receive_type);?>"><?php echo htmlentities($result->receive_type);?></option>
                                                          <option value="Registered">Registered</option>
                                                        <option value="Normal">Normal</option>
                                                        <option value="Fax">By Fax</option>
                                                        <option value="Email">By Email</option>
                                                        <option value="Email">Other</option>
                                                    </select>
                                                    </div>
                                                </div>
                                         </div>
                
                                               <div class="form-row">
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="where">Upload Letter?</label>
                                                        <input type="file"  name="image" id="image"  onchange="loadFile(event)" value="Letters/<?php echo htmlentities($result->l_file);  ?>">
<!--                             <img src="images/<?php //echo $row['item_file'];  ?>" id="output"  width="200px" height="250px"/>-->
                                                       
                                                    </div>
                                                </div>
                                                   <div class="col-md-6">
                                                    <div class="form-group">
                                                        <br>
                                                       &nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input  type="checkbox"  name="impotant" id="impotant" value="important" <?php $imp=$result->important; if($imp=='important'){echo 'checked';} ?>><font color="#e81504"> ඉතා හදිසියි.</font>
                                                    </div>
                                                </div>
                                                </div>
                                        
                                  
                                  
            </div>
            <div class="modal-footer" style="background-color:#8dc0d3">
                 <input type="submit" name="EditSubmit" value="Update Letter" class="btn btn-primary" id="EditSubmit">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
<!--                 <button type="submit" name="EDIT" id="EDIT" class="btn btn-primary">UPDATE LETTER</button>-->
            </div>
</form>

<?php }}
else{
    ?>
<div class="modal-header" style="background-color:#8dc0d3">
                <h5 class="modal-title"> Letter Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="background-color:#8dc0d3">
                <p> You can't edit letter detail because of letter was handovered to subject .</p>
</div>

                <?php
}?>