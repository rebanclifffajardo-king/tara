<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $response=array();
 $username=$_SESSION['username'];
 $username="admin";

 
 


  $sql=mysqli_query($conn,"SELECT * FROM admintbl WHERE email='$username' ");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$name= $row['name'];
	$email= $row['email'];
	$password= $row['password'];
	$type= $row['type'];
 
	$picture= $row['picture'];
		if($picture=="")$picture="../img/no-image.png";
		if($picture<>"")$picture="../".$picture;
		 
		 


	$maxdays = getExpirationDays();
	
  $response[]=array("username"=>($username),
				  "id"=>($id),
				  "name"=>($name),
				  "email"=>($email),
				  "password"=>($password),
				  "type"=>($type),
				  "maxdays"=>($maxdays),
				  "picture"=>($picture)
				  );
  }
 
 
 
 echo json_encode($response);
 
   	function getExpirationDays(){
		global $conn;
	$days =0;
	$sql=mysqli_query($conn,"SELECT * FROM expirationtbl ");
	$row = mysqli_fetch_assoc($sql);
	$days=$row['days'];
	return $days;

		}
 
?>
