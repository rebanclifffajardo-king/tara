<?php

session_start();
require_once("../../db/databaseConnection.php");

 $response=array();






$sql=mysqli_query($conn,"SELECT * FROM uploadtbl  WHERE   status='pending' ");
$count = mysqli_num_rows($sql);

$sql1=mysqli_query($conn,"SELECT * FROM accesstbl  WHERE   status='pending' ");
$count1 = mysqli_num_rows($sql1);

$sql2=mysqli_query($conn,"SELECT * FROM booktbl  ");
$count2 = mysqli_num_rows($sql2);

$response[]=array(
        "arch_notif"=>($count),
        "acc_notif"=>($count1),
        "book_notif"=>($count2)
        );

   echo json_encode($response);


?>
