<?php
session_start();
require_once("../../db/databaseConnection.php");

$email=mysqli_real_escape_string($conn,$_POST['email']);
$password=mysqli_real_escape_string($conn,$_POST['password']);

$sql=mysqli_query($conn,"SELECT * FROM usertbl WHERE email='$email' and password='$password'");
$exist= mysqli_num_rows($sql);
if($exist>0){
$row = mysqli_fetch_assoc($sql);
$name=$row['name'];

  $_SESSION['username'] = $email;
  $_SESSION['name_full'] = $name;
  $_SESSION['name'] =strtok($name, " ");
  $_SESSION['type'] = "regular";

  date_default_timezone_set('Asia/Manila');
  $date_log = date('Y-m-d g:i A');
  $task = "Logged to the System";
  $name= $_SESSION['name'];
  $type= $_SESSION['type'];
  $username= $_SESSION['username'];
  $save = "INSERT INTO logtbl(name,username,date_,task,type)
  VALUES
  ('$name','$username','$date_log','$task','$type')";
  $success=mysqli_query($conn,$save);



  echo "success";
}
else{
  echo "invalid";
}

?>
