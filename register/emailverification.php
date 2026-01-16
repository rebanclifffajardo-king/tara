<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>TARA</title>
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
	<!--Custom Font-->
	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
	<link rel="stylesheet" href="datatables/dataTables.bootstrap.css">

</head>
<body>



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
	<script type="text/javascript">
	 var code =getUrlVars()["code"];
	 checkAccount(code);

		function getUrlVars() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi,
    function(m,key,value) {
      vars[key] = value;
    });
    return vars;
  }

function checkAccount(code){
	 showLoading("VERIFYING YOUR ACCOUNT");



	var data = {
		'code': code
        };
	$.ajax({
        type: "POST",
        url: "php/confirmemail_1.php",
        data: data,
        cache: false,
        success:  function(data){
		 //alert(data);
        if(data=="success"){
         callAlertSuccess('You successfully created your account!');
        }if(data=="invalid"){
		showError('The verification link has already been expired!');

        }

        }
        });
	}
function showError(value){

		  Swal.fire({
        title:value,
        text: 'Please try again.',
        icon: 'error',
		allowEscapeKey: false,
		allowOutsideClick: false,
        confirmButtonText: 'Retry'
        }).then((result) => {
    if (result.value) {
		location.href = 'register.php';
    }
    })
        //end of sweet modal

}
function showLoading(title){
  //sweet modal success
	let timerInterval
	Swal.fire({
	allowEscapeKey: false,
	allowOutsideClick: false,
	title: title,
	html: 'Please wait for awhile ... ',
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
        icon: 'success',
		allowEscapeKey: false,
		allowOutsideClick: false,
        confirmButtonText: 'Continue'
        }).then((result) => {
    if (result.value) {
		location.href = 'login.php';
    }
    })
        //end of sweet modal
    }
	</script>


</body>
</html>
