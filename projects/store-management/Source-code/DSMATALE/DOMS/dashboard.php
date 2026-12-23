<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
include_once('../sms/ESMSWS.php');
include_once('../sms/pass.php');
mysqli_set_charset($conn,"utf8");
 date_default_timezone_set('Asia/Colombo');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
        $error='';
$msg='';
$errorSub='';
$msgSub='';
    $res_doc=mysqli_query($conn,"select * from do_events where diary_type='වැඩසටහන' and approval='Approved' order by event_date DESC");
    
    while($row_res=mysqli_fetch_array($res_doc)) {
    $eventID=$row_res['id'];
    $goal=$row_res['goal'];
  
//        echo $eventID;
    $date_restric=$row_res['event_date'];   
    $restric_doc_date=date('Y-m-d', strtotime($date_restric. ' + 2 days'));

    $cur_date=date("Y-m-d");
       
    
    if($goal==''){
        if($cur_date==$restric_doc_date){
        $res_Update=mysqli_query($conn,"UPDATE do_events SET status='3' WHERE id='$eventID'");
       }
    }
    }
    
if(isset($_GET['del']))
{
$id=$_GET['del'];
$sqldel = mysqli_query($conn,"DELETE FROM do_events WHERE id='$id'");
if($sqldel){
$msg="Your record deleted";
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
    
        <style type="text/css">
    input[type=file]{
      display: inline;
    }
    #image_preview{
      border: 1px solid black;
      padding: 10px;
    }
    #image_preview img{
      width: 200px;
      padding: 5px;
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
$roleId=$rowemp['roleId'];
    $Moble=$rowemp['Phonenumber'];
    $fName=$rowemp['FirstName'];
    $supervisor=$rowemp['supervise'];
    
    $supEEsearchsub=mysqli_query($conn,"select * from tblemployees where EmpId='$supervisor'");
        $supEErowsssub=mysqli_fetch_array($supEEsearchsub);
        $supEEsubemp=$supEErowsssub['FirstName'];
        $supEEsubempMoble=$supEErowsssub['Phonenumber'];
    
    
    //$diary_type=$_POST['event_type'];

    
    $program=$ptime_start=$ptime_end=$eventPlace='';
    
   
      if(isset($_POST['addSubmit'])){
          $diary_type=$_POST['event_type'];
    $program=$_POST['program'];
          
          if($_POST['out_date']!=''){
               $pdate=date("Y-m-d",strtotime($_POST['out_date']));
          }
   if($_POST['out_time_from']!=''){
               $ptime_start=$_POST['out_time_from'];
          }
   if($_POST['out_time_to']!=''){
                $ptime_end=$_POST['out_time_to'];
          }
   if($_POST['place']!=''){
               $eventPlace=$_POST['place'];
          }
   

          $query2=mysqli_query($conn,"insert into do_events(nic,title,event_date,event_time_start,event_time_end,event_place,diary_type) value('$empID','$program','$pdate','$ptime_start','$ptime_end','$eventPlace','$diary_type')");
          
          if($diary_type=='වැඩසටහන'){
            
 $applysms=$pdate.' your field visit Request was submitted'; 
 $supsms=$pdate.' Field visit request was submitted from '.$fName.' for approval.'; 
 

$session=createSession('',$smsuser,$smspwd,'');
$applysts=sendMessages($session,'GA MATALE',$applysms,array($Moble),0); // 1 for promotional messages, 0 for normal message 
$supsts=sendMessages($session,'GA MATALE',$supsms,array($supEEsubempMoble),0); // 1 for promotional messages, 0 for normal message 
//$teststs=sendMessages($session,'GA MATALE',$applysms,array('0774896810'),0); // 1 for promotional messages, 0 for normal message 

closeSession($session);
//              $msg="Applied successfully";
              unset($_POST);
    header("Location: ".$_SERVER['PHP_SELF']);
          }
              
          if ($query2) {
   $msg="Applied successfully";

  }
  else
    {
      $error="වැරැද්දක් සිදු වී ඇත නැවත උත්සහ කරන්න";
    }
    
    
          
 
//header('Location:dashboard.php');
      
      }
    
 
    

    ?>
                
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
<!--                        <h3 class="mt-2">Dashboard</h3>-->
<!--
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
-->
   <?php if($roleId>=4){ ?>
                       <div class="row" >
    <div class="col-sm-8">
<h4 class="mt-2" align="center">බැහැර සඳහා අවසර ඉල්ලීම </h4>
        <div class="card mb-4" >
             
                            <div class="card-body" style="background-color:#eb9f10" >
                               
                                     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                     <form  method="post" name="forme" id="forme" class="form-horizontal form-label-left" enctype="multipart/form-data">
                  
                   
                                        <div class="form-row" >
                                            <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="validationCustom01"> <b>Date</b></label>
                                                        <input type="date" id="out_date" name="out_date" class="form-control" required> 
                                                     
                                                    </div>
                                                </div> 
                                         </div>
                                               <div class="form-row" >  
                                                 <div class="col-md-3" align="center">
                                                    <div class="form-group">
                                                        <label  align="center"><b> වැඩසටහන</b></label>
                                                         <input type="radio" id="event_type" name="event_type" class="form-control" value="වැඩසටහන" onclick="displayProgram()"> 
                                                    </div>
                                                </div>  
                                            <div class="col-md-3">
                                                    <div class="form-group" align="center">
                                                        <label  align="center"><b>කාර්යාල කටයුතු</b></label>
                                                         <input type="radio" id="event_type1" name="event_type" class="form-control" value="කාර්යාල කටයුතු" onclick="displayProgram1()" > 
                                                    </div>
                                                </div>  
                                               <div class="col-md-3">
                                                    <div class="form-group" align="center">
                                                        <label  for="reg_no"><b>සති අන්ත නිවාඩු</b></label>
                                                         <input type="radio" id="event_type2" name="event_type" class="form-control" value="සති අන්ත නිවාඩු" onclick="displayProgram2()"> 
                                                </div>
                                               
                                         </div>
                                             <div class="col-md-3" align="center">
                                                    <div class="form-group">
                                                        <label  for="reg_no"><b>පෞද්ගලික නිවාඩු</b></label>
                                                         <input type="radio" id="event_type3" name="event_type" class="form-control" value="පෞද්ගලික නිවාඩු" onclick="displayProgram3()">
                                                </div>
                                                                                             
                                            </div>
                                         </div>
                                         <div id="EVT_DETAILS" style="display: none">
                                       <div class="form-row" >
                                                
                                                
                                               <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="reg_no"><b>Time(From)</b></label>
                                                    
                                                         <input type="time" id="out_time_from" name="out_time_from"  class="form-control" > 
                                                </div>
                                                                                             
                                            </div>
                                            <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="reg_no"><b>Time(To)</b></label>
                                                    
                                                         <input type="time" id="out_time_to" name="out_time_to"  class="form-control" > 
                                                </div>
                                                                                             
                                            </div>
 
                                         </div>
                                       
                                     <div class="form-row">
                                                
                                                 
 
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="topic"><b>Program</b> </label>
                                                        <input type="text" id="program" name="program"  class="form-control">
                                                    </div>
                                                </div>
                                         </div> 
                                         <div class="form-row">
                                                
                                                 
 
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="small mb-1" for="topic"><b>Place</b> </label>
                                                        <input type="text" id="place" name="place"  class="form-control">
                                                    </div>
                                                </div>
                                         </div>
                                       </div>
                                    
                                         <div class="form-row">
                                                
                                                 <div class="col-md-6 col-md-offset-6">
                                                    <div class="form-group">
                                                        <input type="submit" name="addSubmit" value="Sumbit" class="btn btn-danger" id="addSubmit">
                                                    <button type="reset" class="btn btn-dark" >Reset</button>
                                                    </div>
                                                </div>  
                                                
                                         </div>
                                           

                       
                    </form>
              
                                
                            </div>
                        </div>
              
    </div>   
                           <div class="col-sm-4">
                                <h4 class="mt-2" align="center"> වැඩසටහන් තොරතුරු  </h4>
                                <div class="card mb-4" >
             
                                    <div class="card-body" style="background-color:#eb9f10"  >
                               
                                        <div id="piechart_3d" ></div>
                         
                                    </div>
                                </div>
              
                                </div>
                            
                        </div>
         <?php }else{ ?>
                        <div class="row">
                            <div class="col-sm-6">
                                <h4 class="mt-2" align="center"> වැඩසටහන් තොරතුරු </h4>
                                <div class="card mb-4" >
             
                                    <div class="card-body" style="background-color:#eb9f10" >
                               
                                        <div id="piechart_3d"></div>
                         
                                    </div>
                                </div>
              
                                </div>
                             <div class="col-sm-6">
                                <h4 class="mt-2" align="center"> Example data</h4>
                                <div class="card mb-4" >
             
                                    <div class="card-body" >
                               
                                       <canvas id="myBarChart" width="100%" height="40"></canvas>
                         
                                    </div>
                                </div>
              
                                </div>
                        </div>
                        <?php } ?>
                        <div class="row">
                            <div class="col-sm-12">
                             <h4> Program Diary</h4>
                                <div class="card mb-4" >
             
                                    <div class="card-body"  >
                                            <div class="table-responsive">
                                      <?php if($errorSub){?><div class="errorWrap btn-danger"><strong>ERROR </strong>:<?php echo htmlentities($errorSub); ?> </div><?php } 
                else if($msgSub){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msgSub); ?> </div><?php }?>
                        
                                       <?php
                    
 if($roleId>=4){
     ?>
             
                                     <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">
                  <th>No</th>                           
                                          <th> Out Date</th>
              <th> Out Time</th>
              <th> Program Place</th>
              <th>Program</th>
              <th> Approval</th>
              
              <th>Info Submit</th>
             
             
              
                </tr>
                                        
                                        </thead>
                                         <tbody>
                                        <?php
                $ret=mysqli_query($conn,"select * from do_events where nic='$empID' and diary_type='වැඩසටහන' order by event_date DESC");  
     
      $cnt=1;$color='';$colorap='';
                    while ($row=mysqli_fetch_array($ret)) {
                        
                        $status=$row['status'];
                        ?>
              
                <tr style="background-color:<?php  //echo $color; ?>">
                    <td><?php echo $cnt;?></td>
                        <td><?php echo $row['event_date']; ?></td>
                 
                  <td><?php echo $row['event_time_start'].'-'.$row['event_time_end']; ?></td>
                  <td><?php echo $row['event_place']; ?></td>
                  <td><?php echo $row['title']; ?></td>
                    <?php
                            
                     if(!empty($row['approval']) ){
                         
                           $isApproval=$row['approval'];
                       

                        if($isApproval=='Approved'){
                            $colorap='#176708';
                        }
                        else{
                             $colorap='#c93714';
                        }
                         ?>
                            <td><font color="<?php echo $colorap; ?> "><?php echo $row['approval']; ?></font></td>
                    
                     <?php
                           
                   if($status==2){
                            $color='#44af0b';
                       ?>
                     <td style="background-color:<?php  echo $color; ?>"><a class="modalLink" href="#VIEWinformation"  data-id="<?php echo $row['id'];?>-I" data-toggle="modal"><font color="white">View Informations</font></a></td>
                    <?php
                        }
                        else if($status==1){
                             $color='#db9d29';
                            ?>
                    <td style="background-color:<?php  echo $color; ?>"><a class="modalLink" href="#submitInformation"  data-id="<?php echo $row['id'];?>-P" data-toggle="modal"><font color="white"> Pending Documents</font></a></td>
                    
                    <?php }else if($status==3){
                     $color='#e80d37';
                    ?>
                        <td style="background-color:<?php  echo $color; ?>"><font color="white">Document is not Submitted</font></td>
                    <?php
                         }else{ ?>
                        <td></td>
                    <?php
                         }} else{
                      
                                    ?>
                    <td><font color="#eb9f10">Waiting for Approval</font>
                         <a href="dashboard.php?del=<?php echo $row['id'];?>" onclick="return confirm('Do you want to delete');">
                                               <i class="fa fa-trash" style="color:#fc3a3a;"></i>
                                           </a>
<!--
                        <a class="modalLink" href="#myModal2"  data-id="<?php //echo htmlentities($result->id);?>" data-toggle="modal" > 
                                                <i class=" fa fa-edit" style="color:#f2da23;"></i>
                                                  
                        </a>
-->
                    </td>
                    
                        <?php } ?>      
                    <td></td>
                      </tr>
                <?php 
                    $cnt=$cnt+1;
                    }
                    
                    ?></tbody>
                                    </table>
                    
                               <?php
                            }
