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
            <a href="settings.php" class="nav-link ">
              <i class="nav-icon fa fa-cog"></i>
              <p>Settings</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link active">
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
            <h1 class="m-0 text-dark">Activity Logs</h1>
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
                <h3 class="card-title">Activity Logs</h3>

              </div>
              <div class="card-body">

				<ul class="nav nav-pills">
				<li class="nav-item"><a  id="nav-statistics" class="nav-link active" href="#statistics" data-toggle="tab">Statistics </a></li>
				<li class="nav-item"><a  id="nav-students" class="nav-link" href="#students" data-toggle="tab">Student Log</a></li>
				<li class="nav-item"><a  id="nav-faculty" class="nav-link" href="#faculty" data-toggle="tab">Faculty Log</a></li>
				<li class="nav-item"><a  id="nav-admin" class="nav-link" href="#admin" data-toggle="tab">Admin Log</a></li>

			 	</ul>
            <div class="tab-content">
				<div class="active tab-pane" id="statistics">

				<hr/>
        <h4>Statistics</h4>
        <br/>
        <div class="d-flex">
          <p class="d-flex flex-column">
            <span class="text-bold text-lg" id="tot_student">-</span>
            <span>Students Over Time</span>
          </p>
          <p class="ml-auto d-flex flex-column text-right">
            <span class="text-bold text-lg" id="tot_faculty">-</span>
          <span>Faculty Over Time</span>
          </p>
        </div>
        <canvas id="lineChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;">

        </canvas>
				</div>
				<div class="tab-pane" id="students">

				<hr/>
        <h4>Student Log</h4>
        <br/>
        <table class="table"  id="studenttbl">
        <thead>
        <th>#</th>
        <th>Date & Time</th>
        <th>Name</th>
        <th>Task</th>
        <th></th>
        </thead>
        <tbody>

        </tbody>
        </table>

				</div>
				<div class="tab-pane" id="faculty">

				<hr/>
        <h4>Faculty Log</h4>
        <br/>
        <table class="table"  id="facultytbl">
        <thead>
        <th>#</th>
        <th>Date & Time</th>
        <th>Name</th>
        <th>Task</th>
        <th></th>
        </thead>
        <tbody>

        </tbody>
        </table>

				</div>
				<div class="tab-pane" id="admin">

				<hr/>
          <h4>Admin Log</h4>
          <br/>
        <table class="table"  id="admintbl">
        <thead>
        <th>#</th>
        <th>Date & Time</th>
        <th>Name</th>
        <th>Task</th>

        </thead>
        <tbody>

        </tbody>
        </table>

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
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- FLOT CHARTS -->
<script src="plugins/flot/jquery.flot.js"></script>
<!-- FLOT RESIZE PLUGIN - allows the chart to redraw when the window is resized -->
<script src="plugins/flot-old/jquery.flot.resize.min.js"></script>

