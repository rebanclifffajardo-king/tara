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
<div class="col-lg-12" style="width: 600px;">
  <div class="register-logo">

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
                      <a id="uploadtab" class="nav-link active" href="#upload" data-toggle="tab">SUBMISSION </a>
                    </li>
                    <li class="nav-item">
                      <a id="statustab" class="nav-link " href="#status" data-toggle="tab">STATUS </a>
                    </li>

                  </ul>
                </div>
              </div><!-- /.card-header -->
    <div class="card-body register-card-body">
	<div class="tab-content p-0">
   <div class="tab-pane active" id="upload" >
		<form enctype="multipart/form-data">
		<!--<input id="upload" type=file   accept="text/html" name="files[]" size=30> -->

		<label>Research Title</label><br/>
		<div class="input-group mb-3">
		<input type="text" class="form-control" placeholder="Document Title" id="title">

			<div class="input-group-append">
			<div class="input-group-text">
			<span class="fas fa-book"></span>
			</div>
			</div>
			</div>

			<label>Author/s (Firstname M.I. Lastname)</label> <small>-separate by comma for multiple authors</small><br/>

			<div class="input-group mb-3">
			<input type="text" class="form-control" placeholder="Firstname M.I. Lastname" id="author">

			<div class="input-group-append">
			<div class="input-group-text">
			<span class="fas fa-user"></span>
			</div>
			</div>
			</div>
			<label>Date Published </label> <small>(Month, Year)</small><br/>
			<div class="input-group mb-3">
			<input type="text" class="form-control" placeholder="January, 2021" id="publishdate">

			<div class="input-group-append">
			<div class="input-group-text">
			<span class="fas fa-calendar"></span>
			</div>
			</div>
			</div>
      <label>Document Type</label><br/>

      <div class="input-group mb-3">
          <select class="form-control" id="doc_type" >
              <option  >Document Type</option>
                <option  >Undergraduate Study</option>
                <option  >Institutional Research</option>
                <option  >Graduate School</option>
                          </select>

        <div class="input-group-append">
        <div class="input-group-text">
        <span class="fas fa-book-open"></span>
        </div>
        </div>
        </div>
			<div class="form-group">
			<label>Turnitin Result</label> <code>(.html)</code><br/>
			<div class="custom-file">
			<input type="file"  accept="text/html" class="custom-file-input" name="files" id="files">
			<input type="hidden"  id="file-attach-name" />
			<label class="custom-file-label"  for="file-attach">Choose file</label>
			</div>

			</div>
			<div class="form-group">
			<label>Full Document File</label> <code>(.pdf)</code><br/>
			<div class="custom-file">
			<input type="file"  accept="pdf" class="custom-file-input" name="pdffiles" id="pdffiles">
			<input type="hidden"  id="file-attach-name" />
			<label class="custom-file-label"  for="file-attach">Choose file</label>
			</div>

			</div>

		</form>
		<div id="alert_status">
		<!--
   <div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5 ><i class="icon fas fa-check"></i>PASS</h5>
                  Similarity Index 20.4%
                </div>
				-->
     </div>
	 <label>Abstract</label>
                <div class="mb-3">
                <textarea class="form-control" rows=10   placeholder="Place some text here" id="abstracttext" ></textarea>
                </div>
          <div class="form-check">
          <input type="checkbox" class="form-check-input" id="chkagree" name="chkagree" value="something">
          <label class="form-check-label" for="chkagree">I agree to the <a id="btnAgree" href="#">Data Privacy Agreement </a></label>
        </div>
        <br/>
	 <button disabled type="button" id="nextbtn" class="btn btn-default btn-block">Next</button>
       <br/>
	   <center><a href="../dashboard/index.php"><u> View My Account </u></a> </center>
    </div>
  <div class="tab-pane" id="status" >
			<dl class="row">
			<dt class="col-sm-4">Document Name</dt>
			<dd class="col-sm-8" id="documentname_">-</dd>
			<dt class="col-sm-4">Similarity Index</dt>
			<dd class="col-sm-8" id="s_score">-</dd>
			<dd class="col-sm-8 offset-sm-4">PASS</dd>
			<dt class="col-sm-4">Progress</dt>
			<dd class="col-sm-8">
			<div class="progress-group">
                      For Approval
                      <span class="float-right">50/100%</span>
                      <div class="progress progress-lg">
                        <div class="progress-bar bg-warning" style="width: 50%"></div>
                      </div>
                    </div></dd>

			</dd>
			</dl>


   		</form>
   <div class="alert alert-warning alert-dismissible">
                 <!-- <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button> -->
                  <h5><i class="icon fas fa-exclamation-triangle"></i>PENDING</h5>
                  Your documents are pending approval. You will receive a notification once approved.
                </div>
      <center><a href="../dashboard/index.php"><u> View My Account </u></a> </center>
	</div>
