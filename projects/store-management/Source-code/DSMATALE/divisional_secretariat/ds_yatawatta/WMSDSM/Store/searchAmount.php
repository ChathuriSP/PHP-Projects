<?php
    $Item=$_GET['Itemid'];
    $Qty=$_GET['qty'];
include('includes/connectiondb.php');

mysqli_set_charset($conn,"utf8");
$queryvi=mysqli_query($conn,"select * from tblstores_receive_items where item_id='$Item'");
$fech_rowvi=mysqli_fetch_array($queryvi);

$itemVal=$fech_rowvi['rate'];

$totalVal=$itemVal*$Qty;

//echo $totalVal;
echo number_format($totalVal,2);
?>
