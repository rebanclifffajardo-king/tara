<?php

include("php/session_setup.php");
 require_once("../db/databaseConnection.php");
  $startdate = $_GET['startdate'];
  $enddate = $_GET['enddate'];
  $date_ = $_GET['date_'];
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

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title>TARA</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="http://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
   <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>

<body >
<center>
  <h1>RPC Thesis Checkout Sheet</h1>
    <h4><?php echo $date_; ?> </h4>
  </center>
 <br/>

  <table id="checkouttbl" class="table  table-bordered">
<thead>
<tr>

<th>BORROWER</th>
<th>CONTACT EMAIL</th>
<th>CONTACT PHONE</th>
<th>TITLE</th>
<th>DATE BORROWED</th>
<th>DATE RETURNED</th>
<th>DAYS</th>

</tr>
</thead>
<tbody>
        <?php
        $sql=mysqli_query($conn,"SELECT * FROM accesstbl  WHERE date_req BETWEEN '$startdate 'AND '$enddate' ");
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

         ?>
        <tr>
      <td><?php echo $name; ?></td>
      <td><?php echo $username; ?></td>
      <td><?php echo $phone; ?></td>
      <td><?php echo $title; ?></td>
      <td><?php echo $date_req; ?></td>
      <td><?php echo $date_app; ?></td>
      <td><?php echo $expiration; ?></td>
        </tr>


        <?php
      }
         ?>
</tbody>
</table>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="dist/js/adminlte.js"></script>


<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<script>

$(document).ready(function () {
    window.print();
});



</script>
</body>
</html>
