<?php
session_start();
require_once("../../db/databaseConnection.php");

$email=mysqli_real_escape_string($conn,($_POST['email']));
$password=mysqli_real_escape_string($conn,($_POST['password']));
$type=mysqli_real_escape_string($conn,($_POST['type']));
$program=mysqli_real_escape_string($conn,($_POST['program']));
$fullname=mysqli_real_escape_string($conn,($_POST['fullname']));
$code=mysqli_real_escape_string($conn,($_POST['code']));
$phone=mysqli_real_escape_string($conn,$_POST['phone']);

if(checkExist($email,$conn)==false){
$save = "INSERT INTO verifytbl(name,email,password,phone,type,program,code)
VALUES
('$fullname','$email','$password','$phone','$type','$program','$code')";
$success=mysqli_query($conn,$save);
$_SESSION['username'] = $email;
//addPath($email);

echo "success";

}else echo "exist";

function checkExist($email,$conn){
$sql=mysqli_query($conn,"SELECT * FROM usertbl WHERE email='$email'");
$exist= mysqli_num_rows($sql);
if($exist>0)return true;
else return false;
}
function addPath($username){
$newfilepath = '../../uploads/'.$username."/";
if (!mkdir($newfilepath, 0755, true)) {
die('Failed to create folders...');
}
}

?>
