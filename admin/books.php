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
          <img src="dist/img/AdminLTELogo.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a  id="userhead" href="#" class="d-block">Administrator</a>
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
            <a href="#" class="nav-link active">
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
            <a href="settings.php" class="nav-link">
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
            <h1 class="m-0 text-dark">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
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
                <h3 class="card-title">List of Books</h3>

              </div>
              <div class="card-body">
                   <table id="requesttbl" class="table  table-bordered">
                  <thead>
                  <tr>

                    <th>Date Uploaded</th>
                    <th>Book Details</th>
                    <th>Action</th>

                  </tr>
                  </thead>
                  <tbody>

				  </tbody>
                </table>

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
  <div id="abstract_doc_type"> </div>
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
<script>

    $("#requesttbl").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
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

  	$(document).on('click', '#delete_button', function () {
	var id= $(this).data('id');
		Swal.fire({
		title:'Are you sure you want to delete this book?',
		text: 'Doing this will also delete all the existing materials on this record.',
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
			url: "php/delete_book.php",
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
	$(document).on('click', '#cancel_button', function () {
		Swal.fire({
		title:'Are you sure you want to delete this book?',
		text: '',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Yes, Please proceed!',
		cancelButtonText: 'No, cancel!',
		reverseButtons: true
		}).then((result) => {
		if (result.value) {



		}
		})
	});

	  getRecord();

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

   function getRecord(){
   $("#requesttbl").DataTable().destroy();
     var data = {
              'id': "1"
              };

			   $.ajax({
              type: "POST",
              url: "php/getbooks.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){

		  	 var len = response.length;

			   var col="";

			    for(var i=0; i<len; i++){

				 var username = response[i].username;
				 var id = response[i].id;
				 var title = response[i].title;
				 var author = response[i].author;
				 var publishdate = response[i].publishdate;
				 var abstracttext = response[i].abstracttext;
				 var username = response[i].username;
				 var usercode = response[i].usercode;
				 var turnitin = response[i].turnitin;
				 var fulldocument = response[i].fulldocument;
				 var date_ = response[i].date_;
         var doc_type = response[i].doc_type;



				 col+='<tr>';
				 col+='<td>'+date_+'</td>';
				 col+='<td><a href="#" href="#" id="abstractbtn" data-doc_type="'+doc_type+'" data-abstracttext="'+abstracttext+'" data-abstracttitle="'+title+'"  data-abstractauthor="'+author+'"   data-abstractpublishdate="'+publishdate+'">'+title+'</a></td>';
				 col+='<td>';
				 col+='<div class="btn-group">';
				 col+='<button  class="btn btn-default dropdown-icon" data-toggle="dropdown"> <i class="fa fa-cog"></i></button>';
				 col+='<div class="dropdown-menu" role="menu">';
				// col+='<a class="dropdown-item"    href="fileviewer/index.php?id='+fulldocument+'" target="_blank" > View Full Document</a>';
				 col+='<a class="dropdown-item"   href="../'+fulldocument+'"   target="_blank" > View Full Document</a>';
				 col+='<button type="button" id="delete_button"   class="dropdown-item" data-id="'+id+'">Delete Book</button>';
				 col+='</div>';
				 col+='</div>';
				 col+='</div>';
				 col+='</td>';
			 	 col+='</tr>';

				}


				 $("#requesttbl tbody").append(col);
				  $("#loaderimg").hide();
				$("#requesttbl").DataTable({
				"responsive": true,
				"autoWidth": false,
				"order": [[ 0, "desc" ]],
				"scrollX": false
				});

              }

             });
   }

	$(document).on('click', '#abstractbtn', function () {
			$('#modal-abstract').modal('show');
			$("#loaderimg_abstract").show();

			var abstracttext= $(this).data('abstracttext');
			var abstracttitle= $(this).data('abstracttitle');
			var abstractauthor= $(this).data('abstractauthor');
			var abstractpublishdate= $(this).data('abstractpublishdate');
    	var doc_type= $(this).data('doc_type');
			$("#abstracttitle").html(abstracttitle);
			$("#abstracttext").html(abstracttext);
			$("#abstractauthor").html(abstractauthor+"; ");
			$("#abstractpublishdate").html(abstractpublishdate);
      $("#abstract_doc_type").html(checkDocType(doc_type));
			$("#loaderimg_abstract").hide();

	});
  function checkDocType(status){
  if(status=="Undergraduate Study")
    return '<span class="badge bg-success">UNDERGRADUATE STUDY</span>';
  if(status=="Institutional Research")
    return '<span class="badge bg-warning">INSTITUTIONAL RESEARCH</span>';
  if(status=="Graduate School")
    return '<span class="badge bg-primary">GRADUATE SCHOOL</span>';

  }
getPersonalRecord();
// /countArchReq();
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
				 var program = response[i].program;
				 var picture = response[i].picture;


				$('#name').val(name);
				$('#username').val(email);
				$('#type').val(type);
				$('#program').val(program);
				$("#headerpic").attr("src",picture);
				$("#userpic").attr("src",picture);
			  	$('#userhead').text(name);

				}




              }

             });
   }
</script>
</body>
</html>
