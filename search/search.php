<?php
session_start();

  $log_user= $_SESSION['username'];
  $log_name= $_SESSION['name'];
  $log_type= $_SESSION['type'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>TARA</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <link rel="shortcut icon" type="image/x-icon" href="../img/um_logo.png">
    <!-- Place favicon.ico in the root directory -->
	<link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/owl.carousel.min.css">
    <link rel="stylesheet" href="../css/magnific-popup.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/themify-icons.css">
    <link rel="stylesheet" href="../css/nice-select.css">
    <link rel="stylesheet" href="../css/flaticon.css">
    <link rel="stylesheet" href="../css/gijgo.css">
    <link rel="stylesheet" href="../css/animate.css">
    <link rel="stylesheet" href="../css/slicknav.css">
    <link rel="stylesheet" href="../css/style.css">
    <!-- <link rel="stylesheet" href="css/responsive.css"> -->
	 <link rel="stylesheet" href="../css/aos.css" />

<style>

.program__content{
text-align: center;
}

</style>
<body>


<header>
<div class="header-area ">
<div class="header-top_area">
<div class="container-fluid">
<div class="row">
<div class="col-lg-12">
<div class="header_top_wrap d-flex justify-content-between align-items-center">
<div class="text_wrap">
<p id="phone_email"><span></span>Thesis Archiving and Research Application <span></span></p>

</div>
<div class="text_wrap">

<p>
  <?php if($log_user=="" || $log_user==null){ ?>
  <a href="../register/login.php"   > <i class="ti-user"></i>  Login</a>
<?php } else{
   if($log_type=="admin"){ ?> <a href="../admin/index.php"  >
<?php } else { ?><a href="../dashboard/index.php"  >
  <?php }   ?>
         <i class="ti-user"></i>  Hello,  <?php echo $log_name;  ?>  </a>
    <?php }   ?>
<input type="hidden" id="log_user" value="<?php echo $log_user; ?>" />
<input type="hidden" id="log_name" value="<?php echo $log_name; ?>" />
<input type="hidden" id="log_type" value="<?php echo $log_type; ?>" />
</p>
</div>

</div>

</div>
</div>
</div>
</div>
<div id="sticky-header" class="main-header-area">
<div class="container-fluid">
<div class="row">
<div class="col-lg-12">
<div class="header_wrap d-flex justify-content-between align-items-center">
<div class="header_left">
<div class="logo">
<a href="#">
<img src="../img/um_logo.png" alt="" width="80px" height="80px">
</a>
</div>
</div>
<div class="header_right d-flex align-items-center">
<div class="main-menu  d-none d-lg-block">
<nav>
<ul id="navigation">
<li><a  href="../index.php">Home</a></li>
<li><a href="#">About <i class="ti-angle-down"></i></a>
<ul class="submenu">
<li><a href="../policies.php" >Policies</a></li>
<li><a href="../contact.php" >Contact</a></li>

</ul></li>
<li><a href="#">Resources <i class="ti-angle-down"></i></a>
<ul class="submenu">
<li><a href="../dashboard/index.php"  >Personal Papers</a></li>
<li><a href="../thesis.php"  >Thesis and Dissertations</a></li>

</ul></li>
<li><a href="#">Submission <i class="ti-angle-down"></i></a>
<ul class="submenu">
<li><a href="../dashboard/index.php"  >Getting Started</a></li>
<li><a href="../register/upload.php"  >Submit Materials</a></li>
<li><a href="#"  >Contributor's FAQ</a></li>

</ul></li>
<li><a href="../register/index.php">Register </a>  </li>
</ul>
</nav>

</div>

</div>
</div>
</div>
<div class="col-12">
<div class="mobile_menu d-block d-lg-none"></div>
</div>
</div>
</div>
</div>
</div>
</header>
<!-- header-end -->


<div id="content" class="container">
<div class="panel panel-default">
<div class="panel-body">

<div class="row">
<div class="col-lg-9">
<br/>
<span><img src="https://www.proquest.com/assets/meta/652bc311/images/icons/OA-Icon.png" width="15" height="15"/> Full Text | Scholarly Journals</span>
<div id="bookresult">


<div class="clearfix search-result">
<h3 id="title">-</h3>
<!--<small class="text-primary">T Koltay - Media, Culture & Society, 2011 - journals.sagepub.com</small><br/> -->
<!--<small class="text-success" id="author">Journal of Systems Integration; Prague Vol. 8, Iss. 4,  (2017): 29-41.</small> -->
 <small class="text-success" id="author">-</small>
 <div id="doctype"> </div>
 <small class="text-danger" id="program">-</small>
</div>
<br/>
<ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
<li class="nav-item">
<a class="nav-link active" id="custom-content-below-abstract-tab" data-toggle="pill" href="#custom-content-below-abstract" role="tab" aria-controls="custom-content-below-abstract" aria-selected="true">Abstract/Details</a>
</li>
<li class="nav-item">
<a class="nav-link" id="custom-content-below-fulltext-tab" data-toggle="pill" href="#custom-content-below-fulltext" role="tab" aria-controls="custom-content-below-fulltext" aria-selected="false">Full text - PDF</a>
</li>

</ul>
<div class="tab-content" id="custom-content-below-tabContent">
<br/>
<img id="loaderimg_search" src="../img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

<div class="tab-pane fade show active" id="custom-content-below-abstract" role="tabpanel" aria-labelledby="custom-content-below-abstract-tab">
<br/>
<p id="abstract" style="text-align: justify;color:black">-</p>
<br/>
</div>
<div class="tab-pane fade" id="custom-content-below-fulltext" role="tabpanel" aria-labelledby="custom-content-below-fulltext-tab">
<div id="notshow"></div>
<br/>
<embed   width="100%" height="500px"
type="application/pdf"  id="fulldocument"  style="pointer-events: none;" />

<br/>
</div>
</div>
</div>

</div>


<div class="col-lg-3">
<br/>
<br/>
<div id="requestdiv"></div>
<br/>
<form >

<div class="input-group input-group-md">
<input id="searchinput" class="form-control form-control-navbar" type="search" placeholder="Search Keywords.." aria-label="Search Keywords..">
<div class="input-group-append">
<button id="searchbtn" class="btn btn-danger" type="button">
<i class="fa fa-search"></i>
</button>
</div>
</div>
</form>
<br/>
<div class="card">
<div class="card-header">
 Related Items
</div>

<div class="card-body">
<img id="loaderimg_side" src="../img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">
<div id="side_result">


</div>
</div>
<!-- /.card-body -->
</div>

</div>
</div>
<!-- SEARCH FORM -->



<!-- PAGINATION -->
<hr/>



<br/>
<!-- /PAGINATION -->
</div>
</div>

</div>

<!-- JS here -->
<script src="../js/vendor/modernizr-3.5.0.min.js"></script>
<script src="../js/vendor/jquery-1.12.4.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/owl.carousel.min.js"></script>
<script src="../js/isotope.pkgd.min.js"></script>
<script src="../js/ajax-form.js"></script>
<script src="../js/waypoints.min.js"></script>
<script src="../js/jquery.counterup.min.js"></script>
<script src="../js/imagesloaded.pkgd.min.js"></script>
<script src="../js/scrollIt.js"></script>
<script src="../js/jquery.scrollUp.min.js"></script>
<script src="../js/wow.min.js"></script>
<script src="../js/nice-select.min.js"></script>
<script src="../js/jquery.slicknav.min.js"></script>
<script src="../js/jquery.magnific-popup.min.js"></script>
<script src="../js/plugins.js"></script>
<script src="../js/gijgo.min.js"></script>

<!--contact js-->
<script src="../js/contact.js"></script>
<script src="../js/jquery.ajaxchimp.min.js"></script>
<script src="../js/jquery.form.js"></script>
<script src="../js/jquery.validate.min.js"></script>
<script src="../js/mail-script.js"></script>

<script src="../js/main.js"></script>
<script src="../js/aos.js"></script>
 <!-- Sweet Alert 2 -->
<script src="dist/sweet_alert/src/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script>
AOS.init();
 var id = getUrlVars()["id"];


 const queryString = window.location.search;
 console.log(queryString);
 const urlParams = new URLSearchParams(queryString);
 var search = urlParams.get('search')
 var rid = urlParams.get('rid')
 console.log(search);
console.log(rid);


 getBookDetails(id,rid);
getRelatedBooks(id,search);

 function getBookDetails(id,rid){
	$("#loaderimg_search").show();
	var data = {
	'id':id,
  'rid':rid
	};
	   $.ajax({
              type: "POST",
              url: "php/getbookdetails.php",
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
				var publishmonth = response[i].publishmonth;
				var publishyear = response[i].publishyear;
				var date_ = response[i].date_;
				var abstracttext = response[i].abstracttext;
				var username = response[i].username;
				var usercode = response[i].usercode;
				var turnitin = response[i].turnitin;
        var doc_type = response[i].doc_type;
        var program = response[i].program;
				var allow = response[i].allow;
				var fulldocument ="../"+response[i].fulldocument+"#toolbar=0";

				$("#title").html(title);
				$("#author").html(author+" - "+publishmonth);
        $("#doctype").html(checkDocType(doc_type));
				$("#abstract").html(abstracttext);
	        $("#program").html(program);
				if(allow=="yes"){
					$("#fulldocument").attr("src",fulldocument);
					$("#requestdiv").html('<button id="grantbtn"  type="button" class="btn btn-block btn-primary btn-lg"  >Access Granted <i class="fa fa-unlock"></i></button>');
				}
			  	if(allow=="no"){
					$("#requestdiv").html('<button id="requestbtn" type="button" data-id="'+id+'" class="btn btn-block btn-success btn-lg">Request Access  <i class="fa fa-lock"></i></button>');
					$("#notshow").html("<h4>Click the Request Access button to view this document.</h4>");
				}


				}
				$("#loaderimg_search").hide();




              }

             });
 }
 function checkDocType(status){
 if(status=="Undergraduate Study")
   return '<span class="badge bg-success" style="color:white;">UNDERGRADUATE STUDY</span>';
 if(status=="Institutional Research")
   return '<span class="badge bg-warning" style="color:white;">INSTITUTIONAL RESEARCH</span>';
 if(status=="Graduate School")
   return '<span class="badge bg-primary" style="color:white;">GRADUATE SCHOOL</span>';

 }
 function getRelatedBooks(id,search){
	$("#loaderimg_side").show();

	var data = {
	'id':id,
	'searchinput':search
	};
	   $.ajax({
              type: "POST",
              url: "php/getrelatedbooks.php",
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
				var publishmonth = response[i].publishmonth;
				var publishyear = response[i].publishyear;
				var date_ = response[i].date_;
				var username = response[i].username;
				var usercode = response[i].usercode;
				var turnitin = response[i].turnitin;

				var fulldocument ="../"+response[i].fulldocument+"#toolbar=0";

				col+='<div class="clearfix search-result"> ';
				col+='<h4><a href="search.php?id='+id+'&search='+search+'">'+title+'</a></h4> ';
				col+='<small class="text-primary">'+author+' - '+publishmonth+'</small> ';
				col+='</div> ';
				}

				$("#side_result").html(col);
				$("#loaderimg_side").hide();




              }

             });
 }

