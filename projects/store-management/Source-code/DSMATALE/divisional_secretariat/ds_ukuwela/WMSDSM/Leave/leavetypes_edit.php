<?php
//include('includes/config.php');
// include('includes/connectiondb.php');
$connect = new PDO("mysql:host=localhost;dbname=pmsds", "root", "");

$method = $_SERVER['REQUEST_METHOD'];

if($method == 'GET')
{
 $data = array(
  ':LeaveType'   => "%" . $_GET['LeaveType'] . "%",
  ':Description'   => "%" . $_GET['Description'] . "%"
 );
// $query = "SELECT * FROM tblleavetype WHERE LeaveType LIKE :LeaveType AND Description LIKE:Description ORDER BY id DESC";
 
 $query = "SELECT * FROM tblleavetype WHERE LeaveType LIKE :LeaveType AND Description LIKE :Description ORDER BY id DESC";

 $statement = $connect->prepare($query);
 $statement->execute($data);
 $result = $statement->fetchAll();
 foreach($result as $row)
 {
  $output[] = array(
   'id'    => $row['id'],   
   'LeaveType'  => $row['LeaveType'],
   'Description'   => $row['Description']
  );
 }
 header("Content-Type: application/json");
 echo json_encode($output);
}

if($method == "POST")
{
 $data = array(
  ':LeaveType'  => $_POST['LeaveType'],
  ':Description'   => $_POST['Description']
 );

 $query = "INSERT INTO tblleavetype (LeaveType, Description) VALUES (:LeaveType, :Description)";
 $statement = $connect->prepare($query);
 $statement->execute($data);
}

//if($method == 'PUT')
//{
// parse_str(file_get_contents("php://input"), $_PUT);
// $data = array(
//  ':id'   => $_PUT['id'],
//  ':LeaveType'  => $_PUT['LeaveType'],
//  ':Description'   => $_PUT['Description']
// );
// $query = "UPDATE tblleavetype 
// SET LeaveType = :LeaveType, 
// Description = :Description
// WHERE id  =:id";
// $statement = $connect->prepare($query);
// $statement->execute($data);
//}
//
//if($method == "DELETE")
//{
// parse_str(file_get_contents("php://input"), $_DELETE);
// $query = "DELETE FROM tblleavetype WHERE id = '".$_DELETE["id"]."'";
// $statement = $connect->prepare($query);
// $statement->execute();
//}

?>