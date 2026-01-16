<?php
session_start();

require_once("../../db/databaseConnection.php");

$email=mysqli_real_escape_string($conn, $_POST['email']);
$password=mysqli_real_escape_string($conn, $_POST['password']);


$sql = mysqli_query($conn,"SELECT * FROM admintbl WHERE email='$email' and password='$password'");
$exist = mysqli_num_rows($sql);


if($exist>0){

  $row = mysqli_fetch_assoc($sql);
  $name=$row['name'];

  $_SESSION['username'] = $email;
  $_SESSION['name'] = $name;
  $_SESSION['name_full'] = $name;
  $_SESSION['type'] = "admin";
  echo "success";
}
else{
  echo "invalid";
}

mysqli_close($conn);


?>
