<?php 
include('includes/config.php');
include('includes/connectiondb.php');
include_once('../sms/ESMSWS.php');
include_once('../sms/pass.php');
mysqli_set_charset($conn,"utf8");
date_default_timezone_set('Asia/Colombo');
$did=$_GET['pid'];
  $suempxxx=mysqli_query($conn,"select * from do_events where id='$did'");
    $rowempxxx=mysqli_fetch_array($suempxxx);
    $xxx=$rowempxxx['nic'];
    $pdate=$rowempxxx['event_date'];
   
    $supEEsearchsub=mysqli_query($conn,"select * from tblemployees where NIC='$xxx'");
        $supEErowsssub=mysqli_fetch_array($supEEsearchsub);
        $supEEsubemp=$supEErowsssub['FirstName'];
        $supEEsubempMoble=$supEErowsssub['Phonenumber'];

      $query2=mysqli_query($conn,"UPDATE do_events SET approval='Not Approved',status='0' WHERE id='$did'");

   if($query2){
     $applysms=$pdate.' your go out Request was Not Approved'; 
$session=createSession('',$smsuser,$smspwd,'');
$applysts=sendMessages($session,'GA MATALE',$applysms,array($supEEsubempMoble),0); // 1 for promotional messages, 0 for normal message 
//$teststs=sendMessages($session,'GA MATALE',$applysms,array('0774896810'),0); // 1 for promotional messages, 0 for normal message 

closeSession($session);
header('Location: dashboard.php'); 
}
?>