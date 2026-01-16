<?php
session_start();
require_once("../../db/databaseConnection.php");

$id=mysqli_real_escape_string($conn,$_POST['id']);
$username=$_SESSION['username'];
date_default_timezone_set('Asia/Manila');
$date_=date('Y-m-d');
$expiration=getExpiration($conn);


class User
{
    public $name;
    public $type;

}


if(checkExistRequest($id,$conn)==false) {

         $save = "INSERT INTO accesstbl(book_id,date_req,expiration,status,username)
        VALUES
        ('$id','$date_','$expiration','pending','$username')";
        $success=mysqli_query($conn,$save);

        echo "success";

		addadminnotif($username,$conn);
}else{
	echo "exist";
}


	function checkExistRequest($id,$conn){
		$sql=mysqli_query($conn,"SELECT * FROM accesstbl WHERE book_id='$id' AND status='pending'");
		$exist= mysqli_num_rows($sql);
		if($exist>0)return true;
		else return false;
	}
	function getExpiration($conn){
		$sql=mysqli_query($conn,"SELECT * FROM expirationtbl");
		$row = mysqli_fetch_assoc($sql);
		$days=$row['days'];
		return $days;
	}




  function addadmincountnotif($conn){
   $sql=mysqli_query($conn,"SELECT * FROM admintbl");
  while($row = mysqli_fetch_assoc($sql)){
	$email=$row['email'];
	$save = "INSERT INTO countnotiftbl(username)
	VALUES
	('$email')";
	$success=mysqli_query($conn,$save);

  }


 }



function addadminnotif($username,$conn){
	$userDet = getUserDetails($username,$conn);
	$name = $userDet->name;



	date_default_timezone_set('Asia/Manila');
	$date_=date('Y-m-d');
	$datetime_=date('Y-m-d H:i:s');
	$time_=date('H:i:s');
	$type="access";
	$title="New Access Request";
	$content=$name." requested a document for access.";
	$status="pending";


	$save = "INSERT INTO adminnotiftbl(request_id,type,title,content,date_,time_,datetime_,username,status)
	VALUES
	('0','$type','$title','$content','$date_','$time_','$datetime_','$username','$status')";
	$success=mysqli_query($conn,$save);


  $date_log = date('Y-m-d g:i A');
  $task = "Requested a document for access.";
  $type= $userDet->type;
  $save = "INSERT INTO logtbl(name,username,date_,task,type)
  VALUES
  ('$name','$username','$date_log','$task','$type')";
  $success=mysqli_query($conn,$save);

	 addadmincountnotif($conn);
 }

  function getUserDetails($email,$conn){
	    $userDet = new User();

		$sql=mysqli_query($conn,"SELECT * FROM usertbl  WHERE email='$email' ");
		$row = mysqli_fetch_assoc($sql);
		$name= $row['name'];
		$type= $row['type'];

		$userDet->name = $name;
		$userDet->type = $type;

		 return $userDet;
  }
?>
