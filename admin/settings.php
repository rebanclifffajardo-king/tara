<?php

include("php/session_setup.php");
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

  <!-- Ion Slider -->
 <link rel="stylesheet" href="plugins/ion-rangeslider/css/ion.rangeSlider.min.css">
  <!-- bootstrap slider -->
  <link rel="stylesheet" href="plugins/bootstrap-slider/css/bootstrap-slider.min.css">


  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<!--
BODY TAG OPTIONS:
=================
Apply one or more of the following classes to to the body tag
to get the desired effect
|---------------------------------------------------------|
|LAYOUT OPTIONS | sidebar-collapse                        |
|               | sidebar-mini                            |
|---------------------------------------------------------|
-->
<body class="hold-transition sidebar-mini">
<div class="wrapper">
 <!-- /.navbar -->
 <nav class="main-header navbar navbar-expand navbar-danger navbar-dark">
                      <!-- Left navbar links -->
                      <ul class="navbar-nav">
                        <li class="nav-item">
                          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                        </li>
                        <li class="nav-item d-none d-sm-inline-block">
                          <a href="../index.php" class="nav-link">Home</a>
                        </li>
                        <li class="nav-item d-none d-sm-inline-block">
                          <a href="../about.php" class="nav-link">About</a>
                        </li>
						<li class="nav-item d-none d-sm-inline-block">
                          <a href="../resources.php" class="nav-link">Resources</a>
                        </li>
						<li class="nav-item d-none d-sm-inline-block">
                          <a href="../submission.php" class="nav-link">Submission</a>
                        </li>

                      </ul>

                      <!-- SEARCH FORM -->
                      <form class="form-inline ml-3">
                        <div class="input-group input-group-sm">
                          <input id="searchinput" class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                          <div class="input-group-append">
                            <button id="searchbtn" class="btn btn-navbar" type="button">
                              <i class="fas fa-search"></i>
                            </button>
                          </div>
                        </div>
                      </form>
					 <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
     <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#" id="notifbadge">

          <i class="far fa-bell"></i>
		  	<!--
          <span class="badge badge-warning navbar-badge">3</span>
		  -->
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">Notifications</span>
		  <div id="notifcontent">
		   <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
               <div class="media-body">
                <h3 class="dropdown-item-title">
                 <i class="far fa-bell"></i>  No notifications yet.
                  <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                </h3>


              </div>
            </div>
            <!-- Message End -->
          </a>

			</div>
          <a id="notifbtn" href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link"    href="#" role="button"><i
            class="fas fa-th-large"></i></a>
      </li>
    </ul>


                    </nav>
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
      <img src="../img/um_logo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">TARA</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/AdminLTELogo.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a id="userhead" href="#" class="d-block">Administrator</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
	   <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-header">Options</li>
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="nav-icon fa fa-address-card"></i>
              <p id="badge_arch">
                Archiving Request

              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="request.php" class="nav-link ">
              <i class="nav-icon fa fa-bookmark"></i>
              <p id="badge_acc">
                Access Request

              </p>
            </a>
          </li>   <li class="nav-item">
            <a href="books.php" class="nav-link">
              <i class="nav-icon fa fa-book"></i>
              <p id="badge_book">
                My Books

              </p>
            </a>
          </li>
          <li class="nav-header">Reports</li>
         <li class="nav-item">
           <a href="reports.php" class="nav-link ">
             <i class="nav-icon fas fa-chart-pie"></i>
             <p>Reports</p>
           </a>
         </li>
           <li class="nav-header">System</li>
          <li class="nav-item">
            <a href="#" class="nav-link active">
              <i class="nav-icon fa fa-cog"></i>
              <p>Settings</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="activity.php" class="nav-link">
              <i class="nav-icon fa fa-cog"></i>
              <p>Activity Log</p>
            </a>
          </li>
		  <li class="nav-item">
            <a id="logoutbtn" href="#" class="nav-link">
              <i class="nav-icon fa fa-window-close"></i>
              <p>Logout</p>
            </a>
          </li>
              </ul>

        </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Settings</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Settings</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title">My Settings</h3>

              </div>
              <div class="card-body">

				<ul class="nav nav-pills">
				<li class="nav-item"><a  id="nav-settings" class="nav-link active" href="#settings" data-toggle="tab">Personal Details </a></li>
				<li class="nav-item"><a  id="nav-password" class="nav-link" href="#password" data-toggle="tab">Password Settings</a></li>
				<li class="nav-item"><a  id="nav-account" class="nav-link" href="#account" data-toggle="tab">Add Account</a></li>
				<li class="nav-item"><a  id="nav-others" class="nav-link" href="#others" data-toggle="tab">Others</a></li>
				<li class="nav-item"><a  id="nav-prog" class="nav-link" href="#programtab" data-toggle="tab">Programs</a></li>
				<li class="nav-item"><a  id="nav-type" class="nav-link" href="#typetab" data-toggle="tab">Types</a></li>
			 	</ul>
            <div class="tab-content">
				<div class="active tab-pane" id="settings">

				<hr/>
				<form class="form-horizontal">

				<div class="form-group row">
				<label for="name" class="col-sm-2 col-form-label">Name:</label>
				<div class="col-sm-10">
				<input type="text" class="form-control" id="name"    >
				</div>
				</div>
				<div class="form-group row">
				<label for="username" class="col-sm-2 col-form-label">Username/Email:</label>
				<div class="col-sm-10">
				<input type="text" class="form-control" id="username"   readonly>
				</div>
				</div>
				<div class="form-group row">
				<label for="type" class="col-sm-2 col-form-label">Admin Type:</label>
				<div class="col-sm-10">
				  	<input type="text" class="form-control" id="type"   readonly>
				</div>
				</div>

				<div class="form-group row">
				<div class="offset-sm-2 col-sm-10">
				<button id="info_save_btn" type="button" class="btn btn-success">Save Changes</button>
				</div>
				</div>
				</form>
				</div>
				<div class="tab-pane" id="password">

				<hr/>
				<form class="form-horizontal">
				<div id="error_handler">
				</div>

				<div class="form-group row">
				<label for="current_password" class="col-sm-3 col-form-label">Current password:</label>
				<div class="col-sm-9">
				 <div class="input-group mb-3" id="show_hide_password">

                  <input id="current_password" type="password" class="form-control">
                  <div class="input-group-append">
                    <a href="" class="input-group-text"><i class="fas fa-eye-slash" aria-hidden="true"></i></a>
                  </div>

                </div></div>

				</div>
				<div class="form-group row">
				<label for="new_password" class="col-sm-3 col-form-label">New password:</label>
				<div class="col-sm-9">
				<div class="input-group mb-3" id="show_hide_password1">

				<input id="new_password" type="password" class="form-control">
				<div class="input-group-append">
				<a href="" class="input-group-text"><i class="fas fa-eye-slash" aria-hidden="true"></i></a>
				</div>

				</div></div>

				</div>
			 	<div class="confirm_password-group row">
				<label for="new_password" class="col-sm-3 col-form-label">Confirm password:</label>
				<div class="col-sm-9">
				<div class="input-group mb-3" id="show_hide_password2">

				<input id="confirm_password" type="password" class="form-control">
				<div class="input-group-append">
				<a href="" class="input-group-text"><i class="fas fa-eye-slash" aria-hidden="true"></i></a>
				</div>

				</div></div>

				</div>

				<div class="form-group row">
				<div class="offset-sm-3 col-sm-9">
				<button type="button" id="password_save_btn" class="btn btn-success">Save Changes</button>
				</div>

				</div>
				</form>

				</div>
				<div class="tab-pane" id="account">

				<hr/>
				<form class="form-horizontal">

				<div class="form-group row">
				<label for="name" class="col-sm-2 col-form-label">Name:</label>
				<div class="col-sm-10">
				<input type="text" class="form-control" id="a_name"    >
				</div>
				</div>
				<div class="form-group row">
				<label for="username" class="col-sm-2 col-form-label">Username/Email:</label>
				<div class="col-sm-10">
				<input type="text" class="form-control" id="a_username" >
					<small>* The default password is the same from the username.</small>
				</div>
				</div>
				<div class="form-group row">
				<label for="type" class="col-sm-2 col-form-label">Admin Type:</label>
				<div class="col-sm-10">
				<input type="text" class="form-control" id="a_type"   readonly value="admin">
				</div>
				</div>

				<div class="form-group row">
				<div class="offset-sm-2 col-sm-10">
				<button id="acc_save_btn" type="button" class="btn btn-success">Add Account</button>
				</div>
				</div>
				</form>
				</div>
				<div class="tab-pane" id="others">

				<hr/>
				<form class="form-horizontal">

				<div class="form-group row">
				<label for="maxdays" class="col-sm-3 col-form-label">Max No. of Days for Access:</label>
				<div class="col-sm-5">
				<input type="number" class="form-control" id="maxdays"    >
				</div>
				</div>
					<div class="form-group row">
				<label for="maxdays" class="col-sm-3 col-form-label"> </label>
				<div class="col-sm-5">
				<input id="range_slider" type="text" name="range_slider" value=""  >
				</div>
				</div>


				<div class="form-group row">
				<div class="offset-sm-3 col-sm-10">
				<button id="days_save_btn" type="button" class="btn btn-success">Save Changes</button>
				</div>
				</div>
				</form>
				</div>
				<div class="tab-pane" id="programtab">
				<hr/>
				<div class="row">
				<div class="col-sm-4">
					<form class="form-horizontal">

				<div class="form-group">
				<label for="program" class="col-form-label">Program Name:</label>

				<input type="text" class="form-control" id="programname"    >
				<br/>
        <label for="program" class="col-form-label">Department:</label>

				<input type="text" class="form-control" id="departmentname"    >
				<br/>
				<button id="btnSaveProg" type="button" class="btn btn-success ">Save Changes</button>
				</div>

				</form>
				</div>
				<div class="offset-sm-1 col-sm-6">
				<table class="table"  id="programtbl">
				<thead>
				<th>Prog</th>
				<th>Dep</th>
				<th></th>
				</thead>
				<tbody>

				</tbody>
				</table>
				</div>
				</div>







				</div>
			<div class="tab-pane" id="typetab">
				<hr/>
				<div class="row">
				<div class="col-sm-4">
					<form class="form-horizontal">

				<div class="form-group">
				<label for="typename" class="col-form-label">Type Name:</label>

				<input type="text" class="form-control" id="typename"    >
				<br/>
				<button id="btnSaveType" type="button" class="btn btn-success ">Save Changes</button>
				</div>

				</form>
				</div>
				<div class="offset-sm-2 col-sm-6">
				<table class="table"  id="typetbl">
				<thead>
				<th>Name</th>
				<th></th>
				</thead>
				<tbody>

				</tbody>
				</table>
				</div>
				</div>







				</div>


				</div>
              </div>
            </div>
            <!-- /.card -->


      <!-- /.modal -->
          </div>
          <!-- /.col-md-12 -->
           <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
	    <!-- /.card -->


    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2021 <a href="#">Thesis Archiving and Research Application   </a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<script src="dist/js/demo.js"></script>
