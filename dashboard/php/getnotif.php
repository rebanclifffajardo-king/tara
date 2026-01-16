<?php

session_start();
require_once("../../db/databaseConnection.php");
 $username=$_SESSION['username'];
 $response=array();
  
  $sql=mysqli_query($conn,"SELECT * FROM notiftbl WHERE username='$username' ORDER BY id DESC LIMIT 4 ");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$request_id=$row['request_id'];
	$type=$row['type'];
	$title=$row['title'];
	$content=$row['content'];
	$date_=$row['date_'];
	

	$time_=$row['time_'];
	$time_c= date_create($time_);
	$time_f=date_format($time_c,"h:i A");
	
	$status=$row['status'];
	$datetime_=$row['datetime_'];
	$timedif=timediff($datetime_);
	 

  $response[]=array(
				  "id"=>($id),
				  "request_id"=>($request_id),
				  "type"=>($type),
				  "title"=>($title),
				  "content"=>($content),
				  "date_"=>($date_),
				  "time_"=>($time_f),
				  "status"=>($status),
				  "timedif"=>($timedif)
				  );
  }
  $response[]=array("countnotif"=>(countnotif($username))
					  );
 
 
 echo json_encode($response);
   
   
   
	function countnotif($username){
		global $conn;
	   $sql=mysqli_query($conn,"SELECT * FROM countnotiftbl WHERE username='$username'");
		$numrow = mysqli_num_rows($sql);
		return $numrow;
 
	}
	
	
	function diff($date1, $date2) {
    $diff = abs(strtotime($date2) - strtotime($date1));
    $years = floor($diff / (365*60*60*24));
    $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
    $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
    
    return $days;
	}

function timediff($date_req) {
	date_default_timezone_set('Asia/Manila');
	$date_today=date('Y-m-d H:i:s');
	//$date_old=date("2021-10-24 21:00:00");
	$date_old=date($date_req);
	 
	  
	$date1=strtotime($date_old);
	$date2=strtotime($date_today);
	 
	 
  	$difference = abs($date1 - $date2)/3600; //hours
  	$difference1 = $difference*60; //minutes
	$whole = floor($difference1); 
	$difference2 = ($difference1 - $whole)*60; //seconds
  	 
	
	 /*
  echo "<br/> Time_Result - difference: " . $difference . " hours";
  echo "<br/> Time_Result - difference1: " . $difference1 . " minutes";
  echo "<br/> Time_Result - difference2: " . $difference2 . " seconds";
  echo "<br/> Time today " . $date_today;
  echo "<br/> Time last " . $date_old;
 */
 
	$display="-";
	$c_time =floor($difference);
 	if($c_time>=24 ) $display=  floor($c_time/24). grammar("day",floor($c_time/24))." Ago";
	else if($difference>=1 ) $display=  floor($difference). grammar("hr",floor($difference))." Ago";
    else if($difference1>=1) $display=  floor($difference1). grammar("min",floor($difference1))." Ago";
    else if($difference2>=1) $display=  floor($difference2). grammar("sec",floor($difference2))." Ago";
	else  $display=  floor(diff($date1, $date2)). grammar("day",floor(diff($date1, $date2)))." Ago";	
 
	//echo "<br/> DISPLAY: " .$display;
	
	return $display;
   
	
	
}
	function grammar($label,$time){
		if($time==1 && $label=="hr") return " Hr";
		if($time>1 && $label=="hr") return " Hrs";
		if($time==1 && $label=="min") return " Min";
		if($time>1 && $label=="min") return " Mins";
		if($time==1 && $label=="sec") return " Sec";
		if($time>1 && $label=="sec") return " Secs";
		if($time==1 && $label=="day") return " Day";
		if($time>1 && $label=="day") return " Days";
	}
?>
