<?php

session_start();
require_once("../../db/databaseConnection.php");
 $searchinput=mysqli_real_escape_string($conn,$_POST['searchinput']);
 $id=mysqli_real_escape_string($conn,$_POST['id']);
  

 

 $response=array();
 
 if($searchinput<>""){
 
  $sql=mysqli_query($conn,"SELECT * FROM booktbl WHERE id<>'$id' AND (
					title LIKE '%$searchinput%' OR
					author LIKE '%$searchinput%' OR
					publishdate LIKE '%$searchinput%' OR
					abstracttext LIKE '%$searchinput%' )
					");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$title= $row['title'];
	$author= $row['author'];
	$publishdate= $row['publishdate'];
	$abstracttext= $row['abstracttext'];
	$username= $row['username'];
	$usercode= $row['usercode'];
	$turnitin= $row['turnitin'];
	$fulldocument= $row['fulldocument'];
	$date_= $row['date_'];
	$publishdate= date_create($publishdate);
	$publishyear=date_format($publishdate,"Y");
	$publishmonth=date_format($publishdate,"F, Y");
	

	 
	 
  $response[]=array(
				  "id"=>($id),
				  "title"=>($title),
				  "author"=>($author),
				  "publishdate"=>($publishdate),
				  "publishyear"=>($publishyear),
				  "publishmonth"=>($publishmonth),
				  "username"=>($username),
				  "usercode"=>($usercode),
				  "turnitin"=>($turnitin),
				  "fulldocument"=>($fulldocument), 
				  "date_"=>($date_)
				  );
	 			  
  }
 
 }
 
 echo json_encode($response);
 
 
 
?>