//========================================================ALL Deatils================================================ 
    else{
        $ret=mysqli_query($conn,"select * from do_events where diary_type='වැඩසටහන' order by event_date DESC");
        ?>
                                         
                                          <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                             <tr style="background-color:#c2c2c7">
                  <th>No</th>
            <th>Officer Name</th>
            <th> Out Date</th>
              <th> Out Time</th>
              <th> Program Place</th>
              <th>Program</th>
              <th> Approval</th>
              
              <th>Info Submit</th>
             
             
              
                </tr>
                                              </thead><tbody>
                                            <?php
            $cnt=1;$color='';$colorap='';
                    while ($row=mysqli_fetch_array($ret)) {
                        
                        $status=$row['status'];
                        ?>
              
                <tr style="background-color:<?php  //echo $color; ?>">
                    
                    <?php 
                         
                         $NICEMP=$row['nic'];
                     $suempfff=mysqli_query($conn,"select * from tblemployees where NIC='$NICEMP'");
                                $rowempfff=mysqli_fetch_array($suempfff);
                            if($EMP_CODE==$rowempfff['supervise'] && !empty($rowempfff['supervise'])){
                                ?>
                      <td><?php echo $cnt;?></td>
                     <td><?php echo $rowempfff['FirstName']; ?></td>
                     <td><?php echo $row['event_date']; ?></td>
                 
                  <td><?php echo $row['event_time_start'].'-'.$row['event_time_end']; ?></td>
                  <td><?php echo $row['event_place']; ?></td>
                  <td><?php echo $row['title']; ?></td>
                    <?php
                      if(!empty($row['approval']) ){
                         
                           $isApproval=$row['approval'];
                       

                        if($isApproval=='Approved'){
                            $colorap='#176708';
                        }
                        else{
                             $colorap='#c93714';
                        }
                         ?>
                            <td><font color="<?php echo $colorap; ?> "><?php echo $row['approval']; ?></font></td>
                    
                     <?php
                           
                   if($status==2){
                            $color='#44af0b';
                       ?>
                     <td style="background-color:<?php  echo $color; ?>"><a class="modalLink" href="#VIEWinformation"  data-id="<?php echo $row['id'];?>-I" data-toggle="modal"><font color="white">View Informations</font></a></td>
                    <?php
                        }
                        else if($status==1){
                             $color='#db9d29';
                            ?>
                    <td style="background-color:<?php  echo $color; ?>"><font color="white"> Pending Documents</font></td>
                    
                    <?php }else if($status==3){
                     $color='#e80d37';
                    ?>
                        <td style="background-color:<?php  echo $color; ?>"><font color="white">Document is not Submitted</font></td>
                    <?php
                         }else{ ?>
                        <td></td>
                    <?php
                         }}
                        else{
                            ?>
                    <td>
                         <a class="badge badge-success" href="approve.php?pid=<?php echo $row['id'];?>">Approved</a>
                         <a class="badge badge-danger" href="notapprove.php?pid=<?php echo $row['id'];?>" >Not Approved</a>
                    </td>
                    <td></td>
                    <?php
                        }
                        
                    $cnt=$cnt+1;
                    }}
    ?>
                                            </tr>
                                              </tbody>
                                            </table>
    <?php    
    }
    ?>
