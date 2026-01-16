<?php

include("php/session_setup.php");
 require_once("../db/databaseConnection.php");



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
<h1>  LIST OF ETD PER PROGRAM </h1>
<h3>Department:  <b>College of Computing Education </b> </h3>

       <br/>
  <table id="edttbl" class="table  table-bordered">
<thead>
<tr>

<th>ARTICLE ID</th>
<th>TITLE</th>
<th>AUTHOR</th>
<th>PUBLISHED DATE</th>
<th>TYPE</th>

</tr>
</thead>
<tbody>
        <?php


          $sql=mysqli_query($conn,"SELECT * FROM booktbl GROUP BY title ");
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
        	$date_= $row['date_'];
          $doc_type= $row['doc_type'];


         ?>
        <tr>
      <td><?php echo $id; ?></td>
      <td><?php echo $title; ?></td>
      <td><?php echo $author; ?></td>
      <td><?php echo $publishdate; ?></td>
      <td><?php echo $doc_type; ?></td>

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





</script>
</body>
</html>
