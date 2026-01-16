<?php
session_start();
require_once("../../db/databaseConnection.php");

$programname=mysqli_real_escape_string($conn,$_POST['programname']);
$departmentname=mysqli_real_escape_string($conn,$_POST['departmentname']);


if($programname<>""){

	if(checkExist($programname)==false){
         $save = "INSERT INTO progtbl(label,department)
        VALUES
        ('$programname','$departmentname')";
        $success=mysqli_query($conn,$save);

        echo "success";
	}else{
		echo "exist";
	}
}else{
		echo "invalid";
}


 function checkExist($programname){
	 global $conn;
$sql=mysqli_query($conn,"SELECT * FROM progtbl WHERE label='$programname'");
$exist= mysqli_num_rows($sql);
if($exist>0)return true;
else return false;
}
?>
