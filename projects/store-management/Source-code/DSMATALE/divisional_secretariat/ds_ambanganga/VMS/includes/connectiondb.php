<?php
$servername = "localhost";
$username = "root";
$password = "";
$database="ds_ambanganga";

 
// Create connection
 $con= mysqli_connect($servername, $username, $password, $database);
$con -> set_charset("utf8");
// Check connection
if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

?>