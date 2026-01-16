<?php
session_start();
require_once("../../db/databaseConnection.php");
$filename = $_FILES['file']['name'];
$filename1 = $_FILES['file1']['name'];

/* Getting file name */
$usercode = mysqli_real_escape_string($conn,$_POST['usercode']);
$username = mysqli_real_escape_string($conn,$_POST['username']);

$fileType = pathinfo($filename, PATHINFO_EXTENSION);
$fileType1 = pathinfo($filename1, PATHINFO_EXTENSION);

/* Location */
$location = "../uploads";
$uploadOk = 1;
$concat = "../../";

$file_path = "uploads";
 
	/*
$name = md5(rand(100, 150));
	$ext = explode('.', $_FILES['file']['name']);
	$filename = $name . '.' . $ext[1];
	$location = '../document_upload/' . $filename; //change this directory
*/
			$ext = explode('.', $_FILES['file']['name']);
			$ext1 = explode('.', $_FILES['file1']['name']);

		$location=gencodefile($ext,$username);
		$location1=gencodefile($ext1,$username);

mysqli_query($conn,"UPDATE uploadtbl set turnitin='$location',fulldocument='$location1'  WHERE usercode='$usercode'  AND username='$username'  ");
  
   /* Upload file */
   if(move_uploaded_file($_FILES['file']['tmp_name'],($concat.$location)) &&
   move_uploaded_file($_FILES['file1']['tmp_name'],($concat.$location1)) ){
	   
	 echo "1";
   }else{
	  echo "0";  
   }
 
 
function gencodefile($ext,$username)
   {
	$name = md5(rand(100, 200));
	$filename = $name . '.' . $ext[1];
	$location = 'uploads/'.$username.'/'.$filename; //change this directory
      return $location;
}
 
?>

