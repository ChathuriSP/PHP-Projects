<?php 
include('includes/config.php');
include('includes/connectiondb.php');

$did=$_GET['depid'];
if(isset($_GET['depid'])){
$EVID=explode("-",$did);
$DOeventid=$EVID[0];
$DOIdentiy=$EVID[1];
          
}
if($DOIdentiy=='LEAVE'){
$did=$_GET['depid'];
    
    $LEAVEEVID=explode("-",$did);
$LEAVEdepid=$LEAVEEVID[0];
$LEAVEIdentiy=$LEAVEEVID[1];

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
     
        <script> 
function PrintElem(elem) {
    Popup($(elem).html());
}

function Popup(data) {
    var mywindow = window.open('', 'new div', 'height=600,width=1024','scrollbars=1');
    mywindow.document.write('<html><head><title></title>');
    mywindow.document.write('<link rel="stylesheet" href="css/midday_receipt.css" type="text/css" />');
    mywindow.document.write(' <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />');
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
<script type="text/javascript">
var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--><meta http-equiv="content-type" content="text/plain; charset=UTF-8"/></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
     </head>
     <body>
     

            <div class="modal-header" style="background-color:#4f8de0" >
                <?php
    
                   $queryDEPLE=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$LEAVEdepid'");
                                    $fech_rowDEPLE=mysqli_fetch_array($queryDEPLE);   
    ?>
                <h5 class="modal-title"> <?php echo $fech_rowDEPLE['DepartmentName']; ?> Leave Information</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
         <div id="DOCPRINT">
            <div class="modal-body" >
                                        <div class="table-responsive" id="dataTableexport">
                                   
                                        <table id="dataTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            
<!--                                                <th>#</th>-->
                                            <th>Employee</th>
                                            <th>Leave Type</th>
                                            <th>Days</th>
                                             <th>Date of <br>Commencing Leave</th>
                                            <th>Date of <br>Recuming Duties</th>
                                            
                                             <th>Description</th>
<!--                                             <th>Posting Date</th>-->
                                            <th >Admin Remak</th>
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php 
    


        $sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblleaves.NIC,tblemployees.EmpId,tblemployees.id,tblleaves.LeaveType,tblleaves.leave_days,tblleaves.PostingDate,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Status,tblleaves.Description,tblemployees.Department from tblleaves join tblemployees on tblleaves.NIC=tblemployees.NIC where tblemployees.Department=:LEAVEdepid order by FromDate DESC";
 
$query = $dbh -> prepare($sql);
    $query->bindParam(':LEAVEdepid',$LEAVEdepid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{       
     $date1=$result->FromDate;
	$date2=$result->ToDate;
   $dateDiff=$result->leave_days;
      ?>  
       <tr>
<!--                                            <td> <b><?php //echo htmlentities($cnt);?></b></td>-->
                                               <td><a href="Leave/leavesemployees.php?empid=<?php echo htmlentities($result->NIC);?>" ><?php echo htmlentities($result->FirstName);?>(<?php echo htmlentities($result->EmpId); ?>)</a></td>
                                              <td> <a href="Leave/leave-details.php?leaveid=<?php echo htmlentities($result->lid);?>&NIC=<?php echo htmlentities($result->NIC);?>" ><?php echo htmlentities($result->LeaveType);?></a></td>
                                              <td align="center"><?php echo $dateDiff;?> </td>
                                            <td><?php echo htmlentities($result->FromDate);?></td>
                                            <td><?php echo htmlentities($result->ToDate);?></td>
                                             <td><?php echo htmlentities($result->Description);?></td>
<!--                                            <td><?php //echo htmlentities($result->PostingDate);?></td>-->
                                           
                                        <?php
                                        $stats=$result->Status;
                                        if($stats==1){$color='#82d382'; } 
                                        if($stats==2)  { $color='#ed4848';  }
                                        if($stats==3)  {  $color='#ebb34b'; } 
                                        if($stats==0)  { $color='#9cb2e5';  } 

                                            ?>
                                              <td style="background-color:<?php echo $color; ?>"><?php 
                                                if($stats==1){ ?>
                                                 <span style="color: white">Approved</span>
                                                 <?php } if($stats==2)  {  ?>
                                                <span style="color: white">Not Approved</span>
                                                 <?php }if($stats==3)  {  ?>
                                                <span style="color: white">Please Call for Approval</span>
                                                 <?php } if($stats==0)  { ?>
                                                 <span style="color: white">waiting for approval</span>
                                           
                                                 <?php } ?>



                                             </td>

                                   
                                    </tr>
                                         <?php $cnt++;} }?>
                                          
                                        </tbody>
                                    </table>
                                </div>
                                  
            </div>
    </div>
            <div class="modal-footer" style="background-color:#4f8de0">
                <input type="button" value="PRINT" onclick="PrintElem(DOCPRINT)" class="btn btn-dark"> 
                <button class="btn btn-primary" onclick="Export2Doc('DOCPRINT', 'word-content');">Export as Word(.doc)</button>
                <input type="button" class="btn btn-primary" onclick="tableToExcel('dataTableexport', '')" value="Export to Excel">
            </div>


     </body>
   
</html>

<?php 

}
//=====================================================END LEAVE DETAILS====================================================================
if($DOIdentiy=='LETTER'){
    
    $IIIdid=$_GET['depid'];
$IIIEVID=explode("-",$did);
$IIIDOdepid=$IIIEVID[0];
$IIIDOIdentiy=$IIIEVID[1];
?>


  <?php 
    
                   $queryDEP=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$IIIDOdepid'");
                                    $fech_rowDEP=mysqli_fetch_array($queryDEP);   
                      ?>
<div class="modal-header" style="background-color:#3e9a50">
                <h5 class="modal-title"> <?php echo $fech_rowDEP['DepartmentName']; ?> Letter Information</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" >
 <div class="card-body"  >
 <div id="DOCPRINT">
     
                  <div class="table-responsive">
                                  
                                     <table class="table table-bordered" id="dataTableexport" width="100%" cellspacing="0">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">
                  <th>අනු අංකය</th>
                <th> ලිපියේ ලැබුණු දිනය</th>
              
              <th>ලියාපදිංචි අංකය</th>
              <th> යොමු අංකය</th>
              
              <th>මාතෘකාව</th>
              <th>ලැබුනේ කොහෙන්ද?</th>

              
              <th> බලන්න</th> 
               
                <th> විෂය</th> 
                <th> විෂය නිලධාරී</th>
                                                  <th> නියෝගය</th>
            <th> පිලිතුර යැවූ ගොනුව</th>
              <th> තාවකාලික පිලිතුර</th>
              <th> අවසන් පිලිතුර</th>
                                      
             
            
              
                </tr>
                                        
                                        </thead>
                                       <?php


                    $ret=mysqli_query($conn,"select * from  postal_letter_details where division='$IIIDOdepid' order by created_date DESC");


                    $cnt=1;
                    while ($row=mysqli_fetch_array($ret)) {
                        
                        $subID=$row['subject'];

                            $querysss=mysqli_query($conn,"select * from tblsubject where id='$subID'");
                                    $fech_rowsss=mysqli_fetch_array($querysss);
                        
                         $EMPID=$fech_rowsss['emp_no'];
                         $DEPID=$row['division'];

                            $queryeee=mysqli_query($conn,"select * from tblemployees where EmpId='$EMPID'");
                                    $fech_roweee=mysqli_fetch_array($queryeee);
                        
                            
                            $important=$row['important'];   
                        if($important=='important'){
                            $colorimp='#e81504';
                        }
                        else{
                             $colorimp='none';
                        } 
                        ?>
              
                <tr>
                  <td ><?php echo $cnt;?></td>
                  <td><?php echo $row['l_recieve_date']; ?></td>
                  <td><?php echo $row['l_reg_no']; ?></td>
                  <td><?php echo $row['l_my_no']; ?></td>
                  <td><?php echo $row['l_topic']; ?></td>
                  <td><?php echo $row['l_from']; ?></td>
<!--                  <td><?php //echo $row['l_recieve_date']; ?></td>-->
<!--                  <td><?php //echo $row['l_file']; ?></td>-->
                    <td style="background-color:<?php  echo $colorimp; ?>"><a href="Postal/Letters/<?php echo $row['l_file']; ?>" target="_blank"><font color="<?php  if($colorimp=='#e81504'){echo'white';} ?>">View</font></a></td>
<!--                    <td><a href="Letters/'<?php //echo $row['l_file']; ?>" download>Download</a></td>-->
                   
                    <td><?php echo $fech_rowsss['sub_name']; ?></td>
                    <td><?php echo $fech_roweee['FirstName']; ?></td>
                   <td><?php echo $row['order_action']; ?></td>
                  
                    <td><?php echo $row['action_file']; ?></td>
                    <td><?php echo $row['tempory_action']; ?></td>
                    <td><?php echo $row['action_taken']; ?></td>
                     
                </tr>
                <?php 
                    $cnt=$cnt+1;
                    }?>
                                    </table>
                                </div>
    </div>
      </div>
</div>
            <div class="modal-footer" style="background-color:#3e9a50">
                <input type="button" value="PRINT" onclick="PrintElem(DOCPRINT)" class="btn btn-dark"> 
                <button class="btn btn-primary" onclick="Export2Doc('DOCPRINT', 'word-content');">Export as Word(.doc)</button>
                <input type="button" class="btn btn-primary" onclick="tableToExcel('dataTableexport', '')" value="Export to Excel">
            </div>
    

                

<?php

}
?>
        