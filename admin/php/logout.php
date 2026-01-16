<?php
session_start();
 $_SESSION['username']='';
 $_SESSION['type']='';
 $_SESSION['name']='';
if($_SESSION['username']=="")
{
		header("location: ../../register/admin.php");
}

?>
