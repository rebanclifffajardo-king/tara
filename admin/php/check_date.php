<?php

 require_once("../db/databaseConnection.php");
 

	$sql=mysqli_query($conn,"SELECT * FROM accesstbl WHERE status='approved' ");
	while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$book_id=$row['book_id'];
	$expiration= $row['expiration'];
	$date_req= $row['date_req'];
	$date_app= $row['date_app'];
 
	$def_exp = getExpirationDays();
	$no_days = dateDifference($date_app);
	$rem_days = ($def_exp-$no_days);
	
	
	// echo "book_id: ". $book_id."\n"; 
   //  echo "expiration days: ". $rem_days . "/".$def_exp." days left. \n"; 
	 
	 if($rem_days<=0) updateStatus($id);
	 if($rem_days>0) updateExpiration($id,$rem_days);
 
	}
	
	
	function updateStatus($id){
		global $conn;
	mysqli_query($conn,"UPDATE accesstbl SET status='expired' WHERE id='$id' ");
	 
	}	
	function updateExpiration($id,$rem_days){
		global $conn;
	mysqli_query($conn,"UPDATE accesstbl SET expiration='$rem_days' WHERE id='$id' ");

	}
		
	function getExpirationDays(){
		global $conn;
	$days =0;
	$sql=mysqli_query($conn,"SELECT * FROM expirationtbl ");
	$row = mysqli_fetch_assoc($sql);
	$days=$row['days'];
	return $days;

		}

 
	function dateDifference($date_req){
	date_default_timezone_set('Asia/Manila');
	$date_today=date('Y-m-d');
	 
	
	$date1=date('Y-m-d', strtotime($date_today));
	$date2=date('Y-m-d', strtotime($date_req));
	 
	$diff =diff($date1, $date2);
	 
	return $diff;
	 

	}
	
	
	function diff($date1, $date2) {
    $diff = abs(strtotime($date2) - strtotime($date1));
    $years = floor($diff / (365*60*60*24));
    $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
    $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
    return $days;
}
?>