<!=======================================================================================                          

               
                                          
                                    
                                </div>
                         
                                    </div>
                                </div>
              
                                </div>
                            
                        </div>
                    </div>
                </main>
                                          <!------------------------Edit Subject modal2-------------------------------->

<div id="submitInformation" class="modal fade">
    <div class="modal-dialog" style="max-width: 50%;">
        <div class="modal-content">
           
        </div>
    </div>
</div>
      <!-- Modal -->
                <div id="VIEWinformation" class="modal fade">
    <div class="modal-dialog" style="max-width: 50%;">
        <div class="modal-content">
           
        </div>
    </div>
</div>   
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
   function displayProgram(){
//             document.getElementById("").style.display="block";
              var x = document.getElementById("event_type").value;
              
            if(x=='වැඩසටහන'){

              document.getElementById("EVT_DETAILS").style.display="block";
             
                }
            else{
            document.getElementById("EVT_DETAILS").style.display="none";
                }
          }
        </script>           
        <script>          
   function displayProgram1(){
//             document.getElementById("").style.display="block";
              var x1 = document.getElementById("event_type1").value;
              
            if(x1!='වැඩසටහන'){

              document.getElementById("EVT_DETAILS").style.display="none";
             
                }
           
          }
        </script>      
<script>          
   function displayProgram2(){
//             document.getElementById("").style.display="block";
              var x2 = document.getElementById("event_type2").value;
              
            if(x2!='වැඩසටහන'){

              document.getElementById("EVT_DETAILS").style.display="none";
             
                }
           
          }
        </script>      
