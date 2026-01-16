<?php

session_start();
require_once("../../db/databaseConnection.php");
 
 $response=array();
  
  $sql=mysqli_query($conn,"SELECT * FROM progtbl ");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$label=$row['label'];
	 

  $response[]=array(
				  "id"=>($id),
				  "program"=>($label) 
				  );
  }
 
 
 
 echo json_encode($response);
   
?>
