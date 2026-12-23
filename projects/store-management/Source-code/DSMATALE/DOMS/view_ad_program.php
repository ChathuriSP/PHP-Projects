<?php
session_start();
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
     $nextdate = date('m', strtotime('+1 month'));
$curYear = date('Y');
    $msg='';
$error='';
    
        $NIC=$nic;
        $month=$nextdate;
        $year=$curYear;
        $comment=$_POST['comment'];
    if(isset($_POST['approve'])){
       
                     $query2=mysqli_query($conn,"insert into do_ad_program_approval(month,year,appoval,comment,nic) value('$month','$year','Approved','$comment','$NIC')");
    }
   if(isset($_POST['notapprove'])){
       
                     $query2=mysqli_query($conn,"insert into do_ad_program_approval(month,year,appoval,comment,nic) value('$month','$year','Not Approved','$comment','$NIC')");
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
$nextdate = date('m', strtotime('+1 month'));
$curYear = date('Y');
    ?>
                
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">

                        <div class="row">
                        <div class="bs-example">
<!--                            <a href="advance_program.php" class="btn btn-sm btn-warning" >New Programs</a> -->
                            <a href="advance_program.php" class="btn btn-sm btn-info">Advance Programs</a> 
                         
                        </div>
                            <div class="col-sm-12">
                             
                                <div class="card mb-4" >
             
                                    <div class="card-body"  >
                      
                                   <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                     <form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data">
                   
                                          <div id="DOCPRINT">
                                          <div class="form-row">
                                              <div class="col-md-4">
                                              <img src="assets/img/letterhead.PNG">
                                              </div>
                                              
                                              <div class="col-md-8">
                                                  
                                                  <h4>දිස්ත්‍රික් ලේකම් කාර්යාලය – මාතෙල්</h4>
                                                  <h5>DISTRICT SECRETARIAT – MATALE</h5>
                                              </div>
                                         </div>
                                         <h5>ක්ෂේත්‍ර නිලධාරී ඉදිරි වැඩසටහන</h5>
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
                                                 <p><b> වර්ෂය - මාසය :</b> <?php 
//                                                        if(isset($_POST['ad_month'])){
                                                            
//                                                            $ad_year=$_POST['ad_year'];
//                                                            $ad_month=$_POST['ad_month'];
                                                                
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
                                                                
//                                                            }
                                                        echo $curYear.' - '.$ad_monthview; 
                                                 
                                                     ?></p>
                                                       
                                                 
                                             </div>
                                           
                                            
 
                                         </div>
                                       <div class="form-row">
                                            <div class="col-md-12">
                                             <table border="1" width="100%">
                                                <tr>
                                                <td width="10%" align="center" > දිනය </td>
                                                <td width="40%" align="center">රාජකාරී ස්ථානය</td>
                                                <td width="50%" align="center"> කාර්යය </td>
                                                </tr>
                                                    
                                                    <?php 
                                                        $countpro=0;
    
//                                                        if(isset($_POST['ad_month'])){
                                                        
                                                            
                                                     $querypro=mysqli_query($conn,"select program,program_place,program_date,DAY(program_date) AS program_day from do_ad_programs where nic='$nic' and MONTH(program_date)='$nextdate' and YEAR(program_date)='$curYear'");
                                                     $countpro=mysqli_num_rows($querypro);       
                                                       
                                                    if($countpro==0){        
                                                            $d=cal_days_in_month(CAL_GREGORIAN,$nextdate,$curYear);
//                                                            $lastDateOfMonth = date("t", strtotime($dateString));
//                                                            
                                                            for($m=1;$m<=$d;$m++){
                                                                
                                                         
                                                    ?>
                                                    <tr>
                                                        <td><input type="text" id="ad_day" name="ad_day[]"  class="form-control" value="<?php echo $m; ?>"  readonly> </td>
                                                        <td><input type="text" id="ad_place" name="ad_place[]"  class="form-control"> </td>
                                                        <td><input type="text" id="ad_program" name="ad_program[]"  class="form-control" > </td>
                                                    
                                                    </tr>
                                                        <?php
                                                                
                                                                   }
                                                        }
                                                            else{
                                                               
                                                                
                                                                $dd=cal_days_in_month(CAL_GREGORIAN,$nextdate,$curYear);
                                                                
                                                            for($x=1;$x<=$dd;$x++){
                                                                $fech_rowpro=mysqli_fetch_array($querypro);
                                                                $xx_day=$fech_rowpro['program_day'];
                                                                
                                                             
                                                            ?>
                                                 <tr>
                                                       
                                                     <td><input type="text" id="ad_day" name="ad_day[]"  class="form-control" value="<?php $day=$fech_rowpro['program_date']; $day=date('D',strtotime($day)); echo $fech_rowpro['program_day'].'-'.$day; ?>"  readonly> </td>
                                                        <td><input type="text" id="ad_place" name="ad_place[]"  class="form-control" value="<?php echo $fech_rowpro['program_place']; ?>" readonly> </td>
                                                        <td><input type="text" id="ad_program" name="ad_program[]"  class="form-control" value="<?php echo $fech_rowpro['program']; ?>" readonly> </td>
                                                    
                                                    </tr>
                                                 
                                               
                                                 <?php
                                              
                                                            }
                                                                
                                                            }
                                                        
//                                                        }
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
                                        $queryapproval=mysqli_query($conn,"select * from do_ad_program_approval where nic='$nic' and month='$nextdate' and year='$curYear'");
                                         $countapproval=mysqli_num_rows($queryapproval);       

                                                    if($countapproval!=0){
                                                         $fech_rowapp=mysqli_fetch_array($queryapproval);
                                                            if($fech_rowapp['appoval']=='Approved'){
                                                                echo'<p>This Advance Program was Approved</p>';
                                                            }
                                                            else{
                                                                echo'<p>This Advance Program was Not Approved</p>';
                                                            }
                                                        ?>
                                                       
                                                        <?php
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