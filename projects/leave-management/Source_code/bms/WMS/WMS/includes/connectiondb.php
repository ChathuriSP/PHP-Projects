<?php
$servername = "localhost";
$username = "ssbmatal";
$password = "+2A82PNmstvX7;";
$database="ssbmatal_ssb";

 
// Create connection
 $conn= mysqli_connect($servername, $username, $password, $database);
$conn -> set_charset("utf8");
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

?>