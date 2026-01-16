<?php

session_start();
require_once("../../db/databaseConnection.php");
 $startdate=mysqli_real_escape_string($conn,$_POST['startdate']);
 $enddate=mysqli_real_escape_string($conn,$_POST['enddate']);


 //$startdate= "2022-02-01";
 //$enddate= "2022-02-27";
 $response=array();


 $sql1=mysqli_query($conn,"SELECT * FROM uploadtbl WHERE date_ BETWEEN '$startdate' AND '$enddate' ");
 $totArch = mysqli_num_rows($sql1);

 $sql2=mysqli_query($conn,"SELECT * FROM accesstbl WHERE date_req BETWEEN '$startdate' AND '$enddate' ");
 $totAcc = mysqli_num_rows($sql2);



 $sql3=mysqli_query($conn,"SELECT  COUNT(uploadtbl.id) as totcount, uploadtbl.*, progtbl.*
                  FROM uploadtbl
                  INNER JOIN progtbl
                  ON  uploadtbl.program=progtbl.id
                  WHERE uploadtbl.date_ BETWEEN '$startdate' AND '$enddate'
                  GROUP BY uploadtbl.program
                  ORDER BY COUNT(uploadtbl.id) DESC LIMIT 1;
                  ");
 while($row = mysqli_fetch_assoc($sql3)){

 $totcount=$row['totcount'];
 $label= $row['label'];
 $department= $row['department'];



 $response[]=array(
         "totArch"=>($totArch),
         "totAcc"=>($totAcc),
         "program"=>($label),
         "department"=>($department),
         "highArt"=>($totcount)
         );

       }
 $numrows = mysqli_num_rows($sql3);
 if($numrows<=0){

    $response[]=array(
            "totArch"=>(0),
            "totAcc"=>(0),
            "program"=>("-"),
            "department"=>("-"),
            "highArt"=>(0)
            );
 }

         echo json_encode($response);



?>
