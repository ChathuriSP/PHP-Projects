<?php 
include('includes/config.php');
include('includes/connectiondb.php');

$did=intval($_GET['pid']);
$sql = "SELECT * from do_events where id=:did";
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
<!DOCTYPE html>
<html>
<head>

     </head>
     <body>
     
     
     
<form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data" action="submitInfo.php?EID=<?php echo $did; ?>">
<div class="modal-header" style="background-color:#e8b589">
                <h5 class="modal-title"> Program Informations</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" >
                
                                            
                                               <div class="form-row">
                                                
                                                 
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">මාතෘකාව හා දිනය</label>
                                                    
                                                        <input type="text" id="topic" name="topic" class="form-control" value="<?php echo htmlentities($result->title).' - '.htmlentities($result->event_date);?>" readonly>
                                                </div>
                                                                                             
                                            </div>  
                </div>
                                                   <div class="form-row">
                                                
                                                 
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="firstName">අරමුණ </label>
                                                    
                                                        <input type="text" id="goal" name="goal" placeholder="Goal" class="form-control" >
                                                </div>
                                                                                             
                                            </div> 
                                            </div>
                                                   <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="my_no"> ප්‍රධානත්වය </label>
                                                        <input type="text" id="leadership" name="leadership"  class="form-control">
                                                    </div>
                                                </div>  
                                              
                                         </div>
                                       
                                         <div class="form-row">
                                                
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="topic">මෙහෙයවීම </label>
                                                        <input type="text" id="manipulation" name="manipulation"  class="form-control" >
                                                    </div>
                                                </div>
                                                
                                                
                                         </div>  
                                        <div class="form-row">
                                                
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="topic">ඉලක්කගත කණ්ඩායම</label>
                                                        <input type="text" id="targetgroup" name="targetgroup" class="form-control" >
                                                    </div>
                                                </div>
                                                
                                                
                                         </div> 
                        
                                
                                         <div class="form-row">
                                                
                                                 <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="topic">විස්තරය</label>
                                                        <textarea id="description"  name="description" class="form-control" ></textarea>
                                                        
                                                    </div>
                                                </div>
                                                
                                                
                                         </div>  
                                        <div class="form-row">
                                                
                                                   <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="where">ඡායාරූප</label>
                                                        <input type="file" id="uploadFile" name="uploadFile[]" multiple/>
<!--                                                        <input type="submit" class="btn btn-success" name='submitImage' value="Upload Image"/>-->
                                                        
                                                        <div id="image_preview"></div>
<!--                                                        <input type="file" name="files[]" multiple>-->
<!--                                                        <input type="file"  name="image" id="image"  onchange="loadFile(event)" >-->
<!--                             <img src="images/<?php //echo $row['item_file'];  ?>" id="output"  width="200px" height="250px"/>-->
                                                       
                                                    </div>
                                                </div>
                                                
                                         </div> 
                        
                                
                                        
                                  
                                  
            </div>
            <div class="modal-footer" style="background-color:#e8b589">
                 <input type="submit" name="Submit" value="Submit" class="btn btn-danger" id="EditSubmit">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
<!--                 <button type="submit" name="EDIT" id="EDIT" class="btn btn-primary">UPDATE LETTER</button>-->
            </div>
</form>

     </body>
   
</html>

<?php }}
else{
    ?>
<div class="modal-header" style="background-color:#e8b589">
                <h5 class="modal-title"> Letter Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="background-color:#e8b589">
                <p> There are no events submitted .</p>
</div>

                <?php
}?>
        