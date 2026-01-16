<?php
session_start();
require_once("../../db/databaseConnection.php");

$title=mysqli_real_escape_string($conn,($_POST['title']));
$author=mysqli_real_escape_string($conn,($_POST['author']));
$publishdate=mysqli_real_escape_string($conn,($_POST['publishdate']));
$abstracttext=mysqli_real_escape_string($conn,($_POST['abstracttext']));
$doc_type=mysqli_real_escape_string($conn,($_POST['doc_type']));
$username=mysqli_real_escape_string($conn,($_POST['username']));


$usercode = ($username).'-'.(md5(rand(100, 200)));
date_default_timezone_set('Asia/Manila');
$date_=date('Y-m-d');

class User
{
    public $name;
    public $type;
}

$program=getProgramId($conn,$username);


if($title<>"" && $author<>"" && $publishdate<>"" && $abstracttext<>"" && $username<>""){
  $save = "INSERT INTO uploadtbl(title,author,publishdate,abstracttext,username,usercode,turnitin,fulldocument,doc_type,status,progress,date_,date_app,program)
  VALUES('$title','$author','$publishdate','$abstracttext','$username','$usercode','','','$doc_type','pending','20','$date_','','$program') ";
  $success=mysqli_query($conn,$save);

if ($success) {
echo $usercode;
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}



addadminnotif($username,$conn);

}else{
echo "error";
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
  function getProgramId($conn,$email){
  $id="";
   $sql=mysqli_query($conn,"SELECT progtbl.id,usertbl.email FROM usertbl INNER JOIN progtbl ON usertbl.program=progtbl.label WHERE usertbl.email='$email' ");
  while($row = mysqli_fetch_assoc($sql)){
	$id=$row['id'];
  }

  return $id;


 }



function addadminnotif($username,$conn){
	$userDet = getUserDetails($username,$conn);
	$name = $userDet->name;



	date_default_timezone_set('Asia/Manila');
	$date_=date('Y-m-d');
	$datetime_=date('Y-m-d  H:i:s');
	$time_=date('H:i:s');
	$type="archive";
	$title="New Archive Request";
	$content=$name." uploaded a document for archive.";
	$status="pending";


	$save = "INSERT INTO adminnotiftbl(request_id,type,title,content,date_,time_,datetime_,username,status)
	VALUES
	('0','$type','$title','$content','$date_','$time_','$datetime_','$username','$status')";
	$success=mysqli_query($conn,$save);

  $date_log = date('Y-m-d g:i A');
  $task = "Uploaded a document";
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
