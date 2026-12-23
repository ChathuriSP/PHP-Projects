<?php 
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
$did=$_GET['lid'];

$LETTERID=explode("-",$did);
$lid=$LETTERID[0];
$Identiy=$LETTERID[1];
          

if($Identiy=='F'){
?>   
<form name="adminaction" method="post" action="myletters.php?letterid=<?php echo $did; ?>">
<div class="modal-header" style="background-color:#8dc0d3">
                <h5 class="modal-title"> පිලිතුර යැවූ ගොනුව</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                
                                <p><textarea id="textarea1" name="actionfile" class="form-control" name="description" placeholder="Action file" length="500" maxlength="500" ></textarea></p>              
                                  
            </div>
            <div class="modal-footer" style="background-color:#8dc0d3">
                <input type="submit" class="btn btn-info " name="action" value="Submit">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
</form>

<?php
    }

if($Identiy=='T'){
?>   
<form name="adminaction" method="post" action="myletters.php?letterid=<?php echo $did; ?>">
<div class="modal-header" style="background-color:#8dc0d3">
                <h5 class="modal-title"> තාවකාලික පිලිතුර</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                
                                <p><textarea id="textarea1" name="temporaryaction" class="form-control"  placeholder="Temporary answer" length="500" maxlength="500" ></textarea></p>              
                                  
            </div>
            <div class="modal-footer" style="background-color:#8dc0d3">
                <input type="submit" class="btn btn-info " name="action" value="Submit">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
</form>

<?php
    }

if($Identiy=='A'){
?>   
<form name="adminaction" method="post" action="myletters.php?letterid=<?php echo $did; ?>" enctype="multipart/form-data">
<div class="modal-header" style="background-color:#8dc0d3">
                <h5 class="modal-title"> අවසන් පිලිතුර</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                
                                <p><textarea id="textarea1" name="actiontaken" class="form-control"  placeholder="Final Answer" length="500" maxlength="500" ></textarea></p>    
                
                                    <div class="row form-group">
                                             <div class="col col-md-4">
                                                     <label class="small mb-1" for="where"><b>Upload Answer?</b></label>
                                                </div>
                                                <div class="col col-md-8">
                                                 <input class="form-control" type="file"  name="answer" id="answer"  onchange="loadFile(event)">
                                                </div>
                                            </div>
                                                    
            </div>
            <div class="modal-footer" style="background-color:#8dc0d3">
                <input type="submit" class="btn btn-info " name="action" value="Submit">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
</form>
<?php
                 }
if($Identiy=='ORDER'){
?>   
<form name="adminaction" method="post" action="all_letters.php?letterid=<?php echo $lid; ?>">
<div class="modal-header" style="background-color:#99a1a3">
                <h5 class="modal-title"> නියෝගය </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                
                                <p><textarea id="textareao" name="orderforaction" class="form-control"  placeholder="Order for Action" length="500" maxlength="500" ></textarea></p>    
                
                                  
            </div>
            <div class="modal-footer" style="background-color:#99a1a3">
                <input type="submit" class="btn btn-info " name="action" value="Submit">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
</form>

<?php
    }

?>