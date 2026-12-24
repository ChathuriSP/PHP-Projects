<?php 
include('includes/config.php');
include('includes/connectiondb.php');

$did=$_GET['pid'];
if(isset($_GET['pid'])){
$EVID=explode("-",$did);
$DOeventid=$EVID[0];
$DOIdentiy=$EVID[1];
          
}
if($DOIdentiy=='P'){
    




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
    <style type="text/css">
    input[type=file]{
      display:inherit;
    }
    #image_preview{
      border: 1px solid black;
      padding: 10px;
    }
    #image_preview img{
      width: 100px;
      padding: 5px;
    }
  </style>
     </head>
     <body>
     
     
     
<form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data" action="document_submit.php?EID=<?php echo $did; ?>">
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
                                                    
                                                        <input type="text" id="goal" name="goal" placeholder="Goal" class="form-control"  required>
                                                </div>
                                                                                             
                                            </div> 
                                            </div>
                                                   <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="my_no"> ප්‍රධානත්වය </label>
                                                        <input type="text" id="leadership" name="leadership"  class="form-control" required>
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
                 <input type="submit" name="SubmitDoc" value="Submit" class="btn btn-danger" id="EditSubmit">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
<!--                 <button type="submit" name="EDIT" id="EDIT" class="btn btn-primary">UPDATE LETTER</button>-->
            </div>
</form>
 <script type="text/javascript">
  

  $("#uploadFile").change(function(){
     $('#image_preview').html("");
     var total_file=document.getElementById("uploadFile").files.length;


     for(var i=0;i<total_file;i++)
     {
      $('#image_preview').append("<img src='"+URL.createObjectURL(event.target.files[i])+"'>");
     }


  });


  $('form').ajaxForm(function() 
   {
    alert("Uploaded SuccessFully");
   }); 


</script>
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
}
}
if($DOIdentiy=='I'){
    
    $IIIdid=intval($_GET['pid']);
$sqlIII = "SELECT * from do_events where id=:IIIdid";
$queryIII = $dbh -> prepare($sqlIII);
$queryIII->bindParam(':IIIdid',$IIIdid,PDO::PARAM_STR);
$queryIII->execute();
$resultsIII=$queryIII->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryIII->rowCount() > 0)
{
foreach($resultsIII as $resultIII)
{
?>
    <script> 
function PrintElem(elem) {
    Popup($(elem).html());
}

function Popup(data) {
    var mywindow = window.open('', 'new div', 'height=600,width=1024');
    mywindow.document.write('<html><head><title></title>');
    mywindow.document.write('<link rel="stylesheet" href="css/midday_receipt.css" type="text/css" />');
    mywindow.document.write('</head><body >');
    mywindow.document.write(data);
    mywindow.document.write('</body></html>');

    mywindow.print();
    mywindow.close();

    return true;

        } 
        
        
        function Export2Doc(element, filename = ''){
    var preHtml = "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'><head><meta charset='utf-8'><title>Export HTML To Doc</title></head><body>";
    var postHtml = "</body></html>";
    var html = preHtml+document.getElementById(element).innerHTML+postHtml;

    var blob = new Blob(['\ufeff', html], {
        type: 'application/msword'
    });
    
    // Specify link url
    var url = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(html);
    
    // Specify file name
    filename = filename?filename+'.doc':'document.doc';
    
    // Create download link element
    var downloadLink = document.createElement("a");

    document.body.appendChild(downloadLink);
    
    if(navigator.msSaveOrOpenBlob ){
        navigator.msSaveOrOpenBlob(blob, filename);
    }else{
        // Create a link to the file
        downloadLink.href = url;
        
        // Setting the file name
        downloadLink.download = filename;
        
        //triggering the function
        downloadLink.click();
    }
    
    document.body.removeChild(downloadLink);
}
    </script>

<?php
 $empID=$resultIII->nic;

    $suemp=mysqli_query($conn,"select * from tblemployees where NIC='$empID'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['EmpId'];
$EmpDep=$rowemp['Department'];
$roleId=$rowemp['roleId'];
$EMPNAME=$rowemp['FirstName'];
    $deparofficer=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$EmpDep'");
                            $rowdepofficer=mysqli_fetch_array($deparofficer);
                         $depnameofficer=$rowdepofficer['DepartmentName'];
 ?>
 <div class="card-body"  >
     <div class="modal-header" style="">
                <h5 class="modal-title"> Program Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
 <div id="DOCPRINT">
     
    <h3 align="center"><?php echo htmlentities($resultIII->title)?></h3>
     
     <p><b> නම:</b> <?php echo $EMPNAME;?></p>
     <p><b>රාජකාරී ස්ථානය :</b> <?php echo htmlentities($resultIII->event_place);?></p>
     <p><b>දිනය :</b> <?php echo htmlentities($resultIII->event_date);?></p>
     <p><b>වෙලාව :</b> <?php echo htmlentities($resultIII->event_time_start);?> සිට <?php echo htmlentities($resultIII->event_time_end);?> දක්වා</p>
     <p align="justify"><b>අරමුණ </b> <br><?php echo htmlentities($resultIII->goal);?></p>
     <p align="justify"><b> ප්‍රධානත්වය </b> <br><?php echo htmlentities($resultIII->leadership);?></p>
     <p align="justify"><b> මෙහෙයවීම </b> <br><?php echo htmlentities($resultIII->manipulation);?></p>
     <p align="justify"><b> ඉලක්කගත කණ්ඩායම </b> <br><?php echo htmlentities($resultIII->target_group);?></p>
     <p align="justify"><b> විස්තරය </b> <br><?php echo htmlentities($resultIII->description);?></p>
     <p><b> ඡායාරූප </b> <br><br>           
         <?php
 
 $sqlimg = "SELECT * from do_images where event_id=:IIIdid";
$queryimg = $dbh -> prepare($sqlimg);
$queryimg->bindParam(':IIIdid',$IIIdid,PDO::PARAM_STR);
$queryimg->execute();
$resultsimg=$queryimg->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($queryimg->rowCount() > 0)
{
foreach($resultsimg as $resultimg)
{
    ?>
      <img src="assets/uploads/<?php echo htmlentities($resultimg->file_name);  ?>" width="200px" height="200px" > &nbsp;  
    <?php
}}
 ?></p>
<!--
     <br><br><br>
<p align="right">.....................................................</p>
<p align="right"> නිලධාරියාගේ අත්සන හා දිනය</p>
     <br>
<p> <b> නිර්දේශය :</b></p><br><br>
<p align="center">.....................................................</p>
<p align="center"> අත්සන හා දිනය</p>
     <br>
     <p> <b> අනුමැතිය :</b></p><br><br>
<p align="center">.....................................................</p>
<p align="center"> අත්සන හා දිනය</p>
     
-->
    </div>
    <input type="button" value="PRINT" onclick="PrintElem(DOCPRINT)" class="btn btn-success"> 
     <button class="btn btn-primary" onclick="Export2Doc('DOCPRINT', 'word-content');">Export as Word(.doc)</button>
</div>

<?php

}}
}
?>
        