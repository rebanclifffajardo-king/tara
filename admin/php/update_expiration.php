<?php
session_start();
require_once("../../db/databaseConnection.php");

$maxdays=mysqli_real_escape_string($conn,$_POST['maxdays']);

 

if($maxdays<>"" && $maxdays<>0 ){
mysqli_query($conn,"UPDATE expirationtbl SET  days='$maxdays' ");
			
echo "success";
}else{
echo "empty";	
}
 
?>
