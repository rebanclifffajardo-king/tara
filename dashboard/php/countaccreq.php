<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);
 $response=array();
 $username=$_SESSION['username'];
 //$username="rebanclifffajardo@gmail.com";

 
 


$sql=mysqli_query($conn,"SELECT * FROM accesstbl   WHERE username='$username' AND status='pending' ");
$count = mysqli_num_rows($sql);
echo $count;



   
 
?>
