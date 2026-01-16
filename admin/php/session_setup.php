<?php
session_start();
 
if($_SESSION['username']=="" || $_SESSION['type']=="" || $_SESSION['type']<>"admin")
{
	header("location: ../register/index.html");
}
 
?>