<script src="dist/js/pages/dashboard3.js"></script>
<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
 <!-- Sweet Alert 2 -->
<script src="dist/sweet_alert/src/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
 <!-- file input -->
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<!-- Ion Slider -->
<script src="plugins/ion-rangeslider/js/ion.rangeSlider.min.js"></script>
<!-- Bootstrap slider -->
<script src="plugins/bootstrap-slider/bootstrap-slider.min.js"></script>


<script>


  bsCustomFileInput.init();
	$("#file").change(function() {
		readURL(this);
	});
	function readURL(input) {
		if (input.files && input.files[0]) {
		var reader = new FileReader();

		reader.onload = function(e) {
		$('#headerpic').attr('src', e.target.result);
		}

		reader.readAsDataURL(input.files[0]); // convert to base64 string
		}
	}
  getType();
  getProgram();
  getPersonalRecord();
  getNotif();
   function getNotif(){

     var data = {
              'id': "1"
              };

			   $.ajax({
              type: "POST",
              url: "php/getnotif.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){

		  	 var len = response.length-1;

			   var col="";

			    for(var i=0; i<len; i++){

				 var id = response[i].id;
				 var request_id = response[i].request_id;
				 var type = response[i].type;
				 var title = response[i].title;
				 var content = response[i].content;
				 var date_ = response[i].date_;

				 var time_ = response[i].time_;
				 var username = response[i].username;
				 var timedif = response[i].timedif;
				 var status = response[i].status;




				col+='<a href="'+reqType(type)+'" class="dropdown-item">';
				col+='<div class="media">';
				col+='<div class="media-body">';
				col+='<h3 class="dropdown-item-title">';
				col+='<i class="'+iconType(status)+'"></i>  '+title;
				col+='<span class="'+starType(status)+'"><i class="fas fa-star"></i></span>';
				col+='</h3>';
				col+='<p class="text-sm">'+content+'</p>';
				col+='<p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> '+timedif+'</p>';
				col+='</div>';
				col+='</div>';
				col+='</a>';
				col+='<div class="dropdown-divider"></div>';

				}


				$("#notifcontent").html(col);
				var countnotif = response[len].countnotif;
				if(countnotif>0)	$("#notifbadge").html('<i class="far fa-bell"></i><span class="badge badge-warning navbar-badge">'+countnotif+'</span>');

			   }

             });
   }

	$(document).on('click', '#notifbtn', function () {
		gotonotif();
		window.location="notification.php";
	});
	function gotonotif(){

			var data = {
			'id': "1"
			};
			$.ajax({
			type: "POST",
			url: "php/deleteall_notif.php",
			data: data,
			cache: false,
			success:  function(data){

			}
			});

   }
   	$(document).on('click', '#btnDeleteprog', function () {
	var id= $(this).data('id');
		Swal.fire({
		title:'Are you sure you want to delete this program?',
		text: 'Doing this will not undo any changes.',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Yes, Please proceed!',
		cancelButtonText: 'No, cancel!',
		reverseButtons: true
		}).then((result) => {
		if (result.value) {

		 showLoading('Deleting the record from server. Please wait...');
			var data = {
			'id': id
			};
			$.ajax({
			type: "POST",
			url: "php/delete_program.php",
			data: data,
			cache: false,
			success:  function(data){
			if(data=="success"){

			callAlertSuccess('Deleted');

			}
			}
			});


		}
		})
	});
	$(document).on('click', '#btnDeletetype', function () {
	var id= $(this).data('id');
		Swal.fire({
		title:'Are you sure you want to delete this type?',
		text: 'Doing this will not undo any changes.',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Yes, Please proceed!',
		cancelButtonText: 'No, cancel!',
		reverseButtons: true
		}).then((result) => {
		if (result.value) {

		 showLoading('Deleting the record from server. Please wait...');
			var data = {
			'id': id
			};
			$.ajax({
			type: "POST",
			url: "php/delete_type.php",
			data: data,
			cache: false,
			success:  function(data){
			if(data=="success"){

			callAlertSuccess('Deleted');

			}
			}
			});


		}
		})
	});
   function starType(status){
	   if(status=="approved") return "float-right text-sm text-success";
	   if(status=="denied") return "float-right text-sm text-danger";
	   if(status=="pending") return "float-right text-sm text-warning";
	   else return "float-right text-sm text-warning";

   }
   function reqType(type){
	   if(type=="archive") return "index.php";
	   if(type=="access") return "request.php";
	   if(type=="book") return "books.php";
	   if(type=="settings") return "settings.php";
	   else return "index.php";

   }

    function iconType(status){
	   if(status=="approved") return "fa fa-handshake";
	   if(status=="denied") return "fa fa-thumbs-down";
	   if(status=="pending") return "fas fa-file mr-2";
	   else return "fas fa-file mr-2";

   }
  function getType(){
   $("#typetbl").DataTable().destroy();
   	 var col ="";
     var data = {
              'id': "1"
              };

			   $.ajax({
              type: "POST",
              url: "php/gettype.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){

		  	 var len = response.length;

			    for(var i=0; i<len; i++){


				 var id = response[i].id;
				 var type = response[i].type;

				 col+='<tr>';
			 	col+='<td>'+type+'</td>';
			 	col+='<td><button id="btnDeletetype" data-id="'+id+'" type="button" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button></td>';
				col+='</tr>';


				 $('#type').append($('<option>', {value:type, text:type}));

              }

				$("#typetbl tbody").html(col);
				$("#typetbl").DataTable({
				"responsive": true,
				"autoWidth": false,
				"scrollX": false
				});
             }
		  });
   }
   function getProgram(){
	    $("#programtbl").DataTable().destroy();
	 var col ="";
     var data = {
              'id': "1"
              };

			   $.ajax({
              type: "POST",
              url: "php/getprogram.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){

		  	 var len = response.length;

			    for(var i=0; i<len; i++){


				 var id = response[i].id;
				 var program = response[i].program;
				 var department = response[i].department;

				col+='<tr>';
			 	col+='<td>'+program+'</td>';
			 	col+='<td>'+department+'</td>';
			 	col+='<td><button id="btnDeleteprog" data-id="'+id+'" type="button" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button></td>';
				col+='</tr>';


				 $('#program').append($('<option>', {value:program, text:program}));



              }
			   $("#programtbl tbody").html(col);
				$("#programtbl").DataTable({
				"responsive": true,
				"autoWidth": false,
				"scrollX": false
				});
             }
		  });
   }


  	$(document).on('click', '#logoutbtn', function () {

	 	Swal.fire({
		title:'Are you sure you want to logout?',
		text: '',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Yes, Please proceed!',
		cancelButtonText: 'No, cancel!',
		reverseButtons: true
		}).then((result) => {
		if (result.value) {
			 location.href = 'php/logout.php';


		}
		})
	});

	$(document).on('click', '#searchbtn', function () {
		var searchinput = $('#searchinput').val();

		 location.href = '../search/index.php?search='+searchinput;
	});



