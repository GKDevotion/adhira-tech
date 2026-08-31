<?php

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: contact.php');
    exit;
}


// --------------------------------------------------
// Get Form Data
// --------------------------------------------------

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone_number'] ?? '');
$subject = trim($_POST['msg_subject'] ?? '');
$message = trim($_POST['message'] ?? '');


// --------------------------------------------------
// Validate Required Fields
// --------------------------------------------------

if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($subject) ||
    empty($message)
) {

    die('Please fill in all required fields.');
}


// --------------------------------------------------
// Validate Email
// --------------------------------------------------

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die('Please enter a valid email address.');
}


// --------------------------------------------------
// Security - Prevent Header Injection
// --------------------------------------------------

$name = str_replace(["\r", "\n"], '', $name);
$email = str_replace(["\r", "\n"], '', $email);
$phone = str_replace(["\r", "\n"], '', $phone);
$subject = str_replace(["\r", "\n"], '', $subject);


// --------------------------------------------------
// Email Configuration
// --------------------------------------------------

$to = 'hello@adhiratech.io';

$fromEmail = 'hello@adhiratech.io';

$emailSubject = 'New Contact Form Enquiry - ' . $subject;


// --------------------------------------------------
// Email Body
// --------------------------------------------------

$emailBody = "

You have received a new enquiry from your website.

----------------------------------------
CONTACT DETAILS
----------------------------------------

Name: $name

Email: $email

Phone Number: $phone

Subject: $subject

----------------------------------------
MESSAGE
----------------------------------------

$message

----------------------------------------
This email was sent from your website contact form.
----------------------------------------

";


// --------------------------------------------------
// Email Headers
// --------------------------------------------------

$headers = [];

$headers[] = 'From: Adhira Tech <hello@adhiratech.io>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';


// --------------------------------------------------
// Send Email
// --------------------------------------------------

$mailSent = mail(
    $to,
    $emailSubject,
    $emailBody,
    implode("\r\n", $headers)
);


// --------------------------------------------------
// Response
// --------------------------------------------------

if ($mailSent) {

    header('Location: contact.php?success=1');
    exit;
} else {

    header('Location: contact.php?success=0');
    exit;
}
