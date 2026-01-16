<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $rid=mysqli_real_escape_string($conn,$_POST['rid']);
 $sessusername=$_SESSION['username'];
 $sesstype=$_SESSION['type'];
 $allow="no";

 $response=array();


  $sql=mysqli_query($conn,"SELECT * FROM booktbl WHERE id='$id'");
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
	$doc_type= $row['doc_type'];
  $program= getProgram($username,$conn);

	$date_= $row['date_'];
	$publishdate= date_create($publishdate);
	$publishyear=date_format($publishdate,"Y");
	$publishmonth=date_format($publishdate,"F, Y");

	if($sessusername==$username)$allow="yes";
	if($sessusername<>$username)$allow="no";
	if(allowedAccess($rid,$conn)==true)$allow="yes";
  if($sesstype=="admin") $allow="yes";

  $response[]=array(
				  "id"=>($id),
				  "title"=>($title),
				  "author"=>($author),
				  "publishdate"=>($publishdate),
				  "publishyear"=>($publishyear),
				  "publishmonth"=>($publishmonth),
				  "abstracttext"=>($abstracttext),
				  "username"=>($username),
				  "usercode"=>($usercode),
				  "turnitin"=>($turnitin),
				  "fulldocument"=>($fulldocument),
				  "doc_type"=>($doc_type),
				  "program"=>($program),
				  "date_"=>($date_),
				  "allow"=>($allow)
				  );

  }



 echo json_encode($response);

  function allowedAccess($request_id,$conn){

	$sql=mysqli_query($conn,"SELECT * FROM accesstbl WHERE id='$request_id' AND status='approved' ");
	$numrows = mysqli_num_rows($sql);
	if($numrows>0)return true;
	else return false;

	}


  function getProgram($email,$conn){
  $program="";

  $sql=mysqli_query($conn,"SELECT * FROM usertbl  WHERE email='$email' ");
  $row = mysqli_fetch_assoc($sql);
  $program= $row['program'];
  return $program<>null? $program:'';

  }

?>
