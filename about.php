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

</style>
</head>

<body>
<!-- Load Facebook SDK for JavaScript -->
      <div id="fb-root"></div>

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




    <!-- popular_program_area_start  -->
    <div data-aos="fade-up" data-aos-duration="2000" data-scroll-index='1' class="popular_program_area section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section_title text-center">
                        <h3  data-aos="fade-up" data-aos-duration="2000" class="mb-45">About Us</h3>
                  <h4 data-aos="zoom-in" data-aos-duration="2000">The University of Mindanao acknowledges the vital role of research as a catalyst in the promotion of instruction and extension in higher education. As such, it focuses its strategic direction on the development of a strong research culture that would enable its faculty, staff and students to be engaged in research that is responsive to the local, regional and national development needs.</h4>
                    <br/>

                    <h4 data-aos="zoom-in" data-aos-duration="2000">The Research and Publication Center (RPC) was established to manage and implement the research program of the University. It specifically identifies commitment to: operate on a relevant research agenda; develop skilled, committed, conscientious, and prudent researchers; upgrade research-support mechanisms such as facilities, devices, policies and systems; produce, present, publish and practice researches that respond to the needs of the time and contribute to the sustainable development of society; and establish and sustain strategic linkages with external agencies for purposes of collaboration and funding.</h4>
                      <br/>
							<h4 data-aos="zoom-in" data-aos-duration="2000">Thesis Archiving and Research Application (TARA) connects researches under the University of Mindanao Tagum College together into one institutional repository thus, providing easy access to these studies.</h4>
								<br/>
							<h4 data-aos="zoom-in" data-aos-duration="2000">This research repository is the cyberinfrastructure to answer the needs for fast and easy research application.</h4>
								<br/>
                    </div>
                </div>
            </div>
            <div class="row">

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
	getContact();

  function getContact(){

	 $.ajax({
              type: "POST",
              url: "lms/admin/getContact.php",
              data: "",
              dataType: 'JSON',
              success:  function(response){

		  	 var len = response.length;


			    for(var i=0; i<len; i++){

				 var address = response[i].address;
				 var telephone = response[i].telephone;
				 var mobilephone = response[i].mobilephone;
				 var email = response[i].email;
				 var facebook = response[i].facebook;
				 var facebooklink = response[i].facebooklink;


				 $("#f_address").php('<a href="#"><i class="fa fa-building-o"></i> '+address+'</a>');
				 $("#f_telephone").php('<a href="#"><i class="fa fa-phone-square"></i> '+telephone+'</a>');
				 $("#f_mobilephone").php('<a href="#"><i class="fa fa-mobile"></i> '+mobilephone+'</a>');
				 $("#f_email").php('<a href="https://mail.google.com/mail/?view=cm&fs=1&to='+email+'&su=SUBJECT&body=BODY" target="_blank"><i class="fa fa-envelope"></i> '+email+'</a>');
				 $("#f_facebook").php('<a href="'+facebooklink+'"><i class="fa fa-facebook-square"></i> '+facebook+'</a>');
				 $("#phone_email").php('<span>'+telephone+'</span> <span>'+email+'</span>');




				}

              }

             });
  }




  </script>



</body>

</html>