</div>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->
<span id="error" style="color:red;">

    </span>

    <div class="modal fade" id="modal-agree" data-backdrop="static" data-keyboard="false" >
    <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header"  style="background-color: #dc3545;color: white;">
    <h4 class="modal-title">Data Privacy Agreement</h4>

    </div>
    <div class="modal-body">
        <p style="text-align: justify;">
          By clicking <i>I Agree</i>, I/we (as <i>Data Subject</i>) grant my/our free, voluntary and unconditional consent to the collection and processing of all Personal Data , and account or transaction information or records (collectively, the "Information") relating to me/us disclosed/transmitted by me/us in person or by my/our authorized agent/representative/s to the information database system of the University of Mindanao Tagum College and/or any of its authorized agent/s or representative/s as Information controller, by whatever means in accordance with Republic Act (R.A.) 10173, otherwise known as the “Data Privacy Act of 2012” of the Republic of the Philippines, including its Implementing Rules and Regulations (IRR) as well as all other guidelines and issuances by the National Privacy Commission (NPC).
        <br/>    <br/>
          I grant the University of Mindanao Tagum College the rights to distribute copies of my/our thesis and dissertation, to publish the work in department journals and to give open access to my uploaded work in accordance to the provision of RA 8293 (IP Code of the Philippines).


        </p>


    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
    <button id="btnAgreemodal" type="button" class="btn btn-danger" data-dismiss="modal">Agree</button>
    </div>
    </div>
    <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
    </div>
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
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script>
$(document).ready(function () {
  bsCustomFileInput.init();
});
</script>
<script type="text/javascript">
$(function() {
  var pass= false;

username="";
$("#chkagree").change(function(event) {
   var checkbox = event.target;
   if (checkbox.checked) {
       if(pass) $("#nextbtn").attr("disabled", false);
       else $("#nextbtn").attr("disabled", true);
       //Checkbox has been checked
   } else {
      $("#nextbtn").attr("disabled", true);
   }
});

 document.getElementById('files').addEventListener('change', handleFileSelect, false);
 function handleFileSelect(evt) {
 var files = evt.target.files; // FileList object
 // use the 1st file from the list
		f = files[0];
	  var reader = new FileReader();

	  reader.onload = (function(theFile) {
        return function(e) {

         // jQuery( '#ms_word_filtered_html' ).val( e.target.result );
		 var datavalue = e.target.result;
		 var search = datavalue.search('<div class="similarity_percent">');
 	//alert(search);

	// var result = datavalue.substring(search,(search+40) );

		var result = datavalue.substring(search,(search+32) );
		//var checkval = datavalue.substring((search+32),(search+34));
		//	console.log(checkval);

		var srch=true;
		var pos= 32;
		var value="";
		 while(srch){
			var checkval = datavalue.substring((search+pos),(search+pos+1));
			console.log(checkval);

			 if(isNaN(checkval)){
			 if(checkval==".") value = value+""+checkval;
			 else  {
			 srch =false;
			  break;
				}


			 }else{
			 value = value+""+checkval;
			 }
			pos++;

		 }
		// alert(value);
		console.log("SIMILARITY INDEX:"+value+"%");
		var html ="";
		if(value<=25){

		// alert(value+ " PASS");
			html='';
			html+='<div class="alert alert-success alert-dismissible">';
		//	html+='<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
			html+='<h5 ><i class="icon fas fa-check"></i>PASS</h5>';
			html+='Similarity Index '+value+' %</div>';

      pass = true;
      var chkagree = $('#chkagree').is(':checked');
      console.log("chkagree: "+chkagree);
      console.log("pass: "+pass);
      if(!chkagree) {
	       $("#nextbtn").attr("disabled", true);
      }else{

        	$("#nextbtn").attr("disabled", false);
      }



		}
		if(value>=25){
		// alert(value+ " FAIL");
			html='';
			html+='<div class="alert alert-danger alert-dismissible">';
			//html+='<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
			html+='<h5 ><i class="icon fas fa-close"></i>FAIL</h5>';
			html+='Similarity Index '+value+' %</div>';

      pass = false;

			$("#nextbtn").attr("disabled", true);
		}

		$("#s_score").html(value+" %");
		$("#alert_status").html(html);


		// alert(datavalue);
        };
      })(f);
	   reader.readAsText(f);
 //alert("hello");
 }

 getSession();
function showRegModal(){
Swal.fire({
  icon: 'warning',
  title: 'Please create an account to proceed',
  text: 'Click the register button below.',
  allowEscapeKey: false,
  allowOutsideClick: false,
  confirmButtonText: 'REGISTER',
  footer: '<a href="login.php?type=upload">I have an existing account</a>'
}).then((result) => {
		if (result.value) {
			location.href = 'index.php?type=upload';


		}
		})
}
function getSession(){

		var data = {
		'session': 1
        };
		$.ajax({
		url: "php/getsession.php",
		method: "POST",
		data:data,
		cache: false,
		success: function (response) {
		if(response=="expired")showRegModal();
		else username= response;

		}
		});

  }

//disable status tab
 $('#statustab').css('pointer-events', 'none');
$(document).on('click', '#nextbtn', function () {



		var title = $('#title').val();
		var author = $('#author').val();
		var publishdate = $('#publishdate').val();
    var doc_type=$('#doc_type').val();
		var abstracttext = $('#abstracttext').val();
	    var fulldocument=$('#pdffiles').val();
	    var turnitin=$('#files').val();

		$('#documentname_').text(title);

		if(title==""){
			showError('Please input the document title.');
		return;
		}
		if(author==""){
			showError('Please input the author/s.');
		return;
		}
		if(publishdate==""){
		showError('Please input the published date.');
		return;
		}
		if(abstracttext==""){
		showError('Please input the abstract.');
		return;
		}

		if(fulldocument==""){
		showError('Please upload your full document.');
		return;
		}
		 if(turnitin==""){
		showError('Please upload your turnitin result.');
		return;
		}
    if(doc_type=="Document Type"){
   showError('Please select your document type.');
   return;
   }
		uploadDocuments(title,author,publishdate,abstracttext,fulldocument,turnitin,doc_type);

	});

	function uploadDocuments(title,author,publishdate,abstracttext,fulldocument,turnitin,doc_type){
	Swal.fire({
			title:'Are you sure you want to submit your document?',
			text: 'Please double check the information.',
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Yes, Please proceed!',
			cancelButtonText: 'No, cancel!',
			reverseButtons: true
			}).then((result) => {
			if (result.value) {
			 	//showLoading('Saving your content to server. Please wait...');

			var data = {
				'title': title,
				'author': author,
				'publishdate': publishdate,
				'abstracttext': abstracttext,
        'doc_type': doc_type,
				'username': username
				};
				$.ajax({
				type: "POST",
				url: "php/upload_document.php",
				data: data,
				cache: false,
				success:  function(data){


				if(data!=""){
            //showError(data);
				  uploadFile(data);
				}

				}

				});


			}
			})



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



function uploadFile(usercode) {


var turnitin = $('#files')[0].files[0];
var fulldocument = $('#pdffiles')[0].files[0];
var fdata = new FormData();
fdata.append('file',turnitin);
fdata.append('file1',fulldocument);
fdata.append('usercode', usercode);
fdata.append('username', username);
ajaxFileUpload(fdata);


}

  var ajaxFileUpload = function (data) {
	  	showLoading('Saving your documents to server. Please wait...');
    var xhr = new XMLHttpRequest();
	xhr.open("POST", "php/file_upload_parser.php", true);

    xhr.upload.addEventListener("progress", progressHandler, false);
    xhr.addEventListener("load", file_completeHandler, false);
    xhr.addEventListener("error", errorHandler, false);
    xhr.addEventListener("abort", abortHandler, false);
    xhr.send(data);
};


  function progressHandler(event) {
    var percent = (event.loaded / event.total) * 100;
   // var progressbar = document.getElementById("progressbarid");
    //  progressbar .style.width = Math.round(percent) + "%";
     // $('#status').text(Math.round(percent) + "% uploaded... please wait");
  }

  function file_completeHandler(event) {
   // var progressbar = document.getElementById("progressbarid");
  //  progressbar .style.width = "100%";

    var status = event.target.responseText;
	showLoading('Saving your documents to server. Please wait...');
    if(status=="0" || status==0){
	showError("Error in uploading the file.");
    }if(status=="1" || status==1){
		$('#files').val("");
		$('#pdffiles').val("");
	//callAlertSuccess('You successfully submitted your documents.', 'Your request is subject for approval. You will receive a notification for the update.');
		sendEmail();
		$('#uploadtab').css('pointer-events', 'none');
		$('#statustab').css('pointer-events', 'auto');
		$('#statustab').trigger('click');

   }

  }

  function errorHandler(event) {
      showError("Upload Failed");//
  }

  function abortHandler(event) {
      showError("Upload Aborted");//
  }
});
function sendEmail(){
	var subject = "NEW ARCHIVE REQUEST";
	var type = "ARCHIVE REQUEST";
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
        //  callAlertSuccess(data, data);

		callAlertSuccess('You successfully submitted your documents.', 'Your request is subject for approval. You will receive a notification for the update.');

        }
        });

	}
function callAlertSuccess(title,textcontent){

    Swal.fire({
        title:title,
		allowEscapeKey: false,
		allowOutsideClick: false,
        text: textcontent,
        icon: 'success',
        confirmButtonText: 'OK'
        }).then((result) => {
  if (result.value) {
   // location.reload(true);
  // location.href="../index.php";
  }
})
        //end of sweet modal error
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

    $(document).on('click', '#chkagree', function () {
       $('#modal-agree').modal('show');
   });
    $(document).on('click', '#btnAgree', function () {
       $('#modal-agree').modal('show');
   });
   $(document).on('click', '#btnAgreemodal', function () {
     $("#chkagree").prop("checked", true);

  });

  /*
  var chkagree = $('#chkagree').is(':checked');
  console.log("chkagree: "+chkagree);
  console.log("pass: "+pass);
  if(!chkagree) {
     $("#nextbtn").attr("disabled", true);
  }else{

      $("#nextbtn").attr("disabled", false);
  }
  */


</script>

</body>
</html>
