<?php
session_start();

  $log_user= $_SESSION['username'];
  $log_name= $_SESSION['name'];
  $log_type= $_SESSION['type'];
  $srchType = $_GET['type'];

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
    <!-- Select2 -->
    <link rel="stylesheet" href="../select2/css/select2.min.css">
  <link rel="stylesheet" href="../css/adminlte.min.css">
	 <link rel="stylesheet" href="../css/aos.css" />
	  <link href="dist/pagination.css" rel="stylesheet" type="text/css">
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
                                <input type="hidden" id="srchType" value="<?php echo $srchType; ?>" />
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
                <div class="col-lg-12">

                 <?php if($srchType<>"" || $srchType<>null){ ?>
                      <div class="section_title text-center">
                          <h3 >Thesis and Dissertations</h3>
                      </div>
                    <?php } ?>
				<br/>

      <div class="input-group input-group-md">
        <input id="searchinput" class="form-control form-control-navbar" type="search" placeholder="Search Keywords.." aria-label="Search Keywords">
        <div class="input-group-append">
          <button id="searchbtn" class="btn btn-danger" type="button">
            Search <i class="fa fa-search"></i>
          </button>
        </div>
      </div>

		  <br/>

      <div class="form-group">

        <label>Filter By Program: </label>

        <select class="form-control select2" style="width: 40%;"  id="sel_prog">
          <option selected="selected">-Select Program-</option>
          <option> All Programs </option>



        </select>

      </div>

        <br/>

		  	<img id="loaderimg_search" src="../img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                </div>
            </div>
	<h6 id="exec_time" class="nomargin">
		About 0 results <small class="text-primary">(0 seconds) </small>
	</h6>
	<hr >
	<div id="wrapper">
    <section>
        <div class="data-container"></div>
        <div id="pagination"></div>
			<br/>
    </section>
</div>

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
	<script src="js/pagination.js"></script>
<!--select2 js-->
  <script src="../select2/js/select2.full.min.js"></script>
  <script>


