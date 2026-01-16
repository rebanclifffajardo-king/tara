<?php
session_start();
require_once("../../db/databaseConnection.php");
 $username=$_SESSION['username'];
mysqli_query($conn,"DELETE  FROM  countnotiftbl  WHERE username='$username'");
echo "success";

 
?>
