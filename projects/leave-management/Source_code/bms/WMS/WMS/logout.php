<?php
session_start(); 
include('includes/connectiondb.php');
date_default_timezone_set('Asia/Colombo');
$curdate=date('Y-m-d H:i:s');
$logID=$_SESSION['logID'];
$logout=mysqli_query($conn,"UPDATE log_file SET logout_time='$curdate' WHERE id='$logID'");
//echo $logID;

$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 60*60,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
unset($_SESSION['alogin']);
session_destroy(); // destroy session

header("location:index.php"); 
?>

