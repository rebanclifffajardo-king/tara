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
  <!-- Main Sidebar Container -->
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
          <img id="userpic" src="../img/user_avatar1.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a id="userhead" href="#" class="d-block"></a>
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
            <a href="request.php" class="nav-link">
              <i class="nav-icon fa fa-bookmark"></i>
              <p id="badge_acc">
                Access Request

              </p>
            </a>
          </li>   <li class="nav-item">
            <a href="books.php" class="nav-link ">
              <i class="nav-icon fa fa-book"></i>
              <p id="badge_book">
                My Books

              </p>
            </a>
          </li>
           <li class="nav-header">System</li>
          <li class="nav-item">
            <a href="settings.php" class="nav-link active">
              <i class="nav-icon fa fa-cog"></i>
              <p>Settings</p>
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
				<li class="nav-item"><a  id="nav-picture"  class="nav-link" href="#picture" data-toggle="tab">Profile Picture </a></li>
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
				<label for="type" class="col-sm-2 col-form-label">Type of Registration:</label>
				<div class="col-sm-10">
				   <select id="type" class="form-control" disabled></select>
				</div>
				</div>
				<div class="form-group row">
				<label for="program" class="col-sm-2 col-form-label">Program:</label>
				<div class="col-sm-10">
				   <select id="program" class="form-control"></select>

				</div>
				</div>
        <div class="form-group row">
        <label for="phone" class="col-sm-2 col-form-label">Contact Number:</label>
        <div class="col-sm-10">
        	<input type="text" class="form-control" id="phone"  >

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


				<div class="tab-pane" id="picture">

				<hr/>
				<form method="post" action="" enctype="multipart/form-data" id="myform1">
				<div class="row">
				<div class=" col-sm-6">
				<div class="form-group">
				<label>Profile Picture</label><br/>
				<div class="custom-file">
				<input type="file" class="custom-file-input" name="file" id="file">
				<label class="custom-file-label"  for="file">Choose file</label>
				</div>




				<strong id="status"></strong>
				<p id="loaded_n_total"></p>
				<div  class="progress-bar bg-primary progress-bar-striped" id="progressbarid"></div>
				</div>

				</div>
				<div class=" col-sm-6">
				<img id="headerpic"  class="img-thumbnail" src="../img/no-image.png" width=150px height=150px/>



				</div>
				</div>
				</form>
				<button id="pictureBtn"  class="btn btn-success bg-gradient-success btn-md  " href="#"> Save Changes</a>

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
			<div class="modal fade" id="modal-abstract">
		<div class="modal-dialog modal-lg">
		<div class="modal-content">
		<div class="modal-header"  style="background-color: #dc3545;color: white;">
		<h4 class="modal-title">Book Details</h4>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		<span aria-hidden="true">&times;</span>
		</button>
		</div>
		<div class="modal-body">

		<span><img src="https://www.proquest.com/assets/meta/652bc311/images/icons/OA-Icon.png" width="15" height="15"/> Full Text | Scholarly Journals</span>

		<div class="clearfix search-result"><!-- item -->
		<h3 id="abstracttitle">-</h3>
		<!--<small class="text-primary">T Koltay - Media, Culture & Society, 2011 - journals.sagepub.com</small><br/>-->
		<small class="text-success" id="abstractauthor">-</small> <small class="text-success" id="abstractpublishdate">-</small><br/>
		</div><!-- /item -->
		<br/>
		<ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
		<li class="nav-item">
		<a class="nav-link active" id="custom-content-below-abstract-tab" data-toggle="pill" href="#custom-content-below-abstract" role="tab" aria-controls="custom-content-below-abstract" aria-selected="true">Abstract/Details</a>
		</li>

		</ul>
		<div class="tab-content" id="custom-content-below-tabContent">
		<div class="tab-pane fade show active" id="custom-content-below-abstract" role="tabpanel" aria-labelledby="custom-content-below-abstract-tab">
		<br/>
		<p style="text-align: justify;" id="abstracttext">
		-
		</p>
		<br/>
		</div>

		</div>




		<!-- /.form-box -->

		</div>
		<div class="modal-footer">
	<img id="loaderimg_abstract" src="../img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

		<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		</div>
		</div>
		<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
		</div>
		<div class="modal fade" id="modal-progress">
		<div class="modal-dialog modal-lg">
		<div class="modal-content">
		<div class="modal-header"  style="background-color: #dc3545;color: white;">
		<h4 class="modal-title">Book Details</h4>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		<span aria-hidden="true">&times;</span>
		</button>
		</div>
		<div class="modal-body">

		<span><img src="https://www.proquest.com/assets/meta/652bc311/images/icons/OA-Icon.png" width="15" height="15"/> Full Text | Scholarly Journals</span>

		<div class="clearfix search-result"><!-- item -->
		<h3>The media and the literacies: Media literacy, information literacy, digital literacy</h3>
		<small class="text-primary">T Koltay - Media, Culture & Society, 2011 - journals.sagepub.com</small><br/>
		<small class="text-success">Journal of Systems Integration; Prague Vol. 8, Iss. 4,  (2017): 29-41.</small>
		</div><!-- /item -->
		<br/>
		<ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
		<li class="nav-item">
		<a class="nav-link active" id="custom-content-below-abstract-tab" data-toggle="pill" href="#custom-content-below-abstract" role="tab" aria-controls="custom-content-below-abstract" aria-selected="true">Abstract/Details</a>
		</li>

		</ul>
		<div class="tab-content" id="custom-content-below-tabContent">
		<div class="tab-pane fade show active" id="custom-content-below-abstract" role="tabpanel" aria-labelledby="custom-content-below-abstract-tab">
		<br/>
		<p style="text-align: justify;">
		There has been a growing need of handyman services in most countries around the world which is attributed to several contributing factors which include, local demand, market influence, having second homes, commercial property maintenance and people’s lives becoming busier and more hectic with more people now looking for help with odd-jobs around their home, like changing light fittings, or putting up shelves. The existing handyman services solutions striving to solve this problem are defragmented offering contacts scattered in the web and there is no structured method of determining the Location and quality of service provided by these handymen. The proposed model is a mobile application for locating handyman services within a locality to help in streamlining this process and provide a structured approach for determining location and quality of service to be provided by the handymen. The application was developed in android operating system because of its popularity among many mobile users.
		</p>
		<br/>
		</div>

		</div>




		<!-- /.form-box -->

		</div>
		<div class="modal-footer">

		<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		</div>
		</div>
		<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
		</div>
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
<script>
  $(function () {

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
  function getType(){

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

				 $('#type').append($('<option >', {value:type, text:type}));

              }


             }
		  });
   }
   function getProgram(){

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

				 $('#program').append($('<option>', {value:program, text:program}));

              }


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
              url: "php/getpersonalinfo.php",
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
				 var program = response[i].program;
				 var phone = response[i].phone;
				 var picture = response[i].picture;


				$('#name').val(name);
				$('#username').val(email);
				$('#type').val(type);
				$('#program').val(program);
				$('#phone').val(phone);
				$("#headerpic").attr("src",picture);
				$("#userpic").attr("src",picture);
			  	$('#userhead').text(name);

				}




              }

             });
   }
  $(document).on('click', '#info_save_btn', function () {

    var name =$("#name").val();
    var username =$("#username").val();
    var type =$("#type").val();
    var program =$("#program").val();
    var phone =$("#phone").val();

    if(name==""){
    $('#name').addClass("is-invalid");
    return;
    } if(type==""){
    $('#type').addClass("is-invalid");
    return;
    }if(program==""){
    $('#program').addClass("is-invalid");
    return;
    }if(phone==""){
    $('#phone').addClass("is-invalid");
    return;
    }
    else{
      var data = {
      'name': name,
      'type': type,
      'program': program,
      'phone': phone,
      'username': username
	  };

		updatePersonalInfo(data);
    }


  });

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
        url: "php/update_personalinfo.php",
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
            url: "php/update_password.php",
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

countArchReq();
countAccReq();
countmyBooks();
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

	});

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
</script>
</body>
</html>
