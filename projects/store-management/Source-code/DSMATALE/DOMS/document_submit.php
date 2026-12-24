<?php
  include('includes/config.php');
include('includes/connectiondb.php');
  
$goal='';
$leadership='';
$manipulation='';
$target_group='';
$description='';

if(isset($_POST['SubmitDoc'])){
   $eventID=intval($_GET['EID']);
    
    $goal=$_POST['goal'];
    $leadership=$_POST['leadership'];
    $manipulation=$_POST['manipulation'];
    $target_group=$_POST['targetgroup'];
    $description=$_POST['description'];

     $update=mysqli_query($conn,"UPDATE do_events SET goal='$goal',leadership='$leadership',manipulation='$manipulation',target_group='$target_group',description='$description',status='2' WHERE id='$eventID'");
       

    for($i=0;$i<count($_FILES["uploadFile"]["name"]);$i++)
	{
        
		$uploadfile=$_FILES["uploadFile"]["tmp_name"][$i];
		$file=$_FILES["uploadFile"]["name"][$i];
		$folder="assets/uploads/";

          if(!empty($file)){
       
        $insert = mysqli_query($conn,"INSERT INTO do_images(event_id,file_name) VALUES('".$eventID."','".$file."')");
		move_uploaded_file($_FILES["uploadFile"]["tmp_name"][$i], "$folder".$_FILES["uploadFile"]["name"][$i]);
	}
    }
    
    header('Location:dashboard.php');
} 
?>