<?php
session_start();
error_reporting(0);
include('includes/config.php');
include('includes/connectiondb.php');
mysqli_set_charset($conn,"utf8");
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
     date_default_timezone_set('Asia/Colombo');
    
    
$Year=$_POST['Lyear'];
$Month=$_POST['Lmonth'];
$Division=$_POST['divison'];
$MailType=$_POST['mail_type'];
    
    switch ($Month) {
case '01':
    $month = 'January';
    break;
case '02':
    $month = 'February';
    break;

case '03':
    $month = 'March';
    break;
case '04':
    $month = 'April';
    break;
case '05':
    $month = 'May';
    break;
case '06':
    $month = 'June';
    break;
case '07':
    $month = 'July';
    break;
case '08':
    $month = 'August';
    break;
case '09':
    $month = 'September';
    break;
case '10':
    $month = 'October';
    break;
case '11':
    $month = 'November';
    break;
case '12':
    $month = 'December';
    break;
default:
    $month = 'Not a valid month!';

    break;
}
    
//$DepName='';
$sqldep = "SELECT * from  tbldepartments where DepartmentCode=:Division";
$querydep = $dbh -> prepare($sqldep);
$querydep->bindParam(':Division',$Division,PDO::PARAM_STR);
$querydep->execute();
$resultsdep=$querydep->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querydep->rowCount() > 0)
{
foreach($resultsdep as $resultdep)
{               
            $DepName=$resultdep->DepartmentName;
                      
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
        <title>Leaves - WMS</title>
        <link href="css/styles.css" rel="stylesheet" />
               <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
        
<!--        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.css" />
  <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid-theme.min.css" />
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jsgrid/1.5.3/jsgrid.min.js"></script>
 
       
        <style>
    .table td{
    	padding: 0.2rem !important;
        font-size: 13px;
       
    }
    .table th{
    	padding: 0.25rem !important;
        font-size: 13px;
        
    }
    .table-responsive{
        font-size: 13px;
    }
    .bs-example{
    	margin: 20px;
    }
            .hide
  {
     display:none;
  }
</style>
        <script> 
        function printDiv() { 
            var divContents = document.getElementById("GFG").innerHTML; 
            var a = window.open('', '', 'height=760, width=1200'); 
            a.document.write('<html>'); 
            a.document.write('<body > <h5 class="mt-4 " align="left"> <?php  if($MailType=='R'){ ?> ලියාපදිංචි තැපෑල <?php  }if($MailType=='N'){ ?> සාමාන්‍ය තැපෑල<?php } ?>  </h5> <h5 class="mt-4 " align="center"> දිනය : <?php echo date("Y-m-d");?> </h5>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
    </script>
    </head>
    <body class="sb-nav-fixed">
   
       
            <div id="layoutSidenav_content">
                           <main>  
                    <div class="container-fluid">
                          

                            <div class="card-body">
        <!------------Registered-------------------------------------> 
                                   <?php
    
    if($MailType=='R'){
        ?>
                                <div align="right">
        
                       <input type="button" class="btn btn-success btn-sm" value="Print Report" onclick="printDiv()"> 
                                    <a href="postal_management.php" role="button" class="btn btn-sm btn-primary">New Letters</a>
                             <h5 class="mt-4 " align="left"> ලියාපදිංචි තැපෑල  </h5>
                             <h5 class="mt-4 " align="center">  දිනය : <?php echo date("Y-m-d");?></h5>
                       
                            </div>
                                <div class="table-responsive" id="GFG">
                                     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <table class="table table-striped table-bordered" cellspacing="0" width="100%" border="1">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            <th >අනු <br> අංකය</th>
                <th> ලිපියේ දිනය</th>
              
              <th>ලියාපදිංචි අංකය</th>
              <th> ලිපි අංකය</th>
              <th>ලැබුනේ කාගෙන්ද?</th>
              <th>ලිපියේ අන්තර්ගතය</th>
              
              <th> ලැබුණු දිනය</th>
<!--              <th> ලිපිය</th>-->
<!--              <th> බලන්න</th>-->
<!--              <th> බාගතකරන්න</th>-->
              <th >ලිපිය භාරගත් අංශය</th>
              <th >අත්සන</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            
                                          <?php 
    
 $createdDate=date("Y-m-d");
	 $ret=mysqli_query($conn,"select * from postal_letter_details where created_date='$createdDate' and l_reg_no<>'' order by division");
   
   $cnt=1;
                    while ($row=mysqli_fetch_array($ret)) {
                        
//                        $trname=$row['training_name'];
//
//                         $retTR=mysqli_query($con,"select * from training where id='$trname'");
//                        $rowTR=mysqli_fetch_array($retTR);
//                    $age=date('Y-m-d')-$row[dob];

                        ?>
              
                <tr>
                  <td align="center"><?php echo $cnt;?></td>
                  <td><?php echo $row['l_date']; ?></td>
                  <td><?php echo $row['l_reg_no']; ?></td>
                  <td><?php echo $row['l_no']; ?></td>
                    <td><?php echo $row['l_from']; ?></td>
                  <td><?php echo $row['l_topic']; ?></td>
                  
                  <td><?php echo $row['l_recieve_date']; ?></td>
                  <td width="10%"><?php 
                        $Division=$row['division'];
                        $sqldep = "SELECT * from  tbldepartments where DepartmentCode=:Division";
$querydep = $dbh -> prepare($sqldep);
$querydep->bindParam(':Division',$Division,PDO::PARAM_STR);
$querydep->execute();
$resultsdep=$querydep->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querydep->rowCount() > 0)
{
foreach($resultsdep as $resultdep)
{               
            $DepName=$resultdep->DepartmentName;
     $DepsortName=$resultdep->DepartmentShortName;
                      
}
}
                        
                        echo $DepsortName; ?></td>
                 
                  <td width="10%">&nbsp;&nbsp;&nbsp;</td>
                 
                    
                   
                </tr>
                <?php 
                    $cnt=$cnt+1;
                    }?>
                                          
                                        </tbody>
                                    </table>
                                </div>
        <?php
    }
    ?>                             
                  <!------------Normal------------------------------------->              
                                <?php
    
    if($MailType=='N'){
        ?>
                                <div align="right">
        
                       <input type="button" class="btn btn-success btn-sm" value="Print Report" onclick="printDiv()"> 
<!--                                    <a href="postal_management.php" role="button" class="btn btn-sm btn-primary">New Letters</a>-->
                             <h5 class="mt-4 " align="left">සාමාන්‍ය තැපෑල  </h5>
                             <h5 class="mt-4 " align="center">  දිනය : <?php echo date("Y-m-d");?></h5>
                       
                            </div>
                                <div class="table-responsive" id="GFG">
                                     <?php if($error){?><div class="errorWrap btn-danger"><strong>ERROR</strong>:<?php echo $error; //htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap btn-success"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                        <table class="table table-striped table-bordered" cellspacing="0" width="100%" border="1">
                                    <thead>
                                              <tr style="background-color:#c2c2c7">
                                            <th >අනු <br> අංකය</th>
                <th> ලිපියේ දිනය</th>
              
              <th> යොමු අංකය</th>
              <th>ලැබුනේ කාගෙන්ද?</th>
              <th>ලිපියේ අන්තර්ගතය</th>
              
              <th> ලැබුණු දිනය</th>
<!--              <th> ලිපිය</th>-->
<!--              <th> බලන්න</th>-->
<!--              <th> බාගතකරන්න</th>-->
              <th >ලිපිය භාරගත් අංශය</th>
              <th >අත්සන</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            
                                          <?php 
    
 $createdDate=date("Y-m-d");
	 $ret=mysqli_query($conn,"select * from postal_letter_details where created_date='$createdDate' and l_reg_no='' order by division");
   
   $cnt=1;
                    while ($row=mysqli_fetch_array($ret)) {
                        
//                        $trname=$row['training_name'];
//
//                         $retTR=mysqli_query($con,"select * from training where id='$trname'");
//                        $rowTR=mysqli_fetch_array($retTR);
//                    $age=date('Y-m-d')-$row[dob];

                        ?>
              
                <tr>
                  <td align="center"><?php echo $cnt;?></td>
                  <td><?php echo $row['l_date']; ?></td>
                 
                  <td><?php echo $row['l_my_no']; ?></td>
                    <td><?php echo $row['l_from']; ?></td>
                  <td><?php echo $row['l_topic']; ?></td>
                  
                  <td><?php echo $row['l_recieve_date']; ?></td>
                  <td width="10%"><?php 
                        $Division=$row['division'];
                        $sqldep = "SELECT * from  tbldepartments where DepartmentCode=:Division";
$querydep = $dbh -> prepare($sqldep);
$querydep->bindParam(':Division',$Division,PDO::PARAM_STR);
$querydep->execute();
$resultsdep=$querydep->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($querydep->rowCount() > 0)
{
foreach($resultsdep as $resultdep)
{               
            $DepName=$resultdep->DepartmentName;
            $DepsortName=$resultdep->DepartmentShortName;
                      
}
}
                        
                        echo $DepsortName; ?></td>
                 
                  <td width="10%">&nbsp;&nbsp;&nbsp;</td>
                 
                    
                   
                </tr>
                <?php 
                    $cnt=$cnt+1;
                    }?>
                                          
                                        </tbody>
                                    </table>
                                </div>
        <?php
    }
    ?>
        
                            </div>
                        
                    </div>         
                               
             <!-------------------------------/Leaves--------------------------------------->                    
    
  
                </main>
 <!------ Footer------->               
             
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
   <script>          
  
    </body>
</html>
<?php } ?>