$(document).on('click', '#searchbtn', function () {
var searchinput = $('#searchinput').val();

location.href = 'index.html?search='+searchinput;
});

function showDialogLogin(book_id){
  Swal.fire({
  title:'Please Login',
  text: 'Please login your account to access this document.',
  icon: 'error',
  showCancelButton: true,
  confirmButtonText: 'Yes, login my account!',
  cancelButtonText: 'No, cancel!',
  reverseButtons: true
  }).then((result) => {
  if (result.value) {

   location.href = '../register/login.php?book_id='+book_id+'&type=search';

  }
	})
}
	$(document).on('click', '#requestbtn', function () {
    var log_user = $('#log_user').val();
    var book_id = getUrlVars()["id"];
    if(log_user=="" || log_user==null){
      showDialogLogin(book_id);
      return;
    }



		var id= $(this).data('id');
	 	Swal.fire({
		title:'Are you sure you want to request access to this file?',
		text: '',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Yes, Please proceed!',
		cancelButtonText: 'No, cancel!',
		reverseButtons: true
		}).then((result) => {
		if (result.value) {

		//  location.href = '../dashboard/index.php';
			getAccess(id);
		}
		})
	});
	function getUrlVars() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi,
    function(m,key,value) {
      vars[key] = value;
    });
    return vars;
  }

  function getAccess(id) {


   showLoading('Processing your request. Please wait...');
			var data = {
			'id': id
			};
			$.ajax({
			type: "POST",
			url: "php/request_access.php",
			data: data,
			cache: false,
			success:  function(data){
			//if(data=="success")callAlertSuccess('Success!');
			if(data=="success") sendEmail();
		 	if(data=="exist") showError("You already have a pending request for this material");


			}
			});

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
	//location.reload(true);
	window.location="../dashboard/request.php";
	}
	})


	}
	function sendEmail(){
	var subject = "NEW ACCESS REQUEST";
	var type = "ACCESS REQUEST";
	var email = "clarasummers822@gmail.com"; // change to admin email

	showLoading('Notifying the admin of your request. Please wait...');
	var data = {
		'emailTo': email,
		'subjectTitle': subject,
		'type': type
        };
	$.ajax({
        type: "POST",
        url: "../sendgrid/sendemailnotifarchive.php",
        data: data,
        cache: false,
        success:  function(data){
		callAlertSuccess('Success!');


        }
        });

	}

function showError(value){
	Swal.fire({
	title: value,
	text: 'Please try again.',
	icon: 'error',
	confirmButtonText: 'Retry'
	});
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
