<?php

session_start();
require_once("../../db/databaseConnection.php");
 $id=mysqli_real_escape_string($conn,$_POST['id']);

 $response=array();
 $username=$_SESSION['username'];
 //$username="rebanclifffajardo@gmail.com";

class Book
{
    public $title;
    public $author;
    public $publishdate;
    public $abstracttext;
    public $usercode;
    public $turnitin;
    public $fulldocument;
    public $doc_type;

}



  $sql=mysqli_query($conn,"SELECT * FROM accesstbl WHERE username='$username' ");
  while($row = mysqli_fetch_assoc($sql)){

	$id=$row['id'];
	$book_id=$row['book_id'];
	$date_req=$row['date_req'];
	$date_app=$row['date_app'];
	$expiration=$row['expiration'];
	$status= $row['status'];
	$username= $row['username'];

	$bookDet = getBookDetails($book_id,$conn);
	$title = $bookDet->title;
	$author = $bookDet->author;
	$publishdate = $bookDet->publishdate;
	$abstracttext = $bookDet->abstracttext;
	$usercode = $bookDet->usercode;
	$turnitin = $bookDet->turnitin;
	$fulldocument = $bookDet->fulldocument;
	$doc_type = $bookDet->doc_type;
	$max_day = getExpirationDays($conn);


  $response[]=array("username"=>($username),
				  "id"=>($id),
				  "book_id"=>($book_id),
				  "date_req"=>($date_req),
				  "date_app"=>($date_app),
				  "expiration"=>($expiration),
				  "title"=>($title),
				  "author"=>($author),
				  "publishdate"=>($publishdate),
				  "abstracttext"=>($abstracttext),
				  "username"=>($username),
				  "usercode"=>($usercode),
				  "turnitin"=>($turnitin),
				  "fulldocument"=>($fulldocument),
				  "doc_type"=>($doc_type),
				  "max_day"=>($max_day),
				  "status"=>($status)
				  );
  }



 echo json_encode($response);

  function getBookDetails($book_id,$conn){
	    $bookDet = new Book();
		global $conn;
		$sql=mysqli_query($conn,"SELECT * FROM booktbl WHERE id='$book_id' ");
		$row = mysqli_fetch_assoc($sql);

		$title= $row['title'];
		$author= $row['author'];
		$publishdate= $row['publishdate'];
		$abstracttext= $row['abstracttext'];
		$usercode= $row['usercode'];
		$turnitin= $row['turnitin'];
		$fulldocument= $row['fulldocument'];
		$doc_type= $row['doc_type'];
		$progress= "0";

		$bookDet->title = $title;
		$bookDet->author = $author;
		$bookDet->publishdate = $publishdate;
		$bookDet->abstracttext = $abstracttext;
		$bookDet->usercode = $usercode;
		$bookDet->turnitin = $turnitin;
		$bookDet->fulldocument = $fulldocument;
		$bookDet->doc_type = $doc_type;
		$bookDet->progress = $progress;

		 return $bookDet;
  }
 	function getExpirationDays($conn){
	 global $conn;
	$days =0;
	$sql=mysqli_query($conn,"SELECT * FROM expirationtbl ");
	$row = mysqli_fetch_assoc($sql);
	$days=$row['days'];
	return $days;

		}
?>