function callAlertSuccess(title){

Swal.fire({
    title:title,
    text: '',
	allowEscapeKey: false,
	allowOutsideClick: false,
    icon: 'success',
    confirmButtonText: 'OK'
    }).then((result) => {
if (result.value) {
location.reload(true);
}
})


}
   function  showAlert(title,icon){
  Swal.fire({
      title:title,
      text: 'Please try again.',
      icon: icon,
      confirmButtonText: 'Retry'
      }).then((result) => {
  if (result.value) {

  }
  })
}

   function getPersonalRecord(){

     var data = {
              'id': "1"
              };

			   $.ajax({
              type: "POST",
              url: "php/getadminpersonalinfo.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){

		  	 var len = response.length;

			    for(var i=0; i<len; i++){

				 var username = response[i].username;
				 var id = response[i].id;
				 var name = response[i].name;
				 var email = response[i].email;
				 var password = response[i].password;
				 var type = response[i].type;
				 var maxdays = response[i].maxdays;

				 var picture = response[i].picture;


				$('#name').val(name);
				$('#username').val(email);
				$('#type').val(type);
				$('#maxdays').val(maxdays);


			  	$('#userhead').text(name);

				 $('#range_slider').ionRangeSlider({
				min     : 0,
				max     : maxdays,
				from     : maxdays,
				to     : maxdays,
				type    : 'single',
				step    : 1,
				postfix : ' days',
				from_fixed: true,  // fix position of FROM handle
				to_fixed: true

				})



			}





              }

             });
   }
  $(document).on('click', '#info_save_btn', function () {

    var name =$("#name").val();
    var username =$("#username").val();
    var type =$("#type").val();
    var program =$("#program").val();

    if(name==""){
    $('#name').addClass("is-invalid");
    return;
    } if(type==""){
    $('#type').addClass("is-invalid");
    return;
    }if(program==""){
    $('#program').addClass("is-invalid");
    return;
    }
    else{
      var data = {
      'name': name,
      'type': type,
      'program': program,
      'username': username
	  };

		updatePersonalInfo(data);
    }


  });
  $(document).on('click', '#acc_save_btn', function () {

    var name =$("#a_name").val();
    var username =$("#a_username").val();
    var type =$("#a_type").val();


    if(name==""){
    $('#name').addClass("is-invalid");
    return;
    } if(type==""){
    $('#type').addClass("is-invalid");
    return;
    }
    else{
      var data = {
      'name': name,
      'type': type,
      'username': username
	  };

		addAdminAcc(data);
    }


  });
  $(document).on('click', '#btnSaveProg', function () {

    var programname =$("#programname").val();
    var departmentname =$("#departmentname").val();


    if(programname==""){
    $('#programname').addClass("is-invalid");
    return;
    }
    if(departmentname==""){
    $('#departmentname').addClass("is-invalid");
    return;
    }
    else{
      var data = {
      'programname': programname,
      'departmentname': departmentname
	  };

		saveProgram(data);
    }


  });
  $(document).on('click', '#btnSaveType', function () {

    var typename =$("#typename").val();


    if(typename==""){
    $('#typename').addClass("is-invalid");
    return;
    }
    else{
      var data = {
      'typename': typename
	  };

		saveType(data);
    }


  });

  $(document).on('click', '#days_save_btn', function () {

    var maxdays =$("#maxdays").val();


    if(maxdays==""){
    $('#maxdays').addClass("is-invalid");
    return;
    } if(maxdays==0){
    $('#maxdays').addClass("is-invalid");
    return;
    }
    else{
      var data = {
      'maxdays': maxdays
	  };

		updateMaxdays(data);
    }


  });
   function updateMaxdays(data){

  Swal.fire({
  title:'Are you sure you want to update the max number of days for access?',
  text: '',
  icon: 'warning',
  showCancelButton: true,
  confirmButtonText: 'Yes, Please Proceed!',
  cancelButtonText: 'No, Cancel!',
  reverseButtons: true
  }).then((result) => {
  if (result.value) {
  	 	showLoading('Updating the record to server. Please wait...');
  $.ajax({
        type: "POST",
        url: "php/update_expiration.php",
        data: data,
        cache: false,
        success:  function(data){
        if(data=="success")  callAlertSuccess('New  number of access has been successfully updated!');

        }
        });

  }
  })

  }

  function saveType(data){

  Swal.fire({
  title:'Are you sure you want to add new type?',
  text: '',
  icon: 'warning',
  showCancelButton: true,
  confirmButtonText: 'Yes, Please Proceed!',
  cancelButtonText: 'No, Cancel!',
  reverseButtons: true
  }).then((result) => {
  if (result.value) {
  	 	showLoading('Adding the data to database. Please wait...');
  $.ajax({
        type: "POST",
        url: "php/add_type.php",
        data: data,
        cache: false,
        success:  function(data){
        if(data=="success"){

        callAlertSuccess('New type has been successfully added!');

        }if(data=="exist"){
		showError('The type already exist!');

        }
        }
        });

  }
  })

  } function saveProgram(data){

  Swal.fire({
  title:'Are you sure you want to add new program?',
  text: '',
  icon: 'warning',
  showCancelButton: true,
  confirmButtonText: 'Yes, Please Proceed!',
  cancelButtonText: 'No, Cancel!',
  reverseButtons: true
  }).then((result) => {
  if (result.value) {
  	 	showLoading('Adding the data to database. Please wait...');
  $.ajax({
        type: "POST",
        url: "php/add_program.php",
        data: data,
        cache: false,
        success:  function(data){
        if(data=="success"){

        callAlertSuccess('New program has been successfully added!');

        }if(data=="exist"){
		showError('The program already exist!');

        }
        }
        });

  }
  })

  }
  function addAdminAcc(data){

  Swal.fire({
  title:'Are you sure you want to add new admin account?',
  text: '',
  icon: 'warning',
  showCancelButton: true,
  confirmButtonText: 'Yes, Please Proceed!',
  cancelButtonText: 'No, Cancel!',
  reverseButtons: true
  }).then((result) => {
  if (result.value) {
  	 	showLoading('Adding the record to server. Please wait...');
  $.ajax({
        type: "POST",
        url: "php/add_adminpersonalinfo.php",
        data: data,
        cache: false,
        success:  function(data){
        if(data=="success"){

        callAlertSuccess('New admin account has been successfully added!');

        }if(data=="exist"){
		showError('The account already exist!');

        }
        }
        });

  }
  })

  }
  function showError(value){
		Swal.fire({
		title: value,
		text: 'Please try again.',
		icon: 'error',
		confirmButtonText: 'Retry'
		});
}


  function updatePersonalInfo(data){

  Swal.fire({
  title:'Are you sure you want to save changes?',
  text: '',
  icon: 'warning',
  showCancelButton: true,
  confirmButtonText: 'Yes, Please Proceed!',
  cancelButtonText: 'No, Cancel!',
  reverseButtons: true
  }).then((result) => {
  if (result.value) {
  	 	showLoading('Updating the record to server. Please wait...');
  $.ajax({
        type: "POST",
        url: "php/update_adminpersonalinfo.php",
        data: data,
        cache: false,
        success:  function(data){
        if(data=="success"){

        callAlertSuccess('Your personal details has been successfully updated!');

        }
        }
        });

  }
  })

  }
  $(document).on('click', '#password_save_btn', function () {
    var current_password =$("#current_password").val();
    var new_password =$("#new_password").val();
    var confirm_password =$("#confirm_password").val();
	var username =$("#username").val();
	  if(current_password==""){
    $('#current_password').addClass("is-invalid");

    return;
    }if(new_password==""){
    $('#new_password').addClass("is-invalid");
    return;
    }if(confirm_password==""){
    $('#confirm_password').addClass("is-invalid");
    return;
  }if(confirm_password!==new_password){
    $('#confirm_password').addClass("is-invalid");
    $('#new_password').addClass("is-invalid");
    showAlert("Your passwords are not the same!","error");
    return;
  }else{
	 	showLoading('Updating the record to server. Please wait...');
      var data = {
      'current_password': current_password,
      'new_password': new_password,
      'username': username
      };
      $.ajax({
            type: "POST",
            url: "php/update_adminpassword.php",
            data: data,
            cache: false,
            success:  function(data){
            if(data=="success"){

            callAlertSuccess('Your password has been successfully updated!');

          }else{

            showAlert(data,"error");
          }
            }
            });

  }

  });

