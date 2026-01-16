<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $response=array();
 $username=$_SESSION['username'];
 //$username="rebanclifffajardo@gmail.com";





  $sql=mysqli_query($conn,"SELECT * FROM usertbl WHERE email='$username' ");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$name= $row['name'];
	$email= $row['email'];
	$password= $row['password'];
	$type= $row['type'];
	$program= $row['program'];
	$phone= $row['phone'];
	$picture= $row['picture'];
		if($picture=="")$picture="img/user_avatar1.png";
		if($picture<>"")$picture="../".$picture;



  $response[]=array("username"=>($username),
				  "id"=>($id),
				  "name"=>($name),
				  "email"=>($email),
				  "password"=>($password),
				  "type"=>($type),
				  "program"=>($program),
				  "phone"=>($phone),
				  "picture"=>($picture)
				  );
  }



 echo json_encode($response);


?>
