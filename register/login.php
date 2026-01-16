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
  <link rel="stylesheet" href="sweet_alert/src/sweetalert2.min.css">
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
    <a href="#">SIGN-IN AS REGULAR USER</a>
               <div class="card-tools">
                  <ul class="nav nav-pills ml-auto">

                    <li class="nav-item">
                      <a class="nav-link active" href="#sign-in" data-toggle="tab">SIGN-IN </a>
                    </li>

                  </ul>
                </div>
              </div><!-- /.card-header -->
    <div class="card-body register-card-body">
	<div class="tab-content p-0">
   <div class="tab-pane active" id="sign-in" >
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
            <button type="button" id="loginbtn" class="btn btn-danger btn-block">LOGIN</button>
           <br/>
  <a  href="admin.php" class="float-right">SIGN-IN AS ADMINISTRATOR</a>
<br/>
 <a href="index.php" class="float-right"> Create New Account</a>
<br/>
 <a href="../index.php"  class="float-right"> Go Home  </a> 
		 </div>
          <!-- /.col -->
        </div>



      </form>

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
<script src="sweet_alert/src/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script>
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
      var type= $('#type').val();
      var book_id= $('#book_id').val();
      if(type=="search"){
        location.href = '../search/search.php?id='+book_id;
        return;
      }
      if(type=="upload"){
        	location.href = 'upload.php';
        return;
      }
		location.href = '../dashboard/index.php';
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

</script>


</body>
</html>