//countArchReq();
//countAccReq();
//countmyBooks();
countNotif();
function countNotif(){
   var data = {'id': "1" };

         $.ajax({
              type: "POST",
              url: "php/countallnotif.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){
                   var len = response.length;
                for(var i=0; i<len; i++){

               var arch_notif = response[i].arch_notif;
               var acc_notif = response[i].acc_notif;
               var book_notif = response[i].book_notif;

                if(arch_notif>0)
                $('#badge_arch').html('Archiving Request <span class="badge badge-danger right">'+arch_notif+'</span>');
                if(acc_notif>0)
                $('#badge_acc').html('Access Request <span class="badge badge-danger right">'+acc_notif+'</span>');

                 $('#badge_book').html('My Books <span class="badge badge-danger right">'+book_notif+'</span>');

                  }
              }

             });

   }
function countArchReq(){
var data = {'id': "1" };

		   $.ajax({
		  type: "POST",
		  url: "php/countarchreq.php",
		  data: data,
		  dataType: 'JSON',
		  success:  function(response){

			var count = response;
			 if(count>0)
			$('#badge_arch').html('Archiving Request <span class="badge badge-danger right">'+count+'</span>');

		  }

		 });

 }
function countAccReq(){
var data = {'id': "1" };

		   $.ajax({
		  type: "POST",
		  url: "php/countaccreq.php",
		  data: data,
		  dataType: 'JSON',
		  success:  function(response){

			var count = response;
			 if(count>0)
		   $('#badge_acc').html('Access Request <span class="badge badge-danger right">'+count+'</span>');

		  }

		 });

 }
