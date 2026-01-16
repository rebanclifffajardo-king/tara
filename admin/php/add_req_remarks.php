<?php
session_start();
require_once("../../db/databaseConnection.php");

$id=mysqli_real_escape_string($conn,$_POST['id']);
$remarks=mysqli_real_escape_string($conn,($_POST['remarks']));
$status=mysqli_real_escape_string($conn,($_POST['status']));
date_default_timezone_set('Asia/Manila');
$date_=date('Y-m-d');
 

if($id<>"" && $remarks<>""){
         $save = "INSERT INTO remarkstbl(request_id,remarks,date_,status,type)
        VALUES
        ('$id','$remarks','$date_','$status','archive')";
        $success=mysqli_query($conn,$save);
	 
		
        echo "success";
}else{
		echo "invalid";
}
 
?>
