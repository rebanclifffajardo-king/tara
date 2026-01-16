<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $response=array();
 $username=$_SESSION['username'];

  $sql=mysqli_query($conn,"SELECT * FROM uploadtbl WHERE username='$username'");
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
	$status= $row['status'];
	$progress= $row['progress'];
	$date_= $row['date_'];
	$date_app= $row['date_app'];
  $doc_type= $row['doc_type'];


  $response[]=array("username"=>($username),
				  "id"=>($id),
				  "title"=>($title),
				  "author"=>($author),
				  "publishdate"=>($publishdate),
				  "date_"=>($date_),
				  "date_app"=>($date_app),
				  "abstracttext"=>($abstracttext),
				  "username"=>($username),
				  "usercode"=>($usercode),
				  "turnitin"=>($turnitin),
				  "fulldocument"=>($fulldocument),
				  "status"=>($status),
				  "doc_type"=>($doc_type),
				  "progress"=>($progress)
				  );
  }

 echo json_encode($response);


?>
