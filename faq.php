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
#subtitletxt {
   font-size: 24px;
}

#listtxt {
font-size: 18px;
line-height: 2;
color: #7d84ab;
margin-bottom: 0;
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





	  <div class="recent_event_area section__padding">
        <div class="container">
        <div class="row">
                <div class="col-lg-12">
                    <div class="section_title text-center">
                        <h3 data-aos="fade-up" data-aos-duration="2000">Contributor's FAQ</h3>
                    </div>
                </div>
              
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="section_title text-justify mb-70">
                    <br/>
                    <h3 id="subtitletxt" data-aos="fade-up" data-aos-duration="2000" class="mb-45">What is an ETD repository?</h3>
                         <p data-aos="zoom-in" data-aos-duration="2000">An ETD or an electronic thesis and dissertation is an openly accessible digital version of your thesis or dissertation that will be kept by UMTC instead of hardbound copy. </p>
                        <br/>
                        <h3 id="subtitletxt" data-aos="fade-up" data-aos-duration="2000" class="mb-45">What is TARA?</h3>
                         <p data-aos="zoom-in" data-aos-duration="2000">TARA (Thesis Archiving and Research Application) is the official Institutional Repository of the University of Mindanao Tagum College. It identifies, acquires, maintains, preserves, and provides access to the University's digital institutional files and memory. This record management system streamlines the research archiving with the process of the conduct of the research study. </p>
                         <br/>
                         <h3 id="subtitletxt" data-aos="fade-up" data-aos-duration="2000" class="mb-45">Why should I submit to TARA?</h3>
                            <br/>
                       
                            <ul id="listtxt">
                                <li data-aos="fade-up" data-aos-duration="2000" class="mb-45">◉ Scholarly publications are conveyed and made accessible to a broad community while protecting the author's and the institution's copyright.</li>
                                <li data-aos="fade-up" data-aos-duration="2000" class="mb-45">◉ A substantial body of scholarly work is produced.</li>
                                <li data-aos="fade-up" data-aos-duration="2000" class="mb-45">◉ Research manuscripts are created and archived for the benefit of current and future users.</li>
                                <li data-aos="fade-up" data-aos-duration="2000" class="mb-45">◉ The academic and scientific potential of UMTC is discovered for the greater good.</li>
                                <li data-aos="fade-up" data-aos-duration="2000" class="mb-45">◉ A stronger commitment by the academic community to electronic publishing and digital libraries, leveraging their benefits to advance knowledge acquisition, scholarship, and research.</li>
                              

                            </ul>
                       
                     



                    </div>
                </div>
            </div>
	 

        </div>
    </div>
  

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
