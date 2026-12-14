
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

// Email destination
$to = "arjuneng2018@gmail.com";

// Get form data
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$service = trim($_POST['service'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate required fields
if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($service) ||
    empty($message) ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    exit("Please fill all required fields correctly.");
}

// Prevent header injection
if (preg_match("/[\r\n]/", $email)) {
    exit("Invalid email address.");
}

// Email subject
$mail_subject = "New Website Enquiry - " . $service;

// Email body
$mail_body = "
New Enquiry Received - Arjun Engineering Works

Name: $name
Email: $email
Phone: $phone
Service: $service
Subject: $subject

Message:
$message
";

// Email headers
$headers = "From: Arjun Engineering Works <no-reply@" . $_SERVER['HTTP_HOST'] . ">\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send email
if (mail($to, $mail_subject, $mail_body, $headers)) {
    header("Location: thank-you.html");
    exit;
} else {
    echo "Sorry! Your enquiry could not be sent. Please try again.";
}

?>
