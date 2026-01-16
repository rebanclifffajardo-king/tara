<?php
session_start();
require_once("../../db/databaseConnection.php");

$name=mysqli_real_escape_string($conn,$_POST['name']);
$type=mysqli_real_escape_string($conn,$_POST['type']);
$email=mysqli_real_escape_string($conn,$_POST['username']);


if(checkExist($email)==false){
$save = "INSERT INTO admintbl(name,email,password,type)
VALUES
('$name','$email','$email','$type')";
$success=mysqli_query($conn,$save);	
 

echo "success";

}else echo "exist";




 function checkExist($email){
	 global $conn;
$sql=mysqli_query($conn,"SELECT * FROM admintbl WHERE email='$email'");
$exist= mysqli_num_rows($sql);
if($exist>0)return true;
else return false;
}
?>
