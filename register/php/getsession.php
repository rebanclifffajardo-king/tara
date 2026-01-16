<?php
session_start();

$session=($_POST['session']);
$username = $_SESSION['username'];
//$username = "1123";
//$username = "";
if($username=="") echo "expired";
else echo $username;



?>
