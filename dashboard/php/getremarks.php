<?php

session_start();
require_once("../../db/databaseConnection.php");
 $request_id=mysqli_real_escape_string($conn,$_POST['request_id']);
 $type=mysqli_real_escape_string($conn,$_POST['type']);
 $response=array();
 

 
 


  $sql=mysqli_query($conn,"SELECT * FROM remarkstbl  WHERE request_id='$request_id' AND type='$type' ");
  while($row = mysqli_fetch_assoc($sql)){

	 
	$id= $row['id'];
	$remarks= $row['remarks'];
	$date_= $row['date_'];
	$status= $row['status'];
 

  $response[]=array(
				  "id"=>($id),
				  "remarks"=>($remarks),
				  "date_"=>($date_),
				  "status"=>($status) 
				  );
  }
 
 
 
 echo json_encode($response);
   
 
?>
