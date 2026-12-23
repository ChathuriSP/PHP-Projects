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
    $msg='';
$error='';
    $errorSub='';
$msgSub='';
    $ad_year=$ad_monthview='';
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
                   
                 for($i=0; $i<count($arrayday);$i++){
                     $ad_date=$year.'-'.$month.'-'.$arrayday[$i];
//                     $ad_date=date("Y-m-d",strtotime($ad_date));
//                     if($arrayprogram[$i]!='' && $arrayplace[$i]!=''){
                     
                     $query2=mysqli_query($conn,"insert into do_ad_programs(nic,program,program_date,program_place) value('$NIC','$arrayprogram[$i]','$ad_date','$arrayplace[$i]')");
                 }
//    }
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
 $nextdate = date('m', strtotime('+1 month'));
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
<?php   if($roleId<4){ ?>
                       
                                        <div class="row">
                                            <h4>Adavance Programs - <?php echo $curyear.' '.$ad_monthtopic;  ?></h4>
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
                    
 $nextdate = date('m', strtotime('+1 month'));
 $curyear = date('Y');
//                      $nameOfficer='';
                $retxx=mysqli_query($conn,"select distinct  nic from do_ad_programs where MONTH(program_date)='$nextdate' and YEAR(program_date)=YEAR(CURDATE()) order by program_date DESC");    
                        $cnt=1;
                        while ($row=mysqli_fetch_array($retxx)) {
//                           $nameOfficer= $rowofficer['FirstName'];
                            $NICEMP=$row['nic'];
                           
                                  $suempfff=mysqli_query($conn,"select * from tblemployees where NIC='$NICEMP'");
                                $rowempfff=mysqli_fetch_array($suempfff);
                            if($EMP_CODE==$rowempfff['supervise']){
                        ?>
              
                <tr style="background-color:<?php  //echo $color; ?>">
                  <td><?php echo $cnt;?></td>
                    <?php
                        $emp=$row['nic'];
                            $nextdate = date('m', strtotime('+1 month'));
                            $curYear = date('Y');
                            $queryapprovalaaa=mysqli_query($conn,"select * from do_ad_program_approval where nic='$emp' and month='$nextdate' and year='$curYear'");
                             $fech_rowappaaa=mysqli_fetch_array($queryapprovalaaa);
                            
                            $retofficer=mysqli_query($conn,"select * from tblemployees where NIC='$emp'");
                            $rowofficer=mysqli_fetch_array($retofficer);
                      $img=$rowofficer['ImgFile'];
                            $officerDep=$rowofficer['Department'];
                      
                        $deparofficer=mysqli_query($conn,"select * from tbldepartments where DepartmentCode='$officerDep'");
                            $rowdepofficer=mysqli_fetch_array($deparofficer);
                         $depnameofficer=$rowdepofficer['DepartmentName'];
                        ?>
                    <td><img src="assets/profile_images/<?php echo $img;  ?>"  width="30px" height="30px" style=" border-radius: 50%;"/>
                       &nbsp; <a href="view_ad_program.php?nic=<?php echo $row['nic'];?>" ><?php echo $rowofficer['FirstName']; ?></a></td>
                  <td><?php echo $rowofficer['designation']; ?></td>
                  <td><?php echo $depnameofficer; ?></td>
                   <td><?php echo $fech_rowappaaa['appoval']; ?></td>
                 
                  
                           
                
          
                </tr>
                <?php 
                   
                    }
                             $cnt++;
                        }
                                         ?>
                                    </table>
                                </div>
                         
                                    </div>
                                </div>
              
                                </div>
                            
                        </div>

                        <?php }if($roleId==4 || $roleId==5){   ?>
                        <div class="row">
<!--
                        <div class="bs-example">
                            <a href="advance_program.php" class="btn btn-sm btn-warning" >New Programs</a> 
                            <a href="leaves.php" class="btn btn-sm btn-info">Advance Programs</a> 
                         
                        </div>
-->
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
                                                  <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ක්ෂේත්‍ර නිලධාරී ඉදිරි වැඩසටහන</h4>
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
                                                <td width="10%" align="center"><b> දිනය </b></td>
                                                <td width="40%" align="center"><b>රාජකාරී ස්ථානය</b></td>
                                                <td width="50%" align="center"> <b>කාර්යය</b> </td>
                                                </tr>
                                                    
                                                    <?php 
                                                        $countpro=0;
                                                        $countapp=0;$comment='';$appoval='';
    
                                                        if(isset($_POST['ad_month'])){
                                                        
                                                            $ad_year=$_POST['ad_year'];
                                                            $ad_month=$_POST['ad_month'];
                                                            
                                                    $queryapproval=mysqli_query($conn,"select * from do_ad_program_approval where nic='$empID' and month='$ad_month' and year='$ad_year'");
                                                            
                                                    $fech_app=mysqli_fetch_array($queryapproval);
                                                    $countapp=mysqli_num_rows($queryapproval);
                                                    $comment=$fech_app['comment'];     
                                                    $appoval=$fech_app['appoval'];
                                                            
                                                     $querypro=mysqli_query($conn,"select program,program_place,program_date,DAY(program_date) AS program_day,modified from do_ad_programs where nic='$empID' and MONTH(program_date)='$ad_month' and YEAR(program_date)='$ad_year'");
                                                     $countpro=mysqli_num_rows($querypro);       
                                                       
                                                    if($countpro==0){        
                                                            $d=cal_days_in_month(CAL_GREGORIAN,$ad_month,$ad_year);
//                                                            $lastDateOfMonth = date("t", strtotime($dateString));
//                                                            
                                                            for($m=1;$m<=$d;$m++){
                                                                
                                                         
                                                    ?>
                                                    <tr>
                                                         <td><input type="text" id="ad_day" name="ad_day[]"  class="form-control" value="<?php $day=$ad_year.'-'.$ad_month.'-'.$m; $day=date('D',strtotime($day)); echo $m.'-'.$day; ?>"  readonly> </td>
                                                        <td><input type="text" id="ad_place" name="ad_place[]"  class="form-control"> </td>
                                                        <td><input type="text" id="ad_program" name="ad_program[]"  class="form-control" > </td>
                                                    
                                                    </tr>
                                                        <?php
                                                                
                                                                   }
                                                        }
                                                            else{
                                                                
                                                               
                                                                
                                                                $dd=cal_days_in_month(CAL_GREGORIAN,$ad_month,$ad_year);
                                                                
                                                            for($x=1;$x<=$dd;$x++){
                                                                $fech_rowpro=mysqli_fetch_array($querypro);
                                                                $xx_day=$fech_rowpro['program_day'];
                                                               $pro_date= $fech_rowpro['modified'];
                                                             
                                                            ?>
                                                 <tr>
                                                        <td><?php $day=$fech_rowpro['program_date']; $day=date('D',strtotime($day)); echo $fech_rowpro['program_day'].'-'.$day; ?> </td>
                                                        <td><?php echo $fech_rowpro['program_place']; ?> </td>
                                                        <td><?php echo $fech_rowpro['program']; ?> </td>
                                                      
                                                    </tr>
                                                 
                                               
                                                 <?php
                                              
                                                            }
                                                                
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
                                                    <p> හදිසි රාජකාරී අවශ්‍යතා අනුව ඉදිරි වැඩසටහන වෙනස් විය හැකි බව කාරුණිකව දැනුම් දෙමි. </p>
                                                    <p>දිනය :    <u  style='text-decoration-style:dotted;'><?php echo date("Y-m-d",strtotime($pro_date));  ?> </u>
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                      
                                                        නිලධාරියාගේ අත්සන : <u  style='text-decoration-style:dotted;'><?php echo $EMPNAME; ?> </u>
                                                        
                                                        	</p>
                                                    <br>
                                                    <p><b>නිර්දේශය/ අනුමැතිය</b></p>
                                                    <p><?php echo $comment;  ?></p>
                                                   <?php
                                                       if($appoval=='Approved'){
                                                     ?>
                                                    
                                                    <p> අනුමත කරමි. </p>
                                                    <?php
                                                       } else  if($appoval=='Not Approved'){
                                                       ?>
                                                    <p>අනුමත නොකරමි.</p>
                                                    <?php
                                                       }                              
                                                                                      
                                                    ?>
                                                    
                                                  </div>
                                              </div> 
                                              <br>
                                              <div class="form-row">
                                                  <div class="col-md-1">
                                              </div>                                                  

                                                <div class="col-md-11">
                                                    <p>දිනය :   <u  style='text-decoration-style:dotted;'> <?php echo date("Y-m-d",strtotime($fech_app['created_date'])); ?> </u>
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                      <?php
                                                                                      
                                                     
                                                 $sign=mysqli_query($conn,"select * from supervicer_sign where emp_id='$EMPSUPER'");
                                                $rowsign=mysqli_fetch_array($sign);
                                                      
                                                        ?>
                                                        
                                                        අත්සන :<img src="assets/signature/<?php echo $rowsign['sign'];  ?>"  width="300px" height="150px" /> 
                                                        
                                                        	</p>
                                                  </div>
                                                  
                                              </div>
                                         <?php } ?>
                                       <br>
                                        
 </div> 
                                         <div class="form-row">
                                                
                                                 <div class="col-md-12 col-md-offset-6" align="center">
                                                    <div class="form-group">
                                                        <?php if($countpro==0){?>
                                                     <input type="submit" name="addSubmit" value="Sumbit" class="btn btn-danger" id="addSubmit">
                                                        <button type="reset" class="btn btn-dark" >Reset</button>
                                                    <?php }else{ ?>
                                                        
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
    mywindow.document.write('<html contenteditable><head><title></title>');
    mywindow.document.write('<link rel="stylesheet" href="css/styles.css" type="text/css" />');
    mywindow.document.write('</head><body >');
    mywindow.document.write(data);
    mywindow.document.write('</body></html>');

    mywindow.print();
    mywindow.close();

    return true;

        } 
        
        </script>
         <script type="text/javascript">
            
$('.modalLink').click(function(){
    var nic=$(this).attr('data-id');
   
    $.ajax({url:"view_ad_program.php?nic="+nic,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
        
        <script>
        $('body').on('keydown', 'input, select', function(e) {
    if (e.key === "Enter") {
        var self = $(this), form = self.parents('form:eq(0)'), focusable, next;
        focusable = form.find('input,a,select,button,textarea').filter(':visible');
        next = focusable.eq(focusable.index(this)+1);
        if (next.length) {
            next.focus();
        } else {
            form.submit();
        }
        return false;
    }
});
        </script>
    </body>
</html>
<?php } ?>