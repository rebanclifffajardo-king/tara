<?php
require 'vendor/autoload.php'; // If you're using Composer (recommended)
// Comment out the above line if not using Composer
// require("<PATH TO>/sendgrid-php.php");
// If not using Composer, uncomment the above line and
// download sendgrid-php.zip from the latest release here,
// replacing <PATH TO> with the path to the sendgrid-php.php file,
// which is included in the download:
// https://github.com/sendgrid/sendgrid-php/releases

$email = new \SendGrid\Mail\Mail();
$email->setFrom("rebanclifffajardo@gmail.com", "MICRO-LENDING BUDDY EMAIL NOTIFICATION");
$email->setSubject("MICRO-LENDING BUDDY");
$email->addTo("mapale11@gmail.com", "Example User");
$email->addContent("text/plain", "This email is created by Rebandsome.");
$email->addContent(
    "text/html", "<strong>Kneel before me</strong>"
);
//$sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
$sendgrid = new \SendGrid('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');
try {
    $response = $sendgrid->send($email);
    print $response->statusCode() . "\n";
    print_r($response->headers());
    print $response->body() . "\n";
} catch (Exception $e) {
    echo 'Caught exception: '. $e->getMessage() ."\n";
}
?>
