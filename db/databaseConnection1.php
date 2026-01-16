<?php
	$con = mysql_connect("localhost","root","");
	if(!$con) {
		die('Failed to connect to server: ' . mysql_error());
	}
	mysql_select_db("taradb",$con);
	
	$db = mysql_select_db("taradb");
	if(!$db) {
		die("Unable to select database");
	}
	/*

	$con = mysql_connect("localhost","liceodedavao","liceodedavao");
	if(!$con) {
		die('Failed to connect to server: ' . mysqli_error());
	}
	mysql_select_db("liceolmsdb",$con);
	
	$db = mysql_select_db("liceolmsdb");
	if(!$db) {
		die("Unable to select database");
	}
*/

?>
