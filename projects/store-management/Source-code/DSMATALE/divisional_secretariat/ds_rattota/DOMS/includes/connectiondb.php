<?php
//$servername = "localhost";
//$username = "rajadhan_wimal";
//$password = "wimal#519";
//$database="rajadhan_doms";
$servername = "localhost";
$username = "root";
$password = "";
$database="ds_ratt_doms";

 
// Create connection
 $conn= mysqli_connect($servername, $username, $password, $database);
$conn -> set_charset("utf8");
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

?>