function countmyBooks(){
var data = {'id': "1" };

		   $.ajax({
		  type: "POST",
		  url: "php/countmybooks.php",
		  data: data,
		  dataType: 'JSON',
		  success:  function(response){

			var count = response;
			if(count>0)
			$('#badge_book').html('My Books <span class="badge badge-danger right">'+count+'</span>');

		  }

		 });

 }

 $("#show_hide_password a").on('click', function(event) {
        event.preventDefault();
        if($('#show_hide_password input').attr("type") == "text"){
            $('#show_hide_password input').attr('type', 'password');
            $('#show_hide_password i').addClass( "fa-eye-slash" );
            $('#show_hide_password i').removeClass( "fa-eye" );
        }else if($('#show_hide_password input').attr("type") == "password"){
            $('#show_hide_password input').attr('type', 'text');
            $('#show_hide_password i').removeClass( "fa-eye-slash" );
            $('#show_hide_password i').addClass( "fa-eye" );
        }
    });
 $("#show_hide_password1 a").on('click', function(event) {
        event.preventDefault();
        if($('#show_hide_password1 input').attr("type") == "text"){
            $('#show_hide_password1 input').attr('type', 'password');
            $('#show_hide_password1 i').addClass( "fa-eye-slash" );
            $('#show_hide_password1 i').removeClass( "fa-eye" );
        }else if($('#show_hide_password1 input').attr("type") == "password"){
            $('#show_hide_password1 input').attr('type', 'text');
            $('#show_hide_password1 i').removeClass( "fa-eye-slash" );
            $('#show_hide_password1 i').addClass( "fa-eye" );
        }
    });

 $("#show_hide_password2 a").on('click', function(event) {
        event.preventDefault();
        if($('#show_hide_password2 input').attr("type") == "text"){
            $('#show_hide_password2 input').attr('type', 'password');
            $('#show_hide_password2 i').addClass( "fa-eye-slash" );
            $('#show_hide_password2 i').removeClass( "fa-eye" );
        }else if($('#show_hide_password2 input').attr("type") == "password"){
            $('#show_hide_password2 input').attr('type', 'text');
            $('#show_hide_password2 i').removeClass( "fa-eye-slash" );
            $('#show_hide_password2 i').addClass( "fa-eye" );
        }
    });

  $(document).on('click', '#pictureBtn', function () {
	 var username =$("#username").val();
	 var fileupload=$('#file').val();
	 if(fileupload==""){
		  showAlert("Please select profile picture","error");
			return;
			}
			  callAlertEditProceed(username);
		});
	function callAlertEditProceed(username){

			var files = $('#file')[0].files[0];
			var fdata = new FormData();
			fdata.append('file',files);
			fdata.append('username', username);


			Swal.fire({
			title:'Are you sure you want to update the picture of this account?',
			text: '',
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Yes, Please proceed!',
			cancelButtonText: 'No, cancel!',
			reverseButtons: true
			}).then((result) => {
			if (result.value) {
				ajaxFileUploadEdit(fdata);


			}
			})

			}
	var ajaxFileUploadEdit = function (data) {
			var xhr = new XMLHttpRequest();
			xhr.open("POST", "php/update_picture_profile.php", true);
			xhr.upload.addEventListener("progress", progressHandler_edit, false);
			xhr.addEventListener("load", file_completeHandler_edit, false);
			xhr.addEventListener("error", errorHandler_edit, false);
			xhr.addEventListener("abort", abortHandler_edit, false);
			xhr.send(data);
			};
				function progressHandler_edit(event) {
		//  $('#loaded_n_total').text("Uploaded " + event.loaded + " bytes of " + event.total);
		var percent = (event.loaded / event.total) * 100;
		var progressbar = document.getElementById("progressbarid");
		progressbar .style.width = Math.round(percent) + "%";
		$('#status').text(Math.round(percent) + "% uploaded... please wait");
		}
		function file_completeHandler_edit(event) {
		var progressbar = document.getElementById("progressbarid");
		progressbar .style.width = "100%";

		var status = event.target.responseText;
		showLoading('Saving your content to server. Please wait...');
		if(status=="0"){
		$('#status').text("Error in uploading the picture. The file is too big!");
		return;
		}if(status=="success"){
		$('#file').val("");
		callAlertSuccess('New profile picture has been successfully updated!');
			}


		}

  function errorHandler_edit(event) {
      $('#status').text("Upload Failed");//
  }

  function abortHandler_edit(event) {
      $('#status').text("Upload Aborted");//
  }

function showLoading(title){
  //sweet modal success
	let timerInterval
	Swal.fire({
	allowEscapeKey: false,
	allowOutsideClick: false,
	title: title,
	html: 'updating the record table... ',
	onBeforeOpen: () => {
	Swal.showLoading()
	timerInterval = setInterval(() => {
	const content = Swal.getContent()
	if (content) {
	const b = content.querySelector('b')
	if (b) {
	b.textContent = Swal.getTimerLeft()
	}
	}
	}, 100)
	},
	onClose: () => {
	clearInterval(timerInterval)
	}
	}).then((result) => {

	if (result.dismiss === Swal.DismissReason.timer) {
	console.log('I was closed by the timer')

	}
	})
}

  $('.slider').bootstrapSlider()




	$('#maxdays').keyup(function() {
	var value = $(this).val();

    var range_slider = $('#range_slider').data("ionRangeSlider");


		range_slider.update({
            min: 0,
            max: value,
			grid_num: 10,
			from: value,
            to: value,
			from_fixed: true,  // fix position of FROM handle
			to_fixed: true,
            step: 1
        });

	});



</script>
</body>
</html>
