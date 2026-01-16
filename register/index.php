<?php
session_start();

  $log_user= $_SESSION['username'];
  $log_name= $_SESSION['name'];
  $book_id= $_GET['book_id'];
  $type= $_GET['type'];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>TARA</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <!--Sweet Alert 2 -->
  <link rel="stylesheet" href="sweet_alert/dist/sweetalert2.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="plugins/toastr/toastr.min.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="hold-transition register-page">
<div class="register-box" style="width: 400px;">
  <div class="register-logo">
    <input type="hidden" id="book_id" value="<?php echo $book_id; ?>" />
    <input type="hidden" id="type" value="<?php echo $type; ?>" />
  </div>

  <div class="card">
  <div class="card-header" style="background-color: #dc3545;color: white;">

		<img src="../img/um_logo.png" alt="" width="40px" height="40px">
		 <span>Thesis Archiving and Research Application  </span>

            </div>
      <div class="card-header">

               <div class="card-tools">
                  <ul class="nav nav-pills ml-auto">
                    <li class="nav-item">
                      <a class="nav-link active" href="#sign-up" data-toggle="tab">SIGN-UP </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link " href="#sign-in" data-toggle="tab">SIGN-IN </a>
                    </li>

                  </ul>
                </div>
              </div><!-- /.card-header -->
    <div class="card-body register-card-body">
	<div class="tab-content p-0">
   <div class="tab-pane " id="sign-in" >
    <form role="form" method="post">

        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email Address" id="email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" id="password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

	   <br/>
        <div class="row">

          <!-- /.col -->
          <div class="col-12">
           <button  type="button" id="loginbtn" class="btn btn-danger btn-block">LOGIN</button>
           <br/>
		   <a  href="admin.php" class="float-right">SIGN-IN AS ADMINISTRATOR</a>

		 </div>
          <!-- /.col -->
        </div>
      </form>
	  <br/>
	    <center><a href="../index.php"><u> Go Home </u></a> </center>
    </div>
  <div class="tab-pane active" id="sign-up" >
      <form role="form" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Full Name" id="reg_fullname">

          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-address-card"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Contact Number" id="reg_phone">

          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>
		<div class="input-group mb-3">
        <select class="form-control" id="seltype">
            <option  >Type of Registration</option>
                        </select>
        </div>
		<div class="input-group mb-3">
        <select class="form-control" id="selprogram">
            <option  >Select Program</option>
                        </select>
        </div>

        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email Address" id="reg_email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" id="reg_password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Retype password" id="reg_cpassword">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
	   <br/>
        <div class="row">

          <!-- /.col -->
          <div class="col-12">
		    <button  type="button" id="registerbtn" class="btn btn-danger btn-block">REGISTER</button>
            </div>
          <!-- /.col -->

        </div>

      </form>
	  <br/>
	    <center><a href="../index.php"><u> Go Home </u></a> </center>
	</div>
</div>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->
<span id="error" style="color:red;">

</span>
<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- Toastr -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<!-- Toastr -->
<script src="plugins/toastr/toastr.min.js"></script>
<!-- Sweet Alert 2 -->
<script src="sweet_alert/dist/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script>
 function validateEmail(email) {
    const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
}


