
<?php
require 'vendor/autoload.php'; // If you're using Composer (recommended)
// Comment out the above line if not using Composer
// require("<PATH TO>/sendgrid-php.php");
// If not using Composer, uncomment the above line and
// download sendgrid-php.zip from the latest release here,
// replacing <PATH TO> with the path to the sendgrid-php.php file,
// which is included in the download:
// https://github.com/sendgrid/sendgrid-php/releases




/*
$emailTo ="rc.fajardo@smctagum.edu.ph";
$subjectTitle ="Confirm your email for TARA";
$name ="Sam D. Sepiol"; 
$code ="1234"; 
*/
 
$emailTo=$_POST['emailTo'];
$subjectTitle=$_POST['subjectTitle'];
$name =$_POST['name']; 
$code =$_POST['code']; 
 
	$htmlcontent='';
	$htmlcontent.='<html>';
	$htmlcontent.='<head><title></title></head>';
	$htmlcontent.='<body><br/>';
	$htmlcontent.='<span style="font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">Hello <b>';
	$htmlcontent.=$name. '</b>,<br/><br/>Good day!<br/><br/>Thank you for using <b>(TARA) Thesis Archiving and Research Application.</b><br/><br/>We are requesting that you do this step in order to complete your registration. Please confirm your email address by clicking the big red button below.<br/><br/>All the best, <br/><br/><b>Ms. Zoida</b><br/>Administrator, TARA</span>';
	$htmlcontent.='<br/><br/>';
	$htmlcontent.='<a href="umrepo.online/register/emailverification.php?code='.$code.'"';
	$htmlcontent.='style="background-color: #dc3545;border-color:#dc3545;border-radius:6px;border-width:1px;color:#ffffff;display:inline-block;font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;font-size:16px;font-weight: bold;letter-spacing:0px;line-height:16px;padding:12px 18px 12px 18px;text-align:center;text-decoration:none;"';
	$htmlcontent.='>';
	$htmlcontent.='CONFIRM EMAIL</a>';
	$htmlcontent.='</body>';
	$htmlcontent.='</html>';
 

$subject_content =$subjectTitle;
$body_content =$htmlcontent;


use \SendGrid\Mail\From as From;
use \SendGrid\Mail\To as To;
use \SendGrid\Mail\Subject as Subject;
use \SendGrid\Mail\PlainTextContent as PlainTextContent;
use \SendGrid\Mail\HtmlContent as HtmlContent;
use \SendGrid\Mail\Mail as Mail;

$from = new From("clarasummers822@gmail.com", "Thesis Archiving and Research Application");
$tos = [ 
    new To(
        $emailTo,
        $name,
        [
            '-name-' => $name,
            '-city-' => $name
        ]
    )
];
$subject = new Subject($subject_content); 
$plainTextContent = new PlainTextContent(
    "I'm replacing the **body tag**"
);
$htmlContent = new HtmlContent($body_content);
$email = new Mail(
    $from,
    $tos,
    $subject,
    $plainTextContent,
    $htmlContent
);
$email->setTemplateId("b3b0508c-0da2-43cd-bd58-cb0daeb62300");

$sendgrid = new \SendGrid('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');
try {
    $response = $sendgrid->send($email);
    print $response->statusCode() . "\n";
    print_r($response->headers());
    print $response->body() . "\n";
	
	echo $emailTo;
} catch (Exception $e) {
    echo 'Caught exception: '.  $e->getMessage(). "\n";
}


//header("location: https://mail.google.com/mail/u/0/");
?>