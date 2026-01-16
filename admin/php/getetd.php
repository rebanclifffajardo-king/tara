<?php

session_start();
require_once("../../db/databaseConnection.php");
 $department=mysqli_real_escape_string($conn,$_POST['department']);
 $response=array();
 //$department="Department of Arts and Sciences Education";

 $sql=mysqli_query($conn,"SELECT * FROM booktbl  ");
 while($row = mysqli_fetch_assoc($sql)){

 $id=$row['id'];
 $title= $row['title'];
 $author= $row['author'];
 $publishdate= $row['publishdate'];
 $username= $row['username'];
 $doc_type= $row['doc_type'];

  $program= getProgram($username,$conn);
  $department_ = getDept($program,$conn);

  if( $department_== $department){
  $response[]=array(
				  "id"=>($id),
				  "title"=>($title),
          "author"=>($author),
          "publishdate"=>($publishdate),
          "doc_type"=>($doc_type)
				  );
      }


  }



 echo json_encode($response);


 function getProgram($email,$conn){
 $program="";

 $sql=mysqli_query($conn,"SELECT * FROM usertbl  WHERE email='$email' ");
while($row = mysqli_fetch_assoc($sql)){

$program= $row['program'];


}
return $program<>null? $program:'';
 }
 function getDept($program,$conn){
 $department="";

 $sql=mysqli_query($conn,"SELECT * FROM progtbl  WHERE label='$program' ");
while($row = mysqli_fetch_assoc($sql)){

 $department= $row['department'];

}
 return $department<>null? $department:'';

 }
?>
