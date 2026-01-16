<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $response=array();
 $username=$_SESSION['username'];
// $username="rebanclifffajardo@gmail.com";





  $sql=mysqli_query($conn,"SELECT * FROM booktbl  WHERE username='$username' GROUP BY title ");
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
  $doc_type= $row['doc_type'];
  $response[]=array("username"=>($username),
				  "id"=>($id),
				  "title"=>($title),
				  "author"=>($author),
				  "publishdate"=>($publishdate),
				  "abstracttext"=>($abstracttext),
				  "username"=>($username),
				  "usercode"=>($usercode),
				  "turnitin"=>($turnitin),
				  "fulldocument"=>($fulldocument),
				  "doc_type"=>($doc_type),
				  "date_"=>($date_)
				  );
  }



 echo json_encode($response);


?>
