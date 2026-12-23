<?php 
include_once('ESMSWS.php');
include_once('pass.php');
$ali='GA Matale';
$sms='message';
$phone='0774896810';
echo $smsuser;

////$st= serviceTest("","esmsusr_13tn","Wim@l#413","");
////print_r($st);

function sendsms($sms,$phone,$smsuser,$smspwd){
    $session=createSession('',$smsuser,$smspwd,'');
//$sts=sendMessages($session,'GA MATALE',$sms,array('0774896810'),0); // 1 for promotional messages, 0 for normal message
$sts=sendMessages($session,$ali,$sms,array($phone),0); // 1 for promotional messages, 0 for normal message
    print_r($sts);
closeSession($session);
}


sendsms($sms,$phone,$smsuser,$smspwd);
?>