<?php
session_start();
require_once("../../db/databaseConnection.php");

$username=mysqli_real_escape_string($conn,$_POST['username']);

	if (!$_FILES['file']['error']) {
	$name = md5(rand(100, 200));
	$ext = explode('.', $_FILES['file']['name']);
	$filename = $name. '.' . $ext[1];
	$destination = 'uploads/'.$username.'/'. $filename; //change this directory
	$location = $_FILES["file"]["tmp_name"];
	move_uploaded_file($location, '../../'.$destination);


	mysqli_query($conn,"UPDATE usertbl  SET picture='$destination'  WHERE email='$username'");	
	echo "success";
	}
	else
	{
	echo "0"; }
 
?>
