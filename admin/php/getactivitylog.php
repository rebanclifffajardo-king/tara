<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $type=mysqli_real_escape_string($conn,$_POST['type']);
 $response=array();

// $username="rebanclifffajardo@gmail.com";





  $sql=mysqli_query($conn,"SELECT * FROM logtbl WHERE type='$type' ORDER BY id DESC ");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$name= $row['name'];
	$username= $row['username'];
	$date_= $row['date_'];
	$task= $row['task'];


  $response[]=array(
				  "id"=>($id),
				  "name"=>($name),
				  "username"=>($username),
				  "date_"=>($date_),
				  "task"=>($task)
				  );
  }



 echo json_encode($response);


?>
