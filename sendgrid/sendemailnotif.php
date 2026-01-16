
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
$emailTo =$_POST['emailTo'];
$htmlcontent =$_POST['htmlcontent'];
$subjectTitle =$_POST['subjectTitle'];
$name =$_POST['name'];
*/

$emailTo ="rebanclifffajardo@gmail.com";
$htmlcontent ="
<html>
<head>
<title></title>
</head>
<body>
<h4><b style='color: blue;'>TN#000001</b>: You received a payment from Raye D. Ban for  month 1: (09/22/2019) </h4>
<br/>
<h3 style='color: blue;'>PHP 266.67</h3>
<br/>
<table>
<h4>Your Payment Summary</h4>
<tr>
<th>Transaction ID:</th><td>TN#000001</td>
</tr><tr>
<th>Name of Borrower:</th><td>Raye D. Ban</td>
</tr><tr>
<th>Date Paid:</th><td>09/22/2019</td>
</tr><tr>
<th>Status:</th><td>ON TIME</td>
</tr><tr>
<th>Total:</th><td>PHP 266.67</td>
</tr>
</table>
<br/>
Thank you for choosing Micro-Lending Buddy App!
</body>
</html>


";
$subjectTitle ="You received a payment";
$name ="John JEfferson";



$subject_content =$subjectTitle;
$body_content =$htmlcontent;


use \SendGrid\Mail\From as From;
use \SendGrid\Mail\To as To;
use \SendGrid\Mail\Subject as Subject;
use \SendGrid\Mail\PlainTextContent as PlainTextContent;
use \SendGrid\Mail\HtmlContent as HtmlContent;
use \SendGrid\Mail\Mail as Mail;

$from = new From("microlendingbuddy@gmail.com", "Micro-Lending Buddy");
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
$email->setTemplateId("9f3252a2-ae19-45c7-b34a-0dc2d2302d0d");
//$email->setTemplateId("d-b15919e993c441709e281c0beedd5e6c");
//$sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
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



?>