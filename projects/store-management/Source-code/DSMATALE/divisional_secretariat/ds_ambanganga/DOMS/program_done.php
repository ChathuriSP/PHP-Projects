<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
 date_default_timezone_set('Asia/Colombo');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
    
     $res_doc=mysqli_query($conn,"select * from do_events where diary_type='වැඩසටහන' and approval='Approved' order by event_date DESC");
    
    while($row_res=mysqli_fetch_array($res_doc)) {
    $eventID=$row_res['id'];
        
    $date_restric=$row_res['event_date'];   
    $restric_doc_date=date('Y-m-d', strtotime($date_restric. ' + 2 days'));

    $cur_date=date("Y-m-d");
       
    if($cur_date==$restric_doc_date){
       
        $res_Update=mysqli_query($conn,"UPDATE do_events SET status='3' WHERE id='$eventID'");
    }
    }
      
    $msg='';
$error='';
    if(isset($_POST['addSubmit'])){
        $NIC=$_SESSION['alogin'];
        $month=$_POST['ad_month'];
        $year=$_POST['ad_year'];
         $arrayday=Array();
         $arrayplace=Array();
         $arrayprogram=Array();
         
       
         $count=0;
		foreach($_POST['ad_day'] as $ad_day)
		{
			$arrayday[$count]=$ad_day;
			$count++;
		}  
        
        $count=0;
		foreach($_POST['ad_place'] as $ad_place)
		{
			$arrayplace[$count]=$ad_place;
			$count++;
		}  
          $count=0;
		foreach($_POST['ad_program'] as $ad_program)
		{
			$arrayprogram[$count]=$ad_program;
			$count++;
		}  
                   
                 for($i=0; $i<=count($arrayday);$i++){
                     $ad_date=$year.'-'.$month.'-'.$arrayday[$i];
//                     $ad_date=date("Y-m-d",strtotime($ad_date));
                     if($arrayprogram[$i]!='' && $arrayplace[$i]!=''){
                     
                     $query2=mysqli_query($conn,"insert into do_ad_programs(nic,program,program_date,program_place) value('$NIC','$arrayprogram[$i]','$ad_date','$arrayplace[$i]')");
                 }}
if($query2)
{
    $msg="Employee record added Successfully";
}
else 
{
$error="Something went wrong. Please try again";
}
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
    
$empID=$_SESSION['alogin'];

    $suemp=mysqli_query($conn,"select * from tblemployees where NIC='$empID'");
    $rowemp=mysqli_fetch_array($suemp);
$EMP_CODE=$rowemp['EmpId'];
$EmpDep=$rowemp['Department'];
$EmpDesig=$rowemp['designation'];
$roleId=$rowemp['roleId'];
$EMPNAME=$rowemp['FirstName'];
$EMPSUPER=$rowemp['supervise'];

    
     $depar=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$EmpDep'");
    $rowdep=mysqli_fetch_array($depar);
 $depname=$rowdep['DepartmentName'];
$nextdate = date('m', strtotime('-1 month'));
 $curyear = date('Y');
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
<?php   if($roleId<4){
                       
                        ?>
                                             <div class="row">
                                            <h4> Programs Done - <?php echo $curyear.' '.$ad_monthtopic;  ?></h4>
                            <div class="col-sm-12">
                             
                                <div class="card mb-4" >
             
                                    <div class="card-body"  >
                                            <div class="table-responsive">
                                      <?php if($errorSub){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($errorSub); ?> </div><?php } 
                else if($msgSub){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msgSub); ?> </div><?php }?>
                                     <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">
                  <th>No</th>
                  <th>Officer</th>
                  <th>Designation</th>
                  <th>Department</th>
                  <th>Approval</th>
                
                </tr>
                                        
                                        </thead>
                                       <?php
                    

                      
                $ret=mysqli_query($conn,"select distinct  nic from do_events where MONTH(event_date)='$nextdate' and YEAR(event_date)=YEAR(CURDATE()) order by event_date DESC");    

                        while ($row=mysqli_fetch_array($ret)) {
                            $NICEMP=$row['nic'];
                                  $suempfff=mysqli_query($conn,"select * from tblemployees where NIC='$NICEMP'");
                                $rowempfff=mysqli_fetch_array($suempfff);
                            if($EMP_CODE==$rowempfff['supervise']){
                        ?>
              
                <tr style="background-color:<?php  //echo $color; ?>">
                  <td><?php echo $cnt;?></td>
                    <?php
                            
                            
                        $emp=$row['nic'];
                            
                            $nextdate = date('m', strtotime('-1 month'));
                            $curYear = date('Y');
                            $queryapproval=mysqli_query($conn,"select * from do_program_done_approval where nic='$emp' and month='$nextdate' and year='$curYear'");
                            
                            $fech_rowapp=mysqli_fetch_array($queryapproval);
                            $retofficer=mysqli_query($conn,"select * from tblemployees where NIC='$emp'");
                            $rowofficer=mysqli_fetch_array($retofficer);
                            $img=$rowofficer['ImgFile'];
                            $officerDep=$rowofficer['Department'];
                      
                        $deparofficer=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$officerDep'");
                            $rowdepofficer=mysqli_fetch_array($deparofficer);
                         $depnameofficer=$rowdepofficer['DepartmentName'];
                        ?>
                    <td><img src="assets/profile_images/<?php echo $img;  ?>"  width="30px" height="30px" style=" border-radius: 50%;"/>
                       &nbsp; <a href="ad_program_done.php?nic=<?php echo $row['nic'];?>" ><?php echo $rowofficer['FirstName']; ?></a></td>
                  
                 
                    <td><?php echo $rowofficer['designation']; ?></td>
                     <td><?php echo $depnameofficer; ?></td>
                  <td><?php echo $fech_rowapp['appoval']; ?></td>
                  
                           
                
          
                </tr>
                <?php 
                    $cnt=$cnt+1;
                    }}?>
                                    </table>
                                </div>
                         
                                    </div>
                                </div>
              
                                </div>
                            
                        </div>
                         <?php }if($roleId==4 || $roleId==5){   ?>
                        <div class="row">
                            
                            <div class="col-sm-12">
                             
                                <div class="card mb-4" >
             
                                    <div class="card-body"  >
                      
                                   <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                     <form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data">
                  
                   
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
                                                        <select type='text' id='ad_month' name='ad_month'  class='form-control' onchange='this.form.submit()'>
                                                            <option value="0">Select Month</option>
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
                                                          document.getElementById('ad_month').value = "<?php if(isset($_POST['ad_month'])){echo $_POST['ad_month'];}else{ echo '0';}?>";
                                                        </script>
                                                </div>
                                                                                             
                                            </div>
 
                                         </div> 
                                          <div id="DOCPRINT">
                                              <br>  <br>  <br>
                                          <div class="form-row">
                                              <div class="col-md-1">
                                              </div>
                                                  
                                                  <div class="col-md-3">
                                              <img src="assets/img/letterhead.PNG">
                                              </div>
                                              
                                              <div class="col-md-8">
                                                  
                                                  <h3> ප්‍රාදේශීය ලේකම් කාර්යාලය -  අඹන්ගඟ</h3>
                                                  <h4> &nbsp;DIVISIONAL SECRETARIAT – AMBANGANGA</h4>
                                                  <h4>ක්ෂේත්‍ර නිලධාරී සංශෝධිත කළ වැඩසටහන</h4>
                                              </div>
                                         </div>
                                              <br>
                                        
                                         <div class="form-row">
                                             <div class="col-md-1">
                                              </div>
                                            <div class="col-md-5">
                                               <p><b> දෙපාර්තමේන්තුව/ ආයතනය :</b> <?php echo $depname;?></p>
                                             </div> 
                                             <div class="col-md-6">
                                                  <p><b> තනතුර :</b> <?php echo $EmpDesig;?></p>
                                                 
                                             </div>
                                         </div>
                                       <div class="form-row">
                                           <div class="col-md-1">
                                              </div>
                                            <div class="col-md-5">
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
                                                                
                                                            }
                                                        echo $ad_year.' - '.$ad_monthview; 
                                                 
                                                     ?></p>
                                                       
                                                 
                                             </div>
                                           
                                            
 
                                         </div>
                                       <div class="form-row">
                                           <div class="col-md-1">
                                              </div>
                                            <div class="col-md-11">
                                             <table border="1" width="100%" align="center">
                                                <tr>
                                                <td width="10%" align="center"> <b>දිනය </b></td>
                                                <td width="13%" align="center"><b> වේලාව </b></td>
                                                <td width="37%" align="center"><b>රාජකාරී ස්ථානය</b></td>
                                                <td width="40%" align="center"> <b>ඉටු කළ කාර්යය </b></td>
                                                </tr>
                                                    
                                                    <?php 
                                                        $countpro=0;
                                                             $countapp=0;$comment='';$appoval='';
    
                                                        if(isset($_POST['ad_month'])){
                                                        
                                                            $ad_year=$_POST['ad_year'];
                                                            $ad_month=$_POST['ad_month'];
                                                              
                                                            $queryapproval=mysqli_query($conn,"select * from do_program_done_approval where nic='$empID' and month='$ad_month' and year='$ad_year'");
                                                    $fech_app=mysqli_fetch_array($queryapproval);
                                                    $countapp=mysqli_num_rows($queryapproval);
                                                    $comment=$fech_app['comment'];     
                                                    $appoval=$fech_app['appoval'];
                                                            
                                                     $querypro=mysqli_query($conn,"select title,event_place,event_time_start,diary_type,event_time_end,event_date,DAY(event_date) AS program_day from do_events where nic='$empID' and MONTH(event_date)='$ad_month' and YEAR(event_date)='$ad_year'");
                                                     $countpro=mysqli_num_rows($querypro);  
                                                            $dd=cal_days_in_month(CAL_GREGORIAN,$ad_month,$ad_year);
                                                              
                                                        while($fech_rowpro=mysqli_fetch_array($querypro)){
                                                      
                                                            ?>
                                                 <tr>
                                                        <td><?php $day=$fech_rowpro['event_date']; $day=date('D',strtotime($day)); echo $fech_rowpro['program_day'].'-'.$day; ?></td>
                                                    
                                                     <?php
                                                            if($fech_rowpro['diary_type']=='වැඩසටහන'){
                                                            ?>
                                                      <td><?php echo date('H:i',strtotime($fech_rowpro['event_time_start'])).' - '.date('H:i',strtotime($fech_rowpro['event_time_end'])); ?> </td>
                                                        <td><?php echo $fech_rowpro['event_place']; ?></td>
                                                     
                                                     <td><?php echo $fech_rowpro['title']; ?></td>
                                                     
                                                      
                                                     <?php
                                                            }else{
                                                                ?>
                                                     <td> </td>
                                                        <td> </td>
                                                     
                                                     <td><?php echo $fech_rowpro['diary_type']; ?> </td>
                                                     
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
                                             <?php if($countpro!=0 && $countapp!=0){?>
                                              <br><br>
                                             
                                              <div class="form-row">
                                                  <div class="col-md-1">
                                              </div>
                                                <div class="col-md-11">
                                                   <?php
                                                       if($appoval=='Approved'){
                                                     ?>
                                                    <p>අනුමත කරමි. </p>
                                                    <?php
                                                       } else if($appoval=='Not Approved'){
                                                       ?>
                                                    <p>අනුමත නොකරමි.</p>
                                                    <?php
                                                       }                              
                                                                                      
                                                    ?>
                                                    <p><?php echo $comment;  ?></p>
                                                  </div>
                                              </div>  
                                              <br>
                                              <div class="form-row">
                                                  <div class="col-md-1">
                                              </div>
                                               <div class="col-md-11">
                                                      <?php
                                                                                      
                                                     
                                                 $sign=mysqli_query($conn,"select * from supervicer_sign where emp_id='$EMPSUPER'");
                                                $rowsign=mysqli_fetch_array($sign);
                                                      
                                                        ?>
                                                        
                                                       
                                                    <p > අත්සන :<img src="assets/signature/<?php echo $rowsign['sign'];  ?>"  width="300px" height="150px" /> 
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                      
                                                        දිනය :    <?php echo date("Y-m-d",strtotime($fech_app['created_date'])); ?>	</p>
                                                  </div>
                                              </div>
                                         <?php } ?>
                                       <br>
                                        
 </div> 
                                         <div class="form-row">
                                                
                                                 <div class="col-md-12 col-md-offset-6" align="center">
                                                    <div class="form-group">
                                                        <?php if($countpro!=0 && $countapp!=0){?>
                                                    
                                                        
                                                         <input type="button" value="PRINT" onclick="PrintElem(DOCPRINT)" class="btn btn-success"> 
                                                    <?php } ?>
                                                        
                                                  
                                                    </div>
                                                </div>  
                                                
                                         </div>
                                               

                       
                    </form>
                         
                                    </div>
                                </div>
                               
                                </div>
                            
                        </div>
                        <?php } ?>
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