<?php
session_start();
require_once("../../db/databaseConnection.php");
 $type=mysqli_real_escape_string($conn,$_POST['type']);

 $response=array();
 $t_January=0;
 $t_February=0;
 $t_March=0;
 $t_April=0;
 $t_May=0;
 $t_June=0;
 $t_July=0;
 $t_August=0;
 $t_September=0;
 $t_October=0;
 $t_November=0;
 $t_December=0;


 $s_January=0;
 $s_February=0;
 $s_March=0;
 $s_April=0;
 $s_May=0;
 $s_June=0;
 $s_July=0;
 $s_August=0;
 $s_September=0;
 $s_October=0;
 $s_November=0;
 $s_December=0;

 $sql=mysqli_query($conn,"SELECT * FROM logtbl WHERE type='faculty' ");
 while($row = mysqli_fetch_assoc($sql)){
 $date_= date_create($row['date_']);
 $date_formatted=date_format($date_,"F");
 if($date_formatted=="January") $t_January++;
 if($date_formatted=="February") $t_February++;
 if($date_formatted=="March") $t_March++;
 if($date_formatted=="April") $t_April++;
 if($date_formatted=="May") $t_May++;
 if($date_formatted=="June") $t_June++;
 if($date_formatted=="July") $t_July++;
 if($date_formatted=="August") $t_August++;
 if($date_formatted=="September") $t_September++;
 if($date_formatted=="October") $t_October++;
 if($date_formatted=="November") $t_November++;
 if($date_formatted=="December") $t_December++;

}
$tot_faculty = mysqli_num_rows($sql);

 $sql=mysqli_query($conn,"SELECT * FROM logtbl WHERE type='student' ");
 while($row = mysqli_fetch_assoc($sql)){
 $date_= date_create($row['date_']);
 $date_formatted=date_format($date_,"F");
  if($date_formatted=="January") $s_January++;
  if($date_formatted=="February") $s_February++;
  if($date_formatted=="March") $s_March++;
  if($date_formatted=="April") $s_April++;
  if($date_formatted=="May") $s_May++;
  if($date_formatted=="June") $s_June++;
  if($date_formatted=="July") $s_July++;
  if($date_formatted=="August") $s_August++;
  if($date_formatted=="September") $s_September++;
  if($date_formatted=="October") $s_October++;
  if($date_formatted=="November") $s_November++;
  if($date_formatted=="December") $s_December++;

}
$tot_student = mysqli_num_rows($sql);

   $response[]=array(
					"t_January"=>($t_January),
					"t_February"=>($t_February),
					"t_March"=>($t_March),
					"t_April"=>($t_April),
					"t_May"=>($t_May),
					"t_June"=>($t_June),
					"t_July"=>($t_July),
					"t_August"=>($t_August),
					"t_September"=>($t_September),
					"t_October"=>($t_October),
					"t_November"=>($t_November),
					"t_December"=>($t_December),
					"s_January"=>($s_January),
					"s_February"=>($s_February),
					"s_March"=>($s_March),
					"s_April"=>($s_April),
					"s_May"=>($s_May),
					"s_June"=>($s_June),
					"s_July"=>($s_July),
					"s_August"=>($s_August),
					"s_September"=>($s_September),
					"s_October"=>($s_October),
					"s_November"=>($s_November),
					"s_December"=>($s_December),
					"tot_student"=>($tot_student),
					"tot_faculty"=>($tot_faculty)
					);
 echo json_encode($response);

?>