$(function() {
    AOS.init();

	   $.QueryString = (function(a) {
        if (a == "") return {};
        var b = {};
        for (var i = 0; i < a.length; ++i)
        {
            var p=a[i].split('=');
            if (p.length != 2) continue;
            b[p[0]] = decodeURIComponent(p[1].replace(/\+/g, " "));
        }
        return b;
    })(window.location.search.substr(1).split('&'))


	var param = jQuery.QueryString["search"];

	 $('#searchinput').val(param);


     $('.select2').select2()


}); // end function for primary



 //var searchinput = getUrlVars()["search"];
  const queryString = window.location.search;
 console.log(queryString);
 const urlParams = new URLSearchParams(queryString);
 var search = urlParams.get('search')
 console.log(search);
 var searchinput = search;

 searchkeyword(searchinput);
 getProgram();
 $('#searchinput').on('keypress', function (e) {
       if(e.which === 13){




          	  var searchinput =$("#searchinput").val();
          	  if(searchinput=="" || searchinput==null) {
          	  $("#loaderimg_search").hide();
          	  return;
          	  }
          	  searchkeyword(searchinput);



       }
 });


  $(document).on('click', '#searchbtn', function () {

	  var searchinput =$("#searchinput").val();
	  if(searchinput=="" || searchinput==null) {
	  $("#loaderimg_search").hide();
	  return;
	  }
	  searchkeyword(searchinput);

	});

	function searchkeyword(searchinput){
  var srchType =$("#srchType").val();
	$("#loaderimg_search").show();

	   var data = {
              'searchinput':searchinput,
              'srchType':srchType
              };

			   $.ajax({
              type: "POST",
              url: "php/getsearchresult.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){

				var len = response.length-1;
				var newres = response;
				var execution_time = response[len].execution_time;

				var exec_col ='About '+len+' results <small class="text-primary">('+execution_time+' seconds) </small>';
				$("#exec_time").html(exec_col);
				newres.pop();
				$("#loaderimg_search").hide();


					(function(name) {
					var container = $('#pagination');


					var options = {
					dataSource: newres,
					pageSize: 5,
					className: 'paginationjs-theme-blue paginationjs-big',
					callback: function (response, pagination) {
					window.console && console.log(response, pagination);

					var dataHtml = '';

					$.each(response, function (index, item) {
						var id = item.id;
						var title = item.title;
						var author = item.author;
						var publishdate = item.publishdate;
						var date_ = item.date_;
						var abstracttext = item.abstracttext;
						var username = item.username;
						var usercode = item.usercode;
						var turnitin = item.turnitin;
						var fulldocument = item.fulldocument;
            var doc_type = item.doc_type;
            var program = item.program;
						dataHtml+='<div class="clearfix search-result"> ';
						dataHtml+='<h4><a href="search.php?id='+id+'&search='+searchinput+'">'+title+'</a></h4> ';
						dataHtml+='<small class="text-primary">'+author+' - '+publishdate+'</small> ';
						dataHtml+='<div id="doctype"> '+checkDocType(doc_type) +'</div> ';
           dataHtml+='<small class="text-danger">'+program+'</small> ';
						dataHtml+='<p>'+abstracttext+'</p> ';

						dataHtml+='</div> ';

					});

					dataHtml += '';

					container.prev().html(dataHtml);
					}
					};



					container.addHook('beforeInit', function () {
					window.console && console.log('beforeInit...');
					});
					container.pagination(options);

					container.addHook('beforePageOnClick', function () {
					window.console && console.log('beforePageOnClick...');
					//return false
					});
					})('demo1');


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
	function getUrlVars() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi,
    function(m,key,value) {
      vars[key] = value;
    });
    return vars;
  }


  $(document).on('change', '#sel_prog', function () {
  var filter =$(this).val();
   var searchinput =$("#searchinput").val();
//	alert(filter);
  if(filter=="-Select Program-")
   return;

  if(filter=="All Programs"){


    	  if(searchinput=="" || searchinput==null) {
    	  $("#loaderimg_search").hide();
    	  return;
    	  }
    	    searchkeyword(searchinput);
        return;
  }
  searchkeywordFilter(searchinput, filter);



});
function searchkeywordFilter(searchinput, filter){
  var srchType =$("#srchType").val();
  	$("#loaderimg_search").show();

  	   var data = {
                'searchinput':searchinput,
                'srchType':srchType,
                'filter':filter
                };

  			   $.ajax({
                type: "POST",
                url: "php/getsearchresultfilter.php",
                data: data,
                dataType: 'JSON',
                success:  function(response){

  				var len = response.length-1;
  				var newres = response;
  				var execution_time = response[len].execution_time;

  				var exec_col ='About '+len+' results <small class="text-primary">('+execution_time+' seconds) </small>';
  				$("#exec_time").html(exec_col);
  				newres.pop();
  				$("#loaderimg_search").hide();


  					(function(name) {
  					var container = $('#pagination');


  					var options = {
  					dataSource: newres,
  					pageSize: 5,
  					className: 'paginationjs-theme-blue paginationjs-big',
  					callback: function (response, pagination) {
  					window.console && console.log(response, pagination);

  					var dataHtml = '';

  					$.each(response, function (index, item) {
  						var id = item.id;
  						var title = item.title;
  						var author = item.author;
  						var publishdate = item.publishdate;
  						var date_ = item.date_;
  						var abstracttext = item.abstracttext;
  						var username = item.username;
  						var usercode = item.usercode;
  						var turnitin = item.turnitin;
  						var fulldocument = item.fulldocument;
              var doc_type = item.doc_type;
              var program = item.program;
  						dataHtml+='<div class="clearfix search-result"> ';
  						dataHtml+='<h4><a href="search.php?id='+id+'&search='+searchinput+'">'+title+'</a></h4> ';
  						dataHtml+='<small class="text-primary">'+author+' - '+publishdate+'</small> ';
  						dataHtml+='<div id="doctype"> '+checkDocType(doc_type) +'</div> ';
             dataHtml+='<small class="text-danger">'+program+'</small> ';
  						dataHtml+='<p>'+abstracttext+'</p> ';

  						dataHtml+='</div> ';

  					});

  					dataHtml += '';

  					container.prev().html(dataHtml);
  					}
  					};



  					container.addHook('beforeInit', function () {
  					window.console && console.log('beforeInit...');
  					});
  					container.pagination(options);

  					container.addHook('beforePageOnClick', function () {
  					window.console && console.log('beforePageOnClick...');
  					//return false
  					});
  					})('demo1');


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

        $('#sel_prog').append($('<option>', {value:program, text:program}));

             }


            }
     });
  }

  </script>
</body>
</html>
