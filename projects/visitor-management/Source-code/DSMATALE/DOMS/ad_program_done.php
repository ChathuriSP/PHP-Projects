<?php
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
 date_default_timezone_set('Asia/Colombo');
if(strlen($_GET['nic'])==0)
    {   
header('location:index.php');
}
else{
     $nic=$_GET['nic'];
     $nextdate = date('m', strtotime('-1 month'));
$curYear = date('Y');
    $msg='';
$error='';
    $countapproval=0;
        $NIC=$nic;
        $month=$nextdate;
        $year=$curYear;
    if(isset($_POST['comment'])){
      $comment=$_POST['comment'];
        echo $comment;
    }
    if(isset($_POST['approve'])){
       
                     $query2=mysqli_query($conn,"insert into do_program_done_approval(month,year,appoval,comment,nic) value('$month','$year','Approved','$comment','$NIC')");
    }
   if(isset($_POST['notapprove'])){
       
                     $query2=mysqli_query($conn,"insert into do_program_done_approval(month,year,appoval,comment,nic) value('$month','$year','Not Approved','$comment','$NIC')");
    }
   
   
             
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - DOMS </title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
       
        <style>
    .table td{
    	padding: 0.2rem !important;
       
    }
    .table th{
    	padding: 0.25rem !important;
        
    }
    .table-responsive{
        font-size: 13px;
    }
    .bs-example{
    	margin: 20px;
    }
    
</style>
    
  <style>

  body {
    margin: 40px 10px;
    padding: 0;
    font-family: "Lucida Grande",Helvetica,Arial,Verdana,sans-serif;
    font-size: 14px;
  }

  #calendar {
    max-width: 900px;
    margin: 0 auto;
  }

