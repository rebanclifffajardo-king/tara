<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $response=array();
 $username=$_SESSION['username'];

class Name
{
    public $user_id;
    public $name;
    public $type;
    public $program;
    public $picture;

}


  $sql=mysqli_query($conn,"SELECT * FROM uploadtbl ");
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

	$userDet = getUserDetails($username,$conn);
	$user_id = $userDet->user_id;
	$name = $userDet->name;
	$type = $userDet->type;
	$program = $userDet->program;
	$picture = $userDet->picture;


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
				  "progress"=>($progress),
				  "user_id"=>($user_id),
				  "name"=>($name),
				  "type"=>($type),
				  "program"=>($program),
				  "picture"=>($picture)
				  );
  }

 echo json_encode($response);


  function getUserDetails($username,$conn){
	    $userDet = new Name();
		global $conn;
		$sql=mysqli_query($conn,"SELECT * FROM usertbl WHERE email='$username' ");
		$row = mysqli_fetch_assoc($sql);

		$id=$row['id'];
		$name= $row['name'];
		$email= $row['email'];
		$password= $row['password'];
		$type= $row['type'];
		$program= $row['program'];
		$picture= $row['picture'];
		if($picture=="")$picture="../img/no-image.png";
		if($picture<>"")$picture="../".$picture;


		$userDet->user_id = $id;
		$userDet->name = $name;
		$userDet->type = $type;
		$userDet->program = $program;
		$userDet->picture = $picture;


		 return $userDet;
  }
?>
