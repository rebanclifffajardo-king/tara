<?php

include("php/session_setup.php");
include("php/check_date.php");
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
            <a href="#" class="nav-link ">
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
           <a href="reports.php" class="nav-link active">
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
                <h3 class="card-title">Reports</h3>

              </div>
              <div class="card-body">

				<ul class="nav nav-pills">
				<li class="nav-item"><a  id="nav-checkout" class="nav-link active" href="#checkout" data-toggle="tab">Library Book Checkout </a></li>
				<li class="nav-item"><a  id="nav-etd" class="nav-link  " href="#etd" data-toggle="tab">List of ETD per Program</a></li>
				<li class="nav-item"><a  id="nav-util" class="nav-link " href="#util" data-toggle="tab">Utilization</a></li>

			 	</ul>
            <div class="tab-content">
				<div class="active tab-pane" id="checkout">

				<hr/>
        <form class="form-horizontal">
        <label>Select Date Range</label>
           <div class="row">
        <div class="col-sm-4">
       From:  <input class="form-control" type="date" id="chk_startdate" name="chk_startdate">
        </div>
        <div class="col-sm-4">
          To:  <input class="form-control" type="date" id="chk_enddate" name="chk_enddate">
        </div>
        <div class="col-sm-4">
         <br/>	<button id="btnChk" type="button" class="btn btn-success">GENERATE</button>
        </div>
      </div>

     </form>
     <br/>
     <p class="d-flex flex-column text-left" style="font-size: 30px;">
       <span class="text-muted">RPC Thesis Checkout Sheet</span>
     </p>
     <div class="d-flex justify-content-between align-items-center border-bottom mb-3">

       <p class="d-flex flex-column text-left">

         <span class="text-muted">DATE:</span>
         <span id="chk_date_display" class="font-weight-bold">
          -
         </span>
       </p>
     </div>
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

   </tbody>
   </table>


   <div class="col-sm-4">
    <br/>	<button id="brnchk_print" type="button" class="btn btn-primary "><i class="fa fa-print" aria-hidden="true"></i> PRINT</button>
   </div>
				</div>

				<div class=" tab-pane" id="etd">

				<hr/>
        <form class="form-horizontal">
        <label>Select Department</label>
           <div class="row">
          <div class="col-sm-4">
            <select class="form-control" id="etd_department" >
              <option  >-Select Department-</option>
                  <?php

                    $sql=mysqli_query($conn,"SELECT * FROM progtbl GROUP BY department ");
                    while($row = mysqli_fetch_assoc($sql)){

                  	$id=$row['id'];
                  	$department=$row['department'];
                    ?>
                    <option  value="<?php echo $department; ?>"><?php echo $department; ?></option>
                    <?php
                    }

                   ?>



            </select>
          </div>
          <div class="col-sm-4">
           	<button id="btnUtil" type="button" class="btn btn-success">GENERATE</button>
          </div>

      </div>

     </form>
     <br/>
     <p class="d-flex flex-column text-left" style="font-size: 30px;">
       <span class="text-muted"> LIST OF ETD PER PROGRAM</span>
     </p>
     <div class="d-flex justify-content-between align-items-center border-bottom mb-3">

       <p class="d-flex flex-column text-left">

         <span class="text-muted">DEPARTMENT:</span>
         <span id="chk_dept_display" class="font-weight-bold">
          -
         </span>
       </p>
     </div>
     <table id="etdtbl" class="table  table-bordered">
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

   </tbody>
   </table>
   <div class="col-sm-4">
    <br/>	<button id="btnutil_print" type="button" class="btn btn-primary "><i class="fa fa-print" aria-hidden="true"></i> PRINT</button>
   </div>

				</div>
				<div class=" tab-pane " id="util">

				<hr/>
	       <form class="form-horizontal">
         <label>Select Date Range</label>
            <div class="row">
         <div class="col-sm-4">
        From:  <input class="form-control" type="date" id="util_startdate" name="util_startdate">
         </div>
         <div class="col-sm-4">
           To:  <input class="form-control" type="date" id="util_enddate" name="util_enddate">
         </div>
         <div class="col-sm-4">
          <br/>	<button id="btnGen" type="button" class="btn btn-success">GENERATE</button>
         </div>
       </div>

      </form>
         <br/>
         <p class="d-flex flex-column text-left" style="font-size: 30px;">
           <span class="text-muted"> MONTHLY REPORTS SUMMARY</span>
         </p>

         <div class="d-flex justify-content-between align-items-center border-bottom mb-3">

           <p class="d-flex flex-column text-left">

             <span class="text-muted">DATE:</span>
             <span id="util_month_dis" class="font-weight-bold">
              -
             </span>
           </p>
         </div>
         <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
           <p class="text-success text-xl">
             <i class="ion ion-clipboard"></i>
           </p>
           <p class="d-flex flex-column text-right">
             <span class="font-weight-bold">
               <i class="ion ion-android-arrow-up text-success"></i><span id="totArch"> - </span>
             </span>
             <span class="text-muted">TOTAL NUMBER OF ARCHIVED ETDS:</span>
           </p>
         </div>
         <!-- /.d-flex -->
         <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
           <p class="text-warning text-xl">
             <i class="ion ion-bookmark"></i>
           </p>
           <p class="d-flex flex-column text-right">
             <span class="font-weight-bold">
               <i class="ion ion-android-arrow-up text-warning"></i> <span id="totAcc"> - </span>
             </span>
             <span class="text-muted">TOTAL  ACCESS REQUEST RECEIVED:</span>
           </p>
         </div>
         <!-- /.d-flex -->
         <div class="d-flex justify-content-between align-items-center mb-0">
           <p class="text-danger text-xl">
             <i class="ion ion-ios-people-outline"></i>
           </p>
           <p class="d-flex flex-column text-right">
             <span class="font-weight-bold">
               <i class="ion ion-android-arrow-up text-danger"></i> <span id="highArt"> - </span>
             </span>
             <span class="text-muted">PROGRAM WITH THE HIGHEST NUMBER OF ARTICLES ARCHIVED:</span>
           </p>
         </div>
         <!-- /.d-flex -->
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
<script>
  $("#checkouttbl").DataTable({
    "responsive": true,
    "autoWidth": false,
  });
    $("#etdtbl").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    getPersonalRecord();
    getNotif();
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
$(document).on('click', '#btnUtil', function () {
      var sel_dept = $('#etd_department').val();

      //alert(sel_dept);
    	$("#chk_dept_display").html(sel_dept);
      getETDList(sel_dept);

});
$(document).on('click', '#btnGen', function () {
      var startdate = $('#util_startdate').val();
      var enddate = $('#util_enddate').val();
  //    alert(startdate+ "  -  "+enddate);
 	    $("#util_month_dis").html(formatDate(startdate)+" TO "+formatDate(enddate));
        getMonthRep(startdate,enddate);

});
$(document).on('click', '#btnutil_print', function () {
  var sel_dept = $('#etd_department').val();
      window.open("etd.php?department=" + sel_dept," _blank");
    //  alert(startdate+ "  -  "+enddate);
});
$(document).on('click', '#brnchk_print', function () {
      var startdate = $('#chk_startdate').val();
      var enddate = $('#chk_enddate').val();
      var datesel =$('#chk_date_display').html();
      window.open("checkout.php?startdate=" + startdate + "&enddate=" + enddate + "&date_=" +datesel," _blank");
    //  alert(startdate+ "  -  "+enddate);
});
    $(document).on('click', '#btnChk', function () {
    			var startdate = $('#chk_startdate').val();
	        var enddate = $('#chk_enddate').val();



          	$("#chk_date_display").html(formatDate(startdate)+" TO "+formatDate(enddate));


          getCheckout(startdate,enddate);
        //  alert(startdate+ "  -  "+enddate);
  	});
    function formatDate(date_val){
      var date_arr = date_val.split("-", 3);
      var year=date_arr[0];
      var month=  parseInt(date_arr[1]);
      var day=parseInt(date_arr[2]);
    //  alert(month);
     return (monthString(month)+ " "+day+ ", "+year);

    }
    function monthString(month){
      var monthArr= ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
      return monthArr[month-1];
    }

    function getETDList(sel_dept){
      $("#etdtbl").DataTable().destroy();
      var data = {
             'department': sel_dept
             };

        $.ajax({
             type: "POST",
             url: "php/getetd.php",
             data: data,
             dataType: 'JSON',
             success:  function(response){

         var len = response.length;

        var col="";

         for(var i=0; i<len; i++){

        var id = response[i].id;
        var title = response[i].title;
        var author = response[i].author;
        var publishdate = response[i].publishdate;
        var doc_type = response[i].doc_type;
        var program = response[i].program;
        var department_ = response[i].department_;
      //  alert(title);

        col+='<tr>';
        col+='<td>'+id+'</td>';
        col+='<td>'+title+'</td>';
        col+='<td>'+author+'</td>';
        col+='<td>'+publishdate+'</td>';
        col+='<td>'+doc_type+'</td>';




        col+='</tr>';

       }


        $("#etdtbl tbody").html(col);

       $("#etdtbl").DataTable({
       "responsive": true,
       "autoWidth": false,
       "order": [[ 1, "desc" ]],
       "scrollX": false
       });

             }

            });
      }
    function getCheckout(startdate,enddate) {
              $("#checkouttbl").DataTable().destroy();
              var data = {
                     'startdate': startdate,
                     'enddate': enddate
                     };

                $.ajax({
                     type: "POST",
                     url: "php/getcheckout.php",
                     data: data,
                     dataType: 'JSON',
                     success:  function(response){

                 var len = response.length;

                var col="";

                 for(var i=0; i<len; i++){

                var id = response[i].id;
                var borrower = response[i].borrower;
                var email = response[i].email;
                var phone = response[i].phone;
                var title = response[i].title;
                var date_borrowed = response[i].date_borrowed;
                var date_returned = response[i].date_returned;
                var days = response[i].days;

                col+='<tr>';
                col+='<td>'+borrower+'</td>';
                col+='<td>'+email+'</td>';
                col+='<td>'+phone+'</td>';
                col+='<td>'+title+'</td>';
                col+='<td>'+date_borrowed+'</td>';
                col+='<td>'+date_returned+'</td>';
                col+='<td>'+days+'</td>';


                col+='</tr>';

               }


                $("#checkouttbl tbody").html(col);

               $("#checkouttbl").DataTable({
               "responsive": true,
               "autoWidth": false,
               "order": [[ 1, "desc" ]],
               "scrollX": false
               });

                     }

                    });
    }
    function getMonthRep(startdate,enddate) {

              var data = {
                     'startdate': startdate,
                     'enddate': enddate
                     };

                $.ajax({
                     type: "POST",
                     url: "php/getutil.php",
                     data: data,
                     dataType: 'JSON',
                     success:  function(response){

                 var len = response.length;

                var col="";

                 for(var i=0; i<len; i++){

                var totArch = response[i].totArch;
                var totAcc = response[i].totAcc;
                var highArt = response[i].highArt;
                var program = response[i].program;
                var label = response[i].label;
  	               $("#totArch").html(totArch);
                   $("#totAcc").html(totAcc);
                   $("#highArt").html(program);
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




    //reload page every 1 minute.

    var IDLE_TIMEOUT = 60; //seconds
    var _localStorageKey = 'global_countdown_last_reset_timestamp';
    var _idleSecondsTimer = null;
    var _lastResetTimeStamp = (new Date()).getTime();
    var _localStorage = null;

    AttachEvent(document, 'click', ResetTime);
    AttachEvent(document, 'mousemove', ResetTime);
    AttachEvent(document, 'keypress', ResetTime);
    AttachEvent(window, 'load', ResetTime);

    try {
        _localStorage = window.localStorage;
    }
    catch (ex) {
    }

    _idleSecondsTimer = window.setInterval(CheckIdleTime, 1000);

    function GetLastResetTimeStamp() {
        var lastResetTimeStamp = 0;
        if (_localStorage) {
            lastResetTimeStamp = parseInt(_localStorage[_localStorageKey], 10);
            if (isNaN(lastResetTimeStamp) || lastResetTimeStamp < 0)
                lastResetTimeStamp = (new Date()).getTime();
        } else {
            lastResetTimeStamp = _lastResetTimeStamp;
        }

        return lastResetTimeStamp;
    }

    function SetLastResetTimeStamp(timeStamp) {
        if (_localStorage) {
            _localStorage[_localStorageKey] = timeStamp;
        } else {
            _lastResetTimeStamp = timeStamp;
        }
    }

    function ResetTime() {
        SetLastResetTimeStamp((new Date()).getTime());
    }

    function AttachEvent(element, eventName, eventHandler) {
        if (element.addEventListener) {
            element.addEventListener(eventName, eventHandler, false);
            return true;
        } else if (element.attachEvent) {
            element.attachEvent('on' + eventName, eventHandler);
            return true;
        } else {
            //nothing to do, browser too old or non standard anyway
            return false;
        }
    }

    function WriteProgress(msg) {
        /*
        var oPanel = document.getElementById("SecondsUntilExpire");
        if (oPanel)
             oPanel.innerHTML = msg;
        else if (console)
            console.log(msg);
    	*/
    }

    function CheckIdleTime() {
        var currentTimeStamp = (new Date()).getTime();
        var lastResetTimeStamp = GetLastResetTimeStamp();
        var secondsDiff = Math.floor((currentTimeStamp - lastResetTimeStamp) / 1000);
        if (secondsDiff <= 0) {
            ResetTime();
            secondsDiff = 0;
        }
        WriteProgress((IDLE_TIMEOUT - secondsDiff) + "");
        if (secondsDiff >= IDLE_TIMEOUT) {
            window.clearInterval(_idleSecondsTimer);
            ResetTime();
         //   alert("Time expired!");
          //  document.location.href = "logout.php";
    	  location.reload(true);
        }
    }



</script>
</body>
</html>
