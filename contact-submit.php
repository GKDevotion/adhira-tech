<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Get Form Data
|--------------------------------------------------------------------------
*/

$name         = trim($_POST['name'] ?? '');
$email        = trim($_POST['email'] ?? '');
$phone_number = trim($_POST['phone_number'] ?? '');
$msg_subject  = trim($_POST['msg_subject'] ?? '');
$message      = trim($_POST['message'] ?? '');


/*
|--------------------------------------------------------------------------
| Validate Required Fields
|--------------------------------------------------------------------------
*/

if (
    empty($name) ||
    empty($email) ||
    empty($phone_number) ||
    empty($msg_subject) ||
    empty($message)
) {
    die("Please fill in all required fields.");
}


/*
|--------------------------------------------------------------------------
| Validate Email
|--------------------------------------------------------------------------
*/

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}


/*
|--------------------------------------------------------------------------
| Sanitize Data
|--------------------------------------------------------------------------
*/

$name         = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email        = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$phone_number = htmlspecialchars($phone_number, ENT_QUOTES, 'UTF-8');
$msg_subject  = htmlspecialchars($msg_subject, ENT_QUOTES, 'UTF-8');
$message      = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));


/*
|--------------------------------------------------------------------------
| Receiver Email
|--------------------------------------------------------------------------
*/

$to = "hello@adhiratech.io";


/*
|--------------------------------------------------------------------------
| Email Subject
|--------------------------------------------------------------------------
*/

$subject = "New Contact Enquiry - " . $msg_subject;


/*
|--------------------------------------------------------------------------
| Email Body
|--------------------------------------------------------------------------
*/

$email_body = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>New Contact Form Enquiry</title>
</head>

<body style='font-family: Arial, sans-serif; background:#f5f5f5; padding:30px;'>

    <div style='max-width:650px; margin:0 auto; background:#ffffff; padding:30px; border-radius:8px;'>

        <h2 style='margin-top:0;'>
            New Contact Form Enquiry
        </h2>

        <p>
            A new enquiry has been submitted through your website contact form.
        </p>

        <hr>

        <p>
            <strong>Name:</strong><br>
            {$name}
        </p>

        <p>
            <strong>Email:</strong><br>
            {$email}
        </p>

        <p>
            <strong>Phone Number:</strong><br>
            {$phone_number}
        </p>

        <p>
            <strong>Subject:</strong><br>
            {$msg_subject}
        </p>

        <p>
            <strong>Message:</strong><br>
            {$message}
        </p>

        <hr>

        <p style='font-size:13px; color:#777;'>
            This enquiry was submitted through the Adhira Tech website contact form.
        </p>

    </div>

</body>
</html>
";


/*
|--------------------------------------------------------------------------
| Email Headers
|--------------------------------------------------------------------------
|
| IMPORTANT:
| Use an email address belonging to your website/domain as the From address.
| The visitor's email is used as Reply-To.
|
*/

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: Adhira Tech Website <hello@adhiratech.io>\r\n";
$headers .= "Reply-To: {$email}\r\n";


/*
|--------------------------------------------------------------------------
| Send Email
|--------------------------------------------------------------------------
*/

if (mail($to, $subject, $email_body, $headers)) {

    // Successful submission
    header("Location: thank-you.php");
    exit;

} else {

    // Failed submission
    echo "Sorry, your message could not be sent. Please try again later.";
    exit;
}