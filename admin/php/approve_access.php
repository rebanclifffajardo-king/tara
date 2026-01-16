<?php
session_start();
require_once("../../db/databaseConnection.php");


$id=mysqli_real_escape_string($conn,$_POST['id']);

class User
{
    public $username;
 
}

date_default_timezone_set('Asia/Manila');
$date_=date('Y-m-d');

mysqli_query($conn,"UPDATE accesstbl SET status='approved',date_app='$date_' WHERE id='$id'");

addremarks($id);
addnotif($id);
echo "success";

 
 
 function addremarks($id){
	 global $conn;
	date_default_timezone_set('Asia/Manila');
	$date_=date('Y-m-d');
	
	$save = "INSERT INTO remarkstbl(request_id,remarks,date_,status,type)
	VALUES
	('$id','Document approved.','$date_','approved','access')";
	$success=mysqli_query($conn,$save); 
	 
 }
 
  function addnotif($request_id){
	  global $conn;
	date_default_timezone_set('Asia/Manila');
	$date_=date('Y-m-d');
	$datetime_=date('Y-m-d  H:i:s');
	$time_=date('H:i:s');
	$type="access";
	$title="Access Request Approved";
	$content="Your access request has been approved.";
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
		$sql=mysqli_query($conn,"SELECT * FROM accesstbl WHERE id='$id' ");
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
 
 
 
?>