<script>          
   function displayProgram3(){
//             document.getElementById("").style.display="block";
              var x3 = document.getElementById("event_type3").value;
              
            if(x3!='වැඩසටහන'){

              document.getElementById("EVT_DETAILS").style.display="none";
             
                }
           
          }
        </script>      
<script type="text/javascript">
            
$('.modalLink').click(function(){
    var lid=$(this).attr('data-id');
   
    $.ajax({url:"submitInfo.php?pid="+lid,cache:false,success:function(result){
        $(".modal-content").html(result);
    }});
});
</script>
        
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Program', 'Submitted'],
               <?php   
    $valCountSub=0;
    $valCountPending=0;
    $valCountnSub=0;
    
    
            if($roleId>=4){
               $retchartS=mysqli_query($conn,"select COUNT(id) as submitted from do_events where nic='$empID' and status=2 and approval='Approved' order by event_date DESC"); 
                }
            else{
//                $retchartS=mysqli_query($conn,"select COUNT(id) as submitted from do_events where MONTH(event_date)=MONTH(CURDATE()) and status=2 and approval='Approved' order by event_date DESC");
                $retchartS=mysqli_query($conn,"select COUNT(do.id) as submitted from do_events as do,tblemployees as em where MONTH(do.event_date)=MONTH(CURDATE()) and do.status=2 and do.approval='Approved' and em.NIC=do.nic and em.supervise='$EMP_CODE' order by do.event_date DESC");
            }
            
    
            $contpending=mysqli_fetch_array($retchartS);
            $valCountPending=$contpending['submitted'];
     echo "['submitted',     ".$valCountPending."],";
          
    
      if($roleId>=4){
               $retchartP=mysqli_query($conn,"select COUNT(id) as pendings from do_events where nic='$empID' and status=1 and approval='Approved' order by event_date DESC"); 
                }
            else{
//                $retchartP=mysqli_query($conn,"select COUNT(id) as pendings from do_events where MONTH(event_date)=MONTH(CURDATE()) and status=1 and approval='Approved' order by event_date DESC");
                $retchartP=mysqli_query($conn,"select COUNT(do.id) as pendings from do_events as do,tblemployees as em where MONTH(do.event_date)=MONTH(CURDATE()) and do.status=1 and do.approval='Approved' and em.NIC=do.nic and em.supervise='$EMP_CODE' order by do.event_date DESC");
            }
        
    
            $contsub=mysqli_fetch_array($retchartP);
            $valCountSub=$contsub['pendings'];
    echo "['pending',     ".$valCountSub."],";
           
          if($roleId>=4){
               $retchartns=mysqli_query($conn,"select COUNT(id) as NS from do_events where nic='$empID' and status=3 and approval='Approved' order by event_date DESC"); 
                }
            else{
//                $retchartns=mysqli_query($conn,"select COUNT(id) as NS from do_events where MONTH(event_date)=MONTH(CURDATE()) and status=3 and approval='Approved' order by event_date DESC");
                $retchartns=mysqli_query($conn,"select COUNT(do.id) as NS from do_events as do,tblemployees as em where MONTH(do.event_date)=MONTH(CURDATE()) and do.status=3 and do.approval='Approved' and em.NIC=do.nic and em.supervise='$EMP_CODE' order by do.event_date DESC");
            }
        
    
            $contnsub=mysqli_fetch_array($retchartns);
            $valCountnSub=$contnsub['NS'];
    echo "['not submit',     ".$valCountnSub."]";

            ?>
        
          
        
        ]);

        var options = {
          title: '<?php if($roleId>=4){ echo'My Programs Documents'; } else{echo'Programs Documents - '.date("F Y");}?>',
          is3D: true,
            colors:['#44af0b','#db9d29','#e80d37'],
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
        chart.draw(data, options);
      }
    </script>
        <script>
        
        var ctx = document.getElementById("myBarChart");
var myLineChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"],
    datasets: [{
      label: "Leave",
      backgroundColor: "rgba(2,117,216,1)",
      borderColor: "rgba(2,117,216,1)",
      data: [<?php 
//   for($i=1;$i<=12;$i++){
//          $sqlnicchart =mysqli_query($conn,"SELECT SUM(leave_days) as allLeave from tblleaves where NIC='$Lnic' and YEAR(FromDate)=YEAR(CURDATE()) and MONTH(FromDate)='$i' and Status=1");  
//        $fech_allLeave=mysqli_fetch_array($sqlnicchart);
//       
//       echo $fech_allLeave['allLeave'].',';
//   }
    ?>],
    }],
  },
  options: {
    scales: {
      xAxes: [{
        time: {
          unit: 'month'
        },
        gridLines: {
          display: false
        },
        ticks: {
          maxTicksLimit: 12
        }
      }],
      yAxes: [{
        ticks: {
          min: 0,
          max: 10,
          maxTicksLimit: 20
        },
        gridLines: {
          display: true
        }
      }],
    },
    legend: {
      display: false
    }
  }
});
        </script>
    </body>
</html>
<?php } ?>