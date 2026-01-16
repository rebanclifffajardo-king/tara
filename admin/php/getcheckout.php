<?php

session_start();
require_once("../../db/databaseConnection.php");
 $startdate=mysqli_real_escape_string($conn,$_POST['startdate']);
 $enddate=mysqli_real_escape_string($conn,$_POST['enddate']);


//$startdate=  "2022-02-01";
//$enddate= " 2022-02-27";
 $response=array();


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

  class Name
  {
      public $user_id;
      public $name;
      public $type;
      public $program;
      public $picture;
      public $phone;

  }


    function getBookDetails($book_id){
  	  global $conn;
  	    $bookDet = new Book();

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
    	function getExpirationDays(){
  		global $conn;
  	$days =0;
  	$sql=mysqli_query($conn,"SELECT * FROM expirationtbl ");
  	$row = mysqli_fetch_assoc($sql);
  	$days=$row['days'];
  	return $days;

  		}


    function getUserDetails($username,$conn){
  	    $userDet = new Name();
  		global $conn;
  		$sql=mysqli_query($conn,"SELECT * FROM usertbl WHERE email='$username' ");
  		$row = mysqli_fetch_assoc($sql);

  		$id=$row['id'];
  		$name= $row['name'];
  		$email= $row['email'];
  		$password= $row['password'];
  		$type= $row['type'];
  		$program= $row['program'];
  		$picture= $row['picture'];
  		if($picture=="")$picture="../img/no-image.png";
  		if($picture<>"")$picture="../".$picture;
     $phone= $row['phone'];

  		$userDet->user_id = $id;
  		$userDet->name = $name;
  		$userDet->type = $type;
  		$userDet->program = $program;
  		$userDet->picture = $picture;
     $userDet->phone = $phone;

  		 return $userDet;
    }



 $sql=mysqli_query($conn,"SELECT * FROM accesstbl WHERE date_req BETWEEN '$startdate 'AND '$enddate' ");
 while($row = mysqli_fetch_assoc($sql)){

 $id=$row['id'];
 $book_id= $row['book_id'];
 $date_req= $row['date_req'];
 $date_app=$row['date_app'];
 $expiration	= $row['expiration'];
 $status= $row['status'];
 $username= $row['username'];

 //book details
 $bookDet = getBookDetails($book_id);
 $title = $bookDet->title;
 $author = $bookDet->author;
 $publishdate = $bookDet->publishdate;
 $abstracttext = $bookDet->abstracttext;
 $usercode = $bookDet->usercode;
 $turnitin = $bookDet->turnitin;
 $fulldocument = $bookDet->fulldocument;
 $doc_type = $bookDet->doc_type;
 $max_day = getExpirationDays();

 $userDet = getUserDetails($username,$conn);
 $user_id = $userDet->user_id;
 $name = $userDet->name;
 $type = $userDet->type;
 $program = $userDet->program;
 $picture = $userDet->picture;
 $phone = $userDet->phone;

 $response[]=array("username"=>($username),
         "id"=>($id),
         "borrower"=>($name),
         "email"=>($username),
         "phone"=>($phone),
         "title"=>($title),
         "date_borrowed"=>($date_req),
         "date_returned"=>($date_app),
         "days"=>($expiration),
         );
       }

          echo json_encode($response);
?>