</style>
    </head>
    <body class="sb-nav-fixed">
    <?php
         include('includes/header.php');
    ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
            <?php
         
        include('includes/sidebar.php');
    ?>
                
    <?php
    

  ////---------------------------------visitors Count -------------------------------------------- 

    $suemp=mysqli_query($conn,"select * from tblemployees where NIC='$nic'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['EmpId'];
$EmpDep=$rowemp['Department'];
$EmpDesig=$rowemp['designation'];
$roleId=$rowemp['roleId'];
$EMPNAME=$rowemp['FirstName'];
     $depar=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$EmpDep'");
    $rowdep=mysqli_fetch_array($depar);
 $depname=$rowdep['DepartmentName'];
$nextdate = date('m', strtotime('-1 month'));
$curYear = date('Y');
     switch ($nextdate) {
                                                                case 1:
                                                                    $ad_monthtopic='January';
                                                                    break;
                                                                case 2:
                                                                        $ad_monthtopic='February';
                                                                        break;
                                                                case 3:
                                                                        $ad_monthtopic='March';
                                                                        break;
                                                                case 4:
                                                                        $ad_monthtopic='April';
                                                                        break;
                                                                case 5:
                                                                        $ad_monthtopic='May';
                                                                        break;
                                                                case 6:
                                                                        $ad_monthtopic='June';
                                                                        break;
                                                                case 7:
                                                                        $ad_monthtopic='July';
                                                                        break;
                                                                case 8:
                                                                        $ad_monthtopic='August';
                                                                        break;
                                                                case 9:
                                                                        $ad_monthtopic='September';
                                                                        break;
                                                                case 10:
                                                                        $ad_monthtopic='October';
                                                                        break;
                                                                case 11:
                                                                        $ad_monthtopic='November';
                                                                        break;
                                                                case 12:
                                                                        $ad_monthtopic='December';
                                                                        break;                                                                                                
                                                                    }   
    ?>
                
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">

                        <div class="row">
                        <div class="bs-example">
<!--                            <a href="advance_program.php" class="btn btn-sm btn-warning" >New Programs</a> -->
                            <a href="program_done.php" class="btn btn-sm btn-info">Programs Diary</a> 
                         
                        </div>
                                     
                            <div class="col-sm-12">
                             
                                <div class="card mb-4" >
             
                                    <div class="card-body"  >
                      
                                   <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                     <form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data" >
                  
                   
                                        <div class="form-row">
                                                
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="validationCustom01"> <b>Year</b></label>
                                                        <select type="date" id="ad_year" name="ad_year" class="form-control" required="">
                                                            <option value="<?php echo date('Y'); ?>"><?php echo date('Y'); ?></option>
                                                            <?php
                                                            $x=date('Y');
                                                            for ($i = $x+1; $i < 2040; $i++) {
                                                              echo'<option value="'.$i.'">'.$i.'</option>';
                                                            }   

                                                            ?>
                                                           
                                                        </select>
                                                        <script type="text/javascript">
                                                          document.getElementById('ad_year').value = "<?php if(isset($_POST['ad_year'])){echo $_POST['ad_year'];}else{ echo date('Y');}?>";
                                                        </script>
                                                    
                                                    </div>
                                                </div>  
                                               <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="reg_no"><b>Month</b></label>
                                                        <select id='ad_month' name='ad_month'  class='form-control' onchange='this.form.submit()'>
                                                                <option selected value="<?php echo $nextdate ?>"><?php echo $ad_monthtopic ?></option>
                                                                <option value="1">January</option>
                                                                <option value="2">Febuary</option>
                                                                <option value="3">March</option>
                                                                <option value="4">April</option>
                                                                <option value="5">May</option>
                                                                <option value="6">June</option>
                                                                <option value="7">July</option>
                                                                <option value="8">August</option>
                                                                <option value="9">September</option>
                                                                <option value="10">October</option>
                                                                <option value="11">November</option>
                                                                <option value="12">December</option>
                                                     
                                                         </select>  
                                                       <script type="text/javascript">
                                                          document.getElementById('ad_month').value = "<?php if(isset($_POST['ad_month'])){echo $_POST['ad_month'];}else{ echo $nextdate;}?>";
                                                        </script>
                                                </div>
                                                                                             
                                            </div>
 
                                         </div> 
                                          <div id="DOCPRINT">
                                          <div class="form-row">
                                              <div class="col-md-4">
                                              <img src="assets/img/letterhead.PNG">
                                              </div>
                                              
                                              <div class="col-md-8">
                                                  
                                                  <h4>දිස්ත්‍රික් ලේකම් කාර්යාලය – මාතලේ</h4>
                                                  <h5>DISTRICT SECRETARIAT – MATALE</h5>
                                              </div>
                                         </div>
                                         <h5>ක්ෂේත්‍ර නිලධාරී සංශෝධිත කළ වැඩසටහන</h5>
                                         <div class="form-row">
                                            <div class="col-md-6">
                                               <p><b> දෙපාර්තමේන්තුව/ ආයතනය :</b> <?php echo $depname;?></p>
                                             </div> 
                                             <div class="col-md-6">
                                                  <p><b> තනතුර :</b> <?php echo $EmpDesig;?></p>
                                                 
                                             </div>
                                           
                                            
 
                                         </div>
                                       <div class="form-row">
                                            <div class="col-md-6">
                                                <p><b> නම :</b> <?php echo $EMPNAME;?></p>
                                             </div> 
                                             <div class="col-md-6">
                                                 <p><b> වර්ෂය - මාසය :</b> <?php if(isset($_POST['ad_month'])){
                                                            
                                                            $ad_year=$_POST['ad_year'];
                                                            $ad_month=$_POST['ad_month'];
                                                                
                                                                switch ($ad_month) {
                                                                case 1:
                                                                    $ad_monthview='January';
                                                                    break;
                                                                case 2:
                                                                        $ad_monthview='February';
                                                                        break;
                                                                case 3:
                                                                        $ad_monthview='March';
                                                                        break;
                                                                case 4:
                                                                        $ad_monthview='April';
                                                                        break;
                                                                case 5:
                                                                        $ad_monthview='May';
                                                                        break;
                                                                case 6:
                                                                        $ad_monthview='June';
                                                                        break;
                                                                case 7:
                                                                        $ad_monthview='July';
                                                                        break;
                                                                case 8:
                                                                        $ad_monthview='August';
                                                                        break;
                                                                case 9:
                                                                        $ad_monthview='September';
                                                                        break;
                                                                case 10:
                                                                        $ad_monthview='October';
                                                                        break;
                                                                case 11:
                                                                        $ad_monthview='November';
                                                                        break;
                                                                case 12:
                                                                        $ad_monthview='December';
                                                                        break;                                                                                                
                                                                    }
                                                               echo $ad_year.' - '.$ad_monthview;  
                                                            }
                                                                    else{
                                                            switch ($nextdate) {
                                                                case 1:
                                                                    $ad_monthview='January';
                                                                    break;
                                                                case 2:
                                                                        $ad_monthview='February';
                                                                        break;
                                                                case 3:
                                                                        $ad_monthview='March';
                                     
                                                                    break;
                                                                case 4:
                                                                        $ad_monthview='April';
                                                                        break;
                                                                case 5:
                                                                        $ad_monthview='May';
                                                                        break;
                                                                case 6:
                                                                        $ad_monthview='June';
                                                                        break;
                                                                case 7:
                                                                        $ad_monthview='July';
                                                                        break;
                                                                case 8:
                                                                        $ad_monthview='August';
                                                                        break;
                                                                case 9:
                                                                        $ad_monthview='September';
                                                                        break;
                                                                case 10:
                                                                        $ad_monthview='October';
                                                                        break;
                                                                case 11:
                                                                        $ad_monthview='November';
                                                                        break;
                                                                case 12:
                                                                        $ad_monthview='December';
                                                                        break;                                                                                                
                                                                    }
                                                          echo $curYear.' - '.$ad_monthview; 
                                                    }
                                                      
                                                 
                                                     ?></p>
                                                       
                                                 
                                             </div>
                                           
                                            
 
                                         </div>
                                       <div class="form-row">
                                            <div class="col-md-12">
                                             <table border="1" width="100%">
                                                <tr>
                                                <td width="10%" align="center"> දිනය </td>
                                                <td width="13%" align="center"> වේලාව </td>
                                                <td width="37%" align="center">රාජකාරී ස්ථානය</td>
                                                <td width="45%" align="center"> ඉටු කළ කාර්යය </td>
                                                </tr>
                                                    
                                                    <?php 
                                                        $countpro=0; $countpro2=0;$countapproval2=0;

    
    
                                                        if(isset($_POST['ad_month'])){
                                                        
                                                            $ad_year=$_POST['ad_year'];
                                                            $ad_month=$_POST['ad_month'];
                                                            
                                                            $queryapproval2=mysqli_query($conn,"select * from do_program_done_approval where nic='$nic' and month='$ad_month' and year='$ad_year'");
                                                            $countapproval2=mysqli_num_rows($queryapproval2); 
                                                            
                                                            
                                                     $querypro=mysqli_query($conn,"select title,event_place,event_time_start,event_date,diary_type,event_time_end,DAY(event_date) AS program_day from do_events where nic='$nic' and MONTH(event_date)='$ad_month' and YEAR(event_date)='$ad_year'");
                                                     $countpro=mysqli_num_rows($querypro);  
                                                            $dd=cal_days_in_month(CAL_GREGORIAN,$ad_month,$ad_year);
                                                              
                                                        while($fech_rowpro=mysqli_fetch_array($querypro)){
                                                          
                                                            ?>
                                                 <tr>
                                                       <td><input type="text" id="ad_day" name="ad_day[]"  class="form-control" value="<?php $day=$fech_rowpro['event_date']; $day=date('D',strtotime($day)); echo $fech_rowpro['program_day'].'-'.$day; ?>"  readonly> </td>
                                                     
                                                       <?php
                                                            if($fech_rowpro['diary_type']=='වැඩසටහන'){
                                                            ?>
                                                      <td><input type="text" id="ad_time" name="ad_time[]"  class="form-control" value="<?php echo date('H:i',strtotime($fech_rowpro['event_time_start'])).' - '.date('H:i',strtotime($fech_rowpro['event_time_end'])); ?>"  readonly> </td>
                                                        <td><input type="text" id="ad_place" name="ad_place[]"  class="form-control" value="<?php echo $fech_rowpro['event_place']; ?>" readonly> </td>
                                                     
                                                     <td><input type="text" id="ad_program" name="ad_program[]"  class="form-control" value="<?php echo $fech_rowpro['title']; ?>" readonly> </td>
                                                     
                                                      
                                                     <?php
                                                            }else{
                                                                ?>
                                                     <td><input type="text" id="ad_time" name="ad_time[]"  class="form-control" value=""  readonly> </td>
                                                        <td><input type="text" id="ad_place" name="ad_place[]"  class="form-control" value="" readonly> </td>
                                                     
                                                     <td><input type="text" id="ad_program" name="ad_program[]"  class="form-control" value="<?php echo $fech_rowpro['diary_type']; ?>" readonly> </td>
                                                     
                                                     <?php
                                                            }
                                                        ?>
                                                    
                                                    
                                                    </tr>
                                                
                                                              <?php  
                                                         
                                                        }
                                                        }
                                                        else{
                                                        
                                                     $querypro2=mysqli_query($conn,"select title,event_place,event_time_start,event_date,diary_type,event_time_end,DAY(event_date) AS program_day from do_events where nic='$nic' and MONTH(event_date)='$nextdate' and YEAR(event_date)='$curYear'");
                                                     $countpro2=mysqli_num_rows($querypro2);  
                                                            $dd=cal_days_in_month(CAL_GREGORIAN,$nextdate,$curYear);
                                                              

                                                        while($fech_rowpro2=mysqli_fetch_array($querypro2)){
                                                          
                                                            ?>
                                                 <tr>
                                                        <td><input type="text" id="ad_day" name="ad_day[]"  class="form-control" value="<?php $day=$fech_rowpro2['event_date']; $day=date('D',strtotime($day)); echo $fech_rowpro2['program_day'].'-'.$day; ?>"  readonly> </td>
                                                     
                                                       <?php
                                                            if($fech_rowpro2['diary_type']=='වැඩසටහන'){
                                                            ?>
                                                      <td><input type="text" id="ad_time" name="ad_time[]"  class="form-control" value="<?php echo date('H:i',strtotime($fech_rowpro2['event_time_start'])).' - '.date('H:i',strtotime($fech_rowpro2['event_time_end'])); ?>"  readonly> </td>
                                                        <td><input type="text" id="ad_place" name="ad_place[]"  class="form-control" value="<?php echo $fech_rowpro2['event_place']; ?>" readonly> </td>
                                                     
                                                     <td><input type="text" id="ad_program" name="ad_program[]"  class="form-control" value="<?php echo $fech_rowpro2['title']; ?>" readonly> </td>
                                                     
                                                      
                                                     <?php
                                                            }else{
                                                                ?>
                                                     <td><input type="text" id="ad_time" name="ad_time[]"  class="form-control" value=""  readonly> </td>
                                                        <td><input type="text" id="ad_place" name="ad_place[]"  class="form-control" value="" readonly> </td>
                                                     
                                                     <td><input type="text" id="ad_program" name="ad_program[]"  class="form-control" value="<?php echo $fech_rowpro2['diary_type']; ?>" readonly> </td>
                                                     
                                                     <?php
                                                            }
                                                        ?>
                                                    
                                                    </tr>
                                                
                                                              <?php  
                                                         
                                                        }
                                                        }
                                                               
                                                                ?>
                                                
                                                
                                                </table>
                                             </div> 
                                            
 
                                         </div>
                                              
                                   
                                      
                                       <br>
                                        
 </div> 
                                         <div class="form-row">
                                                
                                                 <div class="col-md-12 col-md-offset-6" align="center">
                                                    <div class="form-group">
                                                   <?php

                                        
    
                                                 if(isset($_POST['ad_month'])){
                                                     if($countapproval2!=0){
                                                         $fech_rowapp2=mysqli_fetch_array($queryapproval2);
                                                            if($fech_rowapp2['appoval']=='Approved'){
                                                                echo'<p>This programs was Approved</p>';
                                                            }
                                                            else {
                                                                echo'<p>This programs was Not Approved</p>';
                                                            }
                                                     }
                                                         else{
                                                      ?>
                                                         <div class="col-md-10">
                                                         <input type="text" name="comment" placeholder="comment" class="form-control">
                                                        </div>
                                                        <br>
                                                         <input type="submit" name="approve" value="Approved" class="btn btn-success" id="addSubmit">
                                                         <input type="submit" name="notapprove" value="Not Approved" class="btn btn-danger" id="addSubmit">
                                                        
                                                        <?php
                                                    }
                                                        
                                                 }else{
                                                      $queryapproval=mysqli_query($conn,"select * from do_program_done_approval where nic='$nic' and month='$nextdate' and year='$curYear'");
                                                     $countapproval=mysqli_num_rows($queryapproval);      
                                                 
                                                    if($countapproval!=0){
                                                         $fech_rowapp=mysqli_fetch_array($queryapproval);
                                                            if($fech_rowapp['appoval']=='Approved'){
                                                                echo'<p>This programs was Approved</p>';
                                                            }
                                                            else {
                                                                echo'<p>This programs was Not Approved</p>';
                                                            }
                                                        
                                                    }else{
                                                      ?>
                                                         <div class="col-md-10">
                                                         <input type="text" name="comment" placeholder="comment" class="form-control">
                                                        </div>
                                                        <br>
                                                         <input type="submit" name="approve" value="Approved" class="btn btn-success" id="addSubmit">
                                                         <input type="submit" name="notapprove" value="Not Approved" class="btn btn-danger" id="addSubmit">
                                                        
                                                        <?php
                                                    }
                                                 }

    
                                                    ?>
                                                    </div>
                                                </div>  
                                                
                                         </div>
                                               

                       
                    </form>
                         
                                    </div>
                                </div>
                               
                                </div>
                            
                        </div>
                            
                       
                    </div>
                </main>
     
                <?php
    include('includes/footer.php');
    
    ?>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<!--        <script src="assets/demo/chart-area-demo.js"></script>-->
<!--        <script src="assets/demo/chart-bar-demo.js"></script>-->
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
          <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
             
   <script> 
function PrintElem(elem) {
    Popup($(elem).html());
}

function Popup(data) {
    var mywindow = window.open('', 'new div', 'height=600,width=1024');
    mywindow.document.write('<html><head><title></title>');
    mywindow.document.write('<link rel="stylesheet" href="css/styles.css" type="text/css" />');
    mywindow.document.write('</head><body >');
    mywindow.document.write(data);
    mywindow.document.write('</body></html>');

    mywindow.print();
    mywindow.close();

    return true;

        } 
        
        </script>
    
    </body>
</html>
<?php } ?>