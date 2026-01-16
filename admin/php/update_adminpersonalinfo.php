<?php
session_start();
require_once("../../db/databaseConnection.php");

$name=mysqli_real_escape_string($conn,$_POST['name']);

$username=mysqli_real_escape_string($conn,$_POST['username']);

if($username<>"" && $name<>"" ){
mysqli_query($conn,"UPDATE admintbl SET  name='$name'  WHERE email='$username'");
			
echo "success";
}else{
echo "empty";	
}
 
?>
