<?php
session_start();
$log_user= (isset($_SESSION['username']) ? $_SESSION['username'] : "");
$log_name= (isset($_SESSION['name']) ? $_SESSION['name'] : "");
$log_type= (isset($_SESSION['type']) ? $_SESSION['type'] : "");
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>TARA</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <link rel="shortcut icon" type="image/x-icon" href="img/liceologo.png">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/gijgo.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/slicknav.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- <link rel="stylesheet" href="css/responsive.css"> -->
	<link rel="stylesheet" href="css/aos.css" />

<style>

.program__content{
text-align: center;
}
#phone_email{
   font-size: 18px;
}
#logged_user{
   font-size: 18px;
}
#navigation li a {
   font-size: 20px;
}

/* Position text in the middle of the page/image */
#bg-text {
  background-color: white; /* Fallback color */
  background-color: white; /* Black w/opacity/see-through */
  color: white;
  font-weight: bold;
  border: 3px solid white;
  border-radius: 10px;
  position: absolute;
  top: 70%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 2;
  width: 80%;
  padding: 20px;
  text-align: center;
  box-shadow: 20px 20px 50px grey;
  opacity: 0.8;
}
</style>
</head>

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
                                <div  class="text_wrap">

                                <p >
                                  <?php if($log_user=="" || $log_user==null){ ?>
                                  <a id="logged_user" href="register/login.php"   > <i class="ti-user"></i>  Login</a>
                                <?php } else{
                                   if($log_type=="admin"){ ?> <a id="logged_user" href="admin/index.php"  >
                                <?php } else { ?><a id="logged_user" href="dashboard/index.php"  >
                                  <?php }   ?>
                                         <i class="ti-user"></i>  Hello,  <?php echo $log_name;  ?>  </a>
                                    <?php }   ?>
                                <input type="hidden" id="log_user" value="<?php echo $log_user; ?>" />
                                <input type="hidden" id="log_name" value="<?php echo $log_name; ?>" />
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
                                            <img src="img/um_logo.png" alt="" width="80px" height="80px">
                                        </a>
                                    </div>
                                </div>
                                <div class="header_right d-flex align-items-center">
                                    <div class="main-menu  d-none d-lg-block">
                                        <nav>
                                            <ul id="navigation">
											<li><a  href="index.php">Home</a></li>
											<li><a href="about.php">About <i class="ti-angle-down"></i></a>
												<ul class="submenu">
												<li><a href="policies.php" >Policies</a></li>
												<li><a href="contact.php" >Contact</a></li>

												</ul></li>
											<li><a href="#">Resources <i class="ti-angle-down"></i></a>
												<ul class="submenu">
												<li><a href="dashboard/index.php"  >Personal Papers</a></li>
												<li><a href="thesis.php"  >Thesis and Dissertations</a></li>

												</ul></li>
											<li><a href="#">Submission <i class="ti-angle-down"></i></a>
												<ul class="submenu">
												<li><a href="getstarted.php"  >Getting Started</a></li>
												<li><a href="register/upload.php"  >Submit Materials</a></li>
												<li><a href="faq.php"  >Contributor's FAQ</a></li>

												</ul></li>
										    <li><a href="register/index.php">Register </a>  </li>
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
      <div class="container-fluid">
    <div id="myCarousel" class="carousel slide carousel-fade" data-ride="carousel">
        <!-- Indicators -->
        <ol class="carousel-indicators">
          <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
          <li data-target="#myCarousel" data-slide-to="1"></li>
          <li data-target="#myCarousel" data-slide-to="2"></li>
          <li data-target="#myCarousel" data-slide-to="3"></li>
          <li data-target="#myCarousel" data-slide-to="4"></li>
          <li data-target="#myCarousel" data-slide-to="5"></li>
          <li data-target="#myCarousel" data-slide-to="6"></li>
        </ol>

        <!-- Wrapper for slides -->
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="img/carousel/carousel1.jpeg" alt="image 1" style="width:100%;">
          </div>

          <div class="carousel-item">
            <img src="img/carousel/carousel2.jpeg" alt="image 2" style="width:100%;">
          </div>

          <div class="carousel-item">
            <img src="img/carousel/carousel3.jpeg" alt="image 3" style="width:100%;">
          </div>
          <div class="carousel-item">
            <img src="img/carousel/carousel4.jpeg" alt="image 4" style="width:100%;">
          </div>
          <div class="carousel-item">
            <img src="img/carousel/carousel5.jpeg" alt="image 5" style="width:100%;">
          </div>
          <div class="carousel-item">
            <img src="img/carousel/carousel6.jpeg" alt="image 6" style="width:100%;">
          </div>
          <div class="carousel-item">
            <img src="img/carousel/carousel7.jpeg" alt="image 7" style="width:100%;">
          </div>
        </div>

        <!-- Left and right controls -->
        <a class="left carousel-control" href="#myCarousel" data-slide="prev">
          <span class="glyphicon glyphicon-chevron-left"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="right carousel-control" href="#myCarousel" data-slide="next">
          <span class="glyphicon glyphicon-chevron-right"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>


    <!-- popular_program_area_start  -->
    <div id="bg-text" data-aos="fade-up" data-aos-duration="2000" data-scroll-index='1' class="popular_program_area section__padding ">
        <div   class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section_title text-center">
                        <h3 >Welcome to TARA</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 offset-md-2">

      <div class="input-group input-group-lg">
        <input id="searchinput" class="form-control form-control-navbar" type="search" placeholder="Search Keywords" aria-label="Search Keywords">
        <div class="input-group-append">
          <button id="searchbtn" class="btn btn-danger" type="button">
            Search <i class="fa fa-search"></i>
          </button>
        </div>
      </div>
                <br/><br/>
                </div>
            </div>


        </div>
    </div>
    <!-- popular_program_area_end -->

    <!-- latest_coures_area_start  -->

    <!--/ latest_coures_area_end -->


    <!-- recent_event_area_end  -->

    <!--/ latest_coures_area_end -->

 <br/>
    <!-- recent_news_area_end  -->

</div>


    <!-- JS here -->
    <script src="js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/isotope.pkgd.min.js"></script>
    <script src="js/ajax-form.js"></script>
    <script src="js/waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <script src="js/imagesloaded.pkgd.min.js"></script>
    <script src="js/scrollIt.js"></script>
    <script src="js/jquery.scrollUp.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/nice-select.min.js"></script>
    <script src="js/jquery.slicknav.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/gijgo.min.js"></script>

    <!--contact js-->
    <script src="js/contact.js"></script>
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.form.js"></script>
    <script src="js/jquery.validate.min.js"></script>
    <script src="js/mail-script.js"></script>

    <script src="js/main.js"></script>
 	<script src="js/aos.js"></script>
  <script>
   AOS.init();


	$(document).on('click', '#searchbtn', function () {
		var searchinput = $('#searchinput').val();

		 location.href = 'search/index.php?search='+searchinput;
	});
  $('#searchinput').on('keypress', function (e) {
        if(e.which === 13){


           var searchinput = $('#searchinput').val();

       		 location.href = 'search/index.php?search='+searchinput;


        }
  });

  </script>



</body>

</html>
