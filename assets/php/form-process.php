<?php

// --------------------------------------------------
// Error reporting - remove/disable after testing
// --------------------------------------------------

error_reporting(E_ALL);
ini_set('display_errors', 0);


// --------------------------------------------------
// Allow only POST request
// --------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    header('Content-Type: application/json');

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);

    exit;
}


// --------------------------------------------------
// Get form values
// --------------------------------------------------

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone_number'] ?? '');
$subject = trim($_POST['msg_subject'] ?? '');
$message = trim($_POST['message'] ?? '');


// --------------------------------------------------
// Validate fields
// --------------------------------------------------

if ($name === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Please enter your name.'
    ]);

    exit;
}


if ($email === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Please enter your email.'
    ]);

    exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ]);

    exit;
}


if ($phone === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Please enter your phone number.'
    ]);

    exit;
}


if ($subject === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Please enter your subject.'
    ]);

    exit;
}


if ($message === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Please enter your message.'
    ]);

    exit;
}


// --------------------------------------------------
// Remove newline characters from header fields
// --------------------------------------------------

$name = str_replace(["\r", "\n"], '', $name);
$email = str_replace(["\r", "\n"], '', $email);
$phone = str_replace(["\r", "\n"], '', $phone);
$subject = str_replace(["\r", "\n"], '', $subject);


// --------------------------------------------------
// Email settings
// --------------------------------------------------

$to = 'hello@adhiratech.io';

$from = 'hello@adhiratech.io';

$emailSubject = 'New Website Enquiry - ' . $subject;


// --------------------------------------------------
// Email message
// --------------------------------------------------

$emailBody = "


NEW WEBSITE CONTACT ENQUIRY
===========================

Name:
$name


Email:
$email


Phone Number:
$phone


Subject:
$subject


Message:
$message


===========================
Sent from Adhira Tech website
";


// --------------------------------------------------
// Email headers
// --------------------------------------------------

$headers = "From: Adhira Tech <$from>\r\n";

$headers .= "Reply-To: $email\r\n";

$headers .= "MIME-Version: 1.0\r\n";

$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";


// --------------------------------------------------
// Send email
// --------------------------------------------------

$mailSent = mail(
    $to,
    $emailSubject,
    $emailBody,
    $headers
);


// --------------------------------------------------
// Return response
// --------------------------------------------------

header('Content-Type: application/json');


if ($mailSent) {

    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your message has been sent successfully.'
    ]);

    exit;
}


http_response_code(500);

echo json_encode([
    'success' => false,
    'message' => 'Unable to send your message. Please try again later.'
]);

exit;