$(document).on('click', '#registerbtn', function () {
		var fullname = $('#reg_fullname').val();
		var email = $('#reg_email').val();
		var phone = $('#reg_phone').val();
		var password = $('#reg_password').val();
		var cpassword = $('#reg_cpassword').val();
		var type = $('#seltype').val();
		var program = $('#selprogram').val();
		if(email==""){
			showError('Please input your email.');
			  $('#email').addClass("is-invalid");
		return;
		}
		if(validateEmail(email)==false){
			showError('Please input a valid email address.');
			  $('#email').addClass("is-invalid");
		return;
		}
		if(password==""){
			showError('Please input your password.');
			 $('#password').addClass("is-invalid");
		return;
		}
		if(cpassword==""){
			showError('Please input your password.');
			 $('#cpassword').addClass("is-invalid");
		return;
		}
		if(type==""){
			showError('Please select the type of registration.');
			 $('#type').addClass("is-invalid");
		return;
		}
		if(phone==""){
			showError('Please enter your phone number.');
			 $('#reg_phone').addClass("is-invalid");
		return;
		}
		if(program==""){
			showError('Please select a program.');
			 $('#program').addClass("is-invalid");
		return;
		}
		if(program=="Program"){
			showError('Please select a program.');
			 $('#program').addClass("is-invalid");
		return;
		}
		if(type=="Type of Registration"){
			showError('Please select the type of registration.');
			 $('#type').addClass("is-invalid");
		return;
		}
		if(password!=cpassword){
			showError('Your passwords must be the same.');
			 $('#password').addClass("is-invalid");
			 $('#cpassword').addClass("is-invalid");
		return;
		}

		//checkRegAccount(email,password,fullname,type,program);
		 checkRegAccountPending(email,password,fullname,type,program,phone);
	});
	function checkRegAccount(email,password,fullname,type,program,phone){
	 showLoading('Validating your account. Please wait...');
	var data = {
		'email': email,
		'password': password,
		'fullname': fullname,
		'type': type,
		'phone': phone,
		'program': program
        };
	$.ajax({
        type: "POST",
        url: "php/registeraccount.php",
        data: data,
        cache: false,
        success:  function(data){
		// alert(data);
        if(data=="success"){
        callAlertSuccess('You successfully created your account!');
        }if(data=="exist"){
		showError('The email address is already associated to another account!');

        }

        }
        });
	}
	var randomString = function (len, bits)
{
    bits = bits || 36;
    var outStr = "", newStr;
    while (outStr.length < len)
    {
        newStr = Math.random().toString(bits).slice(2);
        outStr += newStr.slice(0, Math.min(newStr.length, (len - outStr.length)));
    }
    return outStr.toUpperCase();
};


	function checkRegAccountPending(email,password,fullname,type,program,phone){
	 showLoading('Validating your account. Please wait...');
	 var code = randomString(12, 16); //generate code
	var data = {
		'email': email,
		'password': password,
		'fullname': fullname,
		'type': type,
		'code': code,
		'phone': phone,
		'program': program
        };
	$.ajax({
        type: "POST",
        url: "php/registeraccountpending.php",
        data: data,
        cache: false,
        success:  function(data){
		// alert(data);
        if(data=="success"){
			sendEmail(email,fullname,code);

        }if(data=="exist"){
		showError('The email address is already associated to another account!');

        }

        }
        });
	}

	function sendEmail(email,name,code){
	var subject = "Confirm your email for TARA";
	 showLoading('Sending confirmation email to your account. Please wait...');

	/*
	var htmlcontent="";
		htmlcontent+='<html>';
		htmlcontent+='<head><title></title></head>';
		htmlcontent+='<body>';
		htmlcontent+='<span style="font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">Hello<b>';
		htmlcontent+=' '+name+'</b>,<br/><br/>Good day!<br/><br/>Thank you for using <b>(TARA) Thesis Archiving and Research Application.</b><br/><br/>We are requesting that you do this step in order to complete your registration. Please confirm your email address by clicking the big read button below.<br/><br/>All the best, <br/><br/><b>Ms. Zoida</b><br/>Administrator, TARA</span>';
		htmlcontent+='<br/><br/>';
		htmlcontent+='<a href="http://localhost/TARA/register/php/confirmemail.php?code='+code+'" ';
		htmlcontent+='style="background-color: #dc3545;border-color:#dc3545;border-radius:6px;border-width:1px;color:#ffffff;display:inline-block;font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;font-size:16px;font-weight: bold;letter-spacing:0px;line-height:16px;padding:12px 18px 12px 18px;text-align:center;text-decoration:none;"';
		htmlcontent+='>';
		htmlcontent+='CONFIRM EMAIL</a>';
		htmlcontent+='</body>';
		htmlcontent+='</html>';
		*/
		/*
		 callAlertSuccessEmail('Registration Pending for Verification','We sent a verification message to your email address to confirm your account.');
	     location.href ="https://umrepo.online/sendgrid/sendemailnotiftara.php?emailTo="+email+"&subjectTitle="+subject+"&name="+name+"&code="+code;
		*/

	var data = {
		'emailTo': email,
		'subjectTitle': subject,
		'name': name,
		'code': code
        };
	$.ajax({
        type: "POST",
        url: "../sendgrid/sendemailnotiftara.php",
        data: data,
        cache: false,
        success:  function(data){
	//	alert(data);
		callAlertSuccessEmail('Registration Pending for Verification','We sent a verification message to your email address to confirm your account.');



        }
        });

	}
$(document).on('click', '#loginbtn', function () {
		var email = $('#email').val();
		var password = $('#password').val();
		if(email==""){
			showError('Empty Fields');
		return;
		}
		if(password==""){
			showError('Empty Fields');
		return;
		}
		checkAccount(email,password);

	});


	function checkAccount(email,password){
	 showLoading('Validating your account. Please wait...');
	var data = {
		'email': email,
		'password': password
        };
	$.ajax({
        type: "POST",
        url: "php/checkaccount.php",
        data: data,
        cache: false,
        success:  function(data){
		//alert(data);
        if(data=="success"){
        callAlertSuccess('You successfully login your account!');
        }if(data=="invalid"){
		showError('The account doesnt exist!');

        }

        }
        });
	}
	    function callAlertSuccess(title){

    Swal.fire({
        title:title,
        text: '',
        icon: 'success',
		allowEscapeKey: false,
		allowOutsideClick: false,
        confirmButtonText: 'Continue'
        }).then((result) => {
    if (result.value) {
		location.href = '../dashboard/index.php';
    }
    })
        //end of sweet modal error
    }
	function callAlertSuccessEmail(title,text){

    Swal.fire({
        title:title,
        text: text,
        icon: 'success',
		allowEscapeKey: false,
		allowOutsideClick: false,
        confirmButtonText: 'Continue'
        }).then((result) => {
    if (result.value) {
		 location.href="../index.php";
    }
    })
        //end of sweet modal error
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
	html: 'You will be redirected shortly ',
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
  getType();
  getProgram();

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

				 $('#seltype').append($('<option>', {value:type, text:type}));

              }


             }
		  });
   }
   function getProgram(){

     var data = {
              'id': "1"
              };

			   $.ajax({
              type: "GET",
              url: "php/getprogram.php",
              data: data,
              dataType: 'JSON',
              success:  function(response){

		  	 var len = response.length;

			    for(var i=0; i<len; i++){


				 var id = response[i].id;
				 var program = response[i].program;

				 $('#selprogram').append($('<option>', {value:program, text:program}));

              }


             }
		  });
   }

</script>


</body>
</html>