<script>


   getLineChartValues();
   getActivityLog('student');
   getActivityLog('faculty');
   getActivityLog('admin');
   countNotif();
   getPersonalRecord();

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

   function getLineChartValues(){
     var data = {
          'id': "1"
          };
    $.ajax({
              type: "GET",
              url: "php/get_log_status.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){
           var len = response.length;
           var i=0;
            $("#loaderimg_l").hide();
            var t_January = response[i].t_January;
            var t_February = response[i].t_February;
            var t_March = response[i].t_March;
            var t_April = response[i].t_April;
            var t_May = response[i].t_May;
            var t_June = response[i].t_June;
            var t_July = response[i].t_July;
            var t_August = response[i].t_August;
            var t_September = response[i].t_September;
            var t_October = response[i].t_October;
            var t_November = response[i].t_November;
            var t_December = response[i].t_December;
            var s_January = response[i].s_January;
            var s_February = response[i].s_February;
            var s_March = response[i].s_March;
            var s_April = response[i].s_April;
            var s_May = response[i].s_May;
            var s_June = response[i].s_June;
            var s_July = response[i].s_July;
            var s_August = response[i].s_August;
            var s_September = response[i].s_September;
            var s_October = response[i].s_October;
            var s_November = response[i].s_November;
            var s_December = response[i].s_December;
            var tot_student = response[i].tot_student;
            var tot_faculty = response[i].tot_faculty;



            //alert(s_September);
            initChart(s_January,s_February,s_March,s_April,s_May,s_June,s_July,s_August,s_September,s_October,s_November,s_December,
                      t_January,t_February,t_March,t_April,t_May,t_June,t_July,t_August,t_September,t_October,t_November,t_December);

                    $("#tot_student").html(tot_student);
                    $("#tot_faculty").html(tot_faculty);


              }

             });

   }
       function initChart(s_January,s_February,s_March,s_April,s_May,s_June,s_July,s_August,s_September,s_October,s_November,s_December, t_January,t_February,t_March,t_April,t_May,t_June,t_July,t_August,t_September,t_October,t_November,t_December){
        var areaChartData = {
      labels  : ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      datasets: [
      {
        label               : 'Students',
        backgroundColor     : 'rgba(60,141,188,0.9)',
        borderColor         : 'rgba(60,141,188,0.8)',
        pointRadius         : 5,
        pointStyle          : 'circle',
        pointColor          : '#3b8bba',
        pointStrokeColor    : 'rgba(60,141,188,1)',
        pointHighlightFill  : '#fff',
        pointHighlightStroke: 'rgba(60,141,188,1)',
        data                : [s_January,s_February,s_March,s_April,s_May,s_June,s_July,s_August,s_September,s_October,s_November,s_December]
      },
      {
        label               : 'Faculty',
        backgroundColor     : 'rgba(210, 214, 222, 1)',
        borderColor         : 'rgba(210, 214, 222, 1)',
        pointRadius         : 5,
        pointStyle          : 'circle',
        pointColor          : 'rgba(210, 214, 222, 1)',
        pointStrokeColor    : '#c1c7d1',
        pointHighlightFill  : '#fff',
        pointHighlightStroke: 'rgba(220,220,220,1)',
            data            : [t_January,t_February,t_March,t_April,t_May,t_June,t_July,t_August,t_September,t_October,t_November,t_December]
            },
      ]
    }

    var areaChartOptions = {
      maintainAspectRatio : false,
      responsive : true,
      legend: {
      display: true
      },
      scales: {
      xAxes: [{
        gridLines : {
        display : true,
        }
      }],
      yAxes: [{
        gridLines : {
        display : true,
        }
      }]
      }
    }


     //-------------
    //- LINE CHART -
    //--------------
    var lineChartCanvas = $('#lineChart').get(0).getContext('2d')
    var lineChartOptions = jQuery.extend(true, {}, areaChartOptions)
    var lineChartData = jQuery.extend(true, {}, areaChartData)
    lineChartData.datasets[0].fill = false;
    lineChartData.datasets[1].fill = false;
    lineChartOptions.datasetFill = false

    var lineChart = new Chart(lineChartCanvas, {
      type: 'line',
      data: lineChartData,
      options: lineChartOptions
    })

       }



       function getActivityLog(srchtype){

        if(srchtype=="student")  $("#studenttbl").DataTable().destroy();
        if(srchtype=="faculty")  $("#facultytbl").DataTable().destroy();
        if(srchtype=="admin")  $("#admintbl").DataTable().destroy();
       var col ="";
         var data = {
                  'id': "1",
                  'type': srchtype
                  };

             $.ajax({
                  type: "POST",
                  url: "php/getactivitylog.php",
                  data: data,
                  dataType: 'JSON',
                  success:  function(response){

             var len = response.length;

              for(var i=0; i<len; i++){


             var id = response[i].id;
             var name = response[i].name;
             var date_ = response[i].date_;
             var task = response[i].task;
             var type = response[i].type;

            col+='<tr>';
            col+='<td>'+(i+1)+'</td>';
            col+='<td>'+name+'</td>';
            col+='<td>'+date_+'</td>';
            col+='<td>'+task+'</td>';
            srchtype=="admin"?col+="" : col+='<td><button id="btnDeleteStudent" data-id="'+id+'" type="button" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button></td>'
            col+='</tr>';






                  }

                  if(srchtype=="student") {
                      $("#studenttbl tbody").html(col);
                     $("#studenttbl").DataTable({
                     "responsive": true,
                     "autoWidth": false,
                     "scrollX": false
                     });
                  }
                  if(srchtype=="faculty") {
                      $("#facultytbl tbody").html(col);
                     $("#facultytbl").DataTable({
                     "responsive": true,
                     "autoWidth": false,
                     "scrollX": false
                     });
                  }
                  if(srchtype=="admin") {
                      $("#admintbl tbody").html(col);
                     $("#admintbl").DataTable({
                     "responsive": true,
                     "autoWidth": false,
                     "scrollX": false
                     });
                  }

                 }
          });
       }
   function deleteLog(id){

     Swal.fire({
     title:'Are you sure you want to delete this entry?',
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
       url: "php/delete_log.php",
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


   }
       $(document).on('click', '#btnDeleteStudent', function () {
         var id= $(this).data('id');
         deleteLog(id);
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
</script>
</body>
</html>
