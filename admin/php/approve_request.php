<?php
session_start();
require_once("../../db/databaseConnection.php");

$id=mysqli_real_escape_string($conn,$_POST['id']);

class User
{
    public $username;

}

date_default_timezone_set('Asia/Manila');
$date_today=date('Y-m-d');

mysqli_query($conn,"UPDATE uploadtbl SET status='approved',date_app='$date_today' WHERE id='$id'");
getBookDetails($id);
addremarks($id);
addnotif($id);

echo "success";


 function getBookDetails($id){
	 global $conn;
	$sql=mysqli_query($conn,"SELECT * FROM uploadtbl WHERE id='$id'");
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
	if(checkExistBook($title,$author,$username)==false) addBook($title,$author,$publishdate,$abstracttext,$username,$usercode,$turnitin,$fulldocument);


  }

 }

 function addBook($title,$author,$publishdate,$abstracttext,$username,$usercode,$turnitin,$fulldocument){
	global $conn;
	date_default_timezone_set('Asia/Manila');
	$date_=date('Y-m-d');

	 $save = "INSERT INTO booktbl(title,author,publishdate,abstracttext,username,usercode,turnitin,fulldocument,date_)
        VALUES
        ('$title','$author','$publishdate','$abstracttext','$username','$usercode','$turnitin','$fulldocument','$date_')";
        $success=mysqli_query($conn,$save);



 }


 function addremarks($id){
	 global $conn;
	date_default_timezone_set('Asia/Manila');
	$date_=date('Y-m-d');

	$save = "INSERT INTO remarkstbl(request_id,remarks,date_,status,type)
	VALUES
	('$id','Document approved.','$date_','approved','archive')";
	$success=mysqli_query($conn,$save);

 }

  function addnotif($request_id){
	  global $conn;
	date_default_timezone_set('Asia/Manila');
	$date_=date('Y-m-d');
	$datetime_=date('Y-m-d  H:i:s');
	$time_=date('H:i:s');
	$type="archive";
	$title="Archive Request Approved";
	$content="Your archive request has been approved.";
	$status="approved";

	$userDet = getUserDetails($request_id);
	$username = $userDet->username;


	$save = "INSERT INTO notiftbl(request_id,type,title,content,date_,time_,datetime_,username,status)
	VALUES
	('$request_id','$type','$title','$content','$date_','$time_','$datetime_','$username','$status')";
	$success=mysqli_query($conn,$save);
	 addcountnotif($username);
 }

  function getUserDetails($id){
	    $userDet = new User();
		global $conn;
		$sql=mysqli_query($conn,"SELECT * FROM uploadtbl WHERE id='$id' ");
		$row = mysqli_fetch_assoc($sql);
		$username= $row['username'];

		$userDet->username = $username;

		 return $userDet;
  }
   function addcountnotif($username){
 global $conn;
	$save = "INSERT INTO countnotiftbl(username)
	VALUES
	('$username')";
	$success=mysqli_query($conn,$save);



 }
 	function checkExistBook($title,$author,$username){
		global $conn;
		$sql=mysqli_query($conn,"SELECT * FROM booktbl WHERE title='$title' AND author='$author' AND username='$username'");
		$exist= mysqli_num_rows($sql);
		if($exist>0)return true;
		else return false;
	}
?>
