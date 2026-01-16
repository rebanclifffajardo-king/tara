<?php

session_start();
require_once("../../db/databaseConnection.php");
 $searchinput=mysqli_real_escape_string($conn,$_POST['searchinput']);
 $filter=mysqli_real_escape_string($conn,$_POST['filter']);
 $srchType=mysqli_real_escape_string($conn,$_POST['srchType']);
 //$searchinput="1";


 $qry = "";
 if($srchType<>"" || $srchType<>null)
 if($srchType=="thesis") $qry = " (doc_type='Undergraduate Study' OR doc_type='Graduate School') AND ";


 $time_start = microtime(true);

 $response=array();
 if($searchinput<>""){


  $sql=mysqli_query($conn,"SELECT * FROM booktbl WHERE $qry (
					title LIKE '%$searchinput%' OR
					author LIKE '%$searchinput%' OR
					publishdate LIKE '%$searchinput%' OR
					abstracttext LIKE '%$searchinput%'
        )
					");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$title= $row['title'];
	$author= $row['author'];
	$publishdate= $row['publishdate'];
	$abstracttext= $row['abstracttext'];
	$username= $row['username'];
	$usercode= $row['usercode'];
	$turnitin= $row['turnitin'];
	$fulldocument= $row['fulldocument'];
  $doc_type= $row['doc_type'];
	$date_= $row['date_'];
	$publishdate= date_create($publishdate);
	$publishdate=date_format($publishdate,"F, Y");
  $program= getProgram($username,$conn);


 if($filter==$program){

  $response[]=array(
				  "id"=>($id),
				  "title"=>($title),
				  "author"=>($author),
				  "publishdate"=>($publishdate),
				  "abstracttext"=>limittextpost($abstracttext),
				  "username"=>($username),
				  "usercode"=>($usercode),
				  "turnitin"=>($turnitin),
				  "fulldocument"=>($fulldocument),
				  "doc_type"=>($doc_type),
				  "program"=>($program),
				  "date_"=>($date_)
				  );

  }
}
 }

	$time_end = microtime(true);
	$execution_time = ($time_end - $time_start);
	 $execution_time = round($execution_time, 4);;
	//echo '<br/><b>Total Execution Time:</b> '.$execution_time.' seconds';
	 $response[]=array("execution_time"=>($execution_time)
					  );

 echo json_encode($response);


function limittextpost($string){
$newstring="";
if(strlen($string) >= 300){
$newstring=(substr($string, 0, 300))."...";
}else{
$newstring=$string;
}

return $newstring;
}


function getProgram($email,$conn){
$program="";

$sql=mysqli_query($conn,"SELECT * FROM usertbl  WHERE email='$email' ");
$row = mysqli_fetch_assoc($sql);
$program= $row['program'];
return $program<>null? $program:'';

}





?>
