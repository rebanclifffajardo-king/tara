<?php
session_start();
require_once("../../db/databaseConnection.php");

$name=mysqli_real_escape_string($conn,$_POST['name']);
$type=mysqli_real_escape_string($conn,$_POST['type']);
$program=mysqli_real_escape_string($conn,$_POST['program']);
$phone=mysqli_real_escape_string($conn,$_POST['phone']);
$username=mysqli_real_escape_string($conn,$_POST['username']);

if($username<>"" && $name<>""&& $type<>""&& $program<>""){
mysqli_query($conn,"UPDATE usertbl SET  name='$name',type='$type',program='$program',phone='$phone' WHERE email='$username'");

echo "success";
}else{
echo "empty";
}

?>
