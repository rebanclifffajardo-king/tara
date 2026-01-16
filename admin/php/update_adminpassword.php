<?php
session_start();
require_once("../../db/databaseConnection.php");

$current_password=mysqli_real_escape_string($conn,$_POST['current_password']);
$new_password=mysqli_real_escape_string($conn,$_POST['new_password']);
$username=mysqli_real_escape_string($conn,$_POST['username']);


if($username<>"" && $current_password<>"" && $new_password<>""){
 if(getPassword($username,$current_password)){

mysqli_query($conn,"UPDATE admintbl SET  password='$new_password'  WHERE email='$username'");		
echo "success";
 }else{
	 echo "Invalid Password!";
 }
}else{
	echo "Empty Fields!";
}
	

function getPassword($username,$current_password){
 global $conn;
 $sql=mysqli_query($conn,"SELECT * FROM admintbl WHERE email='$username'");
  $row = mysqli_fetch_assoc($sql);

	$password=$row['password'];
	 
	 if($current_password==$password) return true;
	 if($current_password<>$password) return false;
	 

  }
 
 
 
?>
