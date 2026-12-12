<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require get_template_directory().'/Classes/vendor/autoload.php';

$mail = new PHPMailer;

//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
// 3 = enable verbose debug output
$mail->SMTPDebug = 0;

$mail->isSMTP();                                        // Set mailer to use SMTP
//$mail->Host = 'smtp1.example.com;smtp2.example.com';  // Specify main and backup SMTP servers

$mail->SMTPAuth = true;

//$mail->Host = 'smtp.office365.com';             // Specify main and backup SMTP servers
$mail->Host = 'in-v3.mailjet.com';             // Specify main and backup SMTP servers

$mail->Username = 'c3cae5295b9240d451f1e074daa0bd89';    // SMTP username
$mail->Password = '7357533dbbd478f576b3dbc7fde51faf';                        // SMTP password

$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
//$mail->SMTPSecure = false;
//$mail->Port = 25;                                       // TCP port to connect to
$mail->Port = 587;                                       // TCP port to connect to

$mail->SMTPOptions = array(
	'ssl' => array(
		'verify_peer' => false,
		'verify_peer_name' => false,
		'allow_self_signed' => true
	)
);

/*
$mail->isSMTP();
$mail->Host = 'relay-hosting.secureserver.net';
$mail->Port = 25;
$mail->SMTPAuth = false;
$mail->SMTPSecure = false;
*/

$fromEmail = 'corina@vibrantevents.net';
$fromFName = 'Vibrant Events';
$fromLName = 'Info';

$mail->setFrom('corina@vibrantevents.net', $fromFName.' '.$fromLName);
$mail->addReplyTo($fromEmail, $fromFName.' '.$fromLName);

?>