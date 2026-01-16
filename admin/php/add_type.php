<?php
session_start();
require_once("../../db/databaseConnection.php");

$typename=mysqli_real_escape_string($conn,$_POST['typename']);
 

if($typename<>""){
	
	if(checkExist($typename)==false){
         $save = "INSERT INTO regtbl(label)
        VALUES
        ('$typename')";
        $success=mysqli_query($conn,$save);
	 
        echo "success";
	}else{
		echo "exist";
	}
}else{
		echo "invalid";
}
 
 
 function checkExist($typename){
	 global $conn;
$sql=mysqli_query($conn,"SELECT * FROM regtbl WHERE label='$typename'");
$exist= mysqli_num_rows($sql);
if($exist>0)return true;
else return false;
}
?>
