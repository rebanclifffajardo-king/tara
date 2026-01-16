<?php
session_start();
require_once("../../db/databaseConnection.php");

$id=mysqli_real_escape_string($conn,$_POST['id']);
mysqli_query($conn,"UPDATE uploadtbl SET status='cancelled' WHERE id='$id'");
echo "success";

 
?>
