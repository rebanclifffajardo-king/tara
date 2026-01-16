<?php
session_start();

if($_SESSION['username']=="" || $_SESSION['type']=="" || $_SESSION['type']<>"regular")
{
	header("location: ../register/login.php");
}

?>
