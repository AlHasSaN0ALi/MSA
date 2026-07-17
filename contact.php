<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Basic sanitization
$name    = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES);
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$subject = htmlspecialchars(trim($_POST['subject'] ?? ''), ENT_QUOTES);
$message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES);

if (!$name || !$email || !$message) {
    exit('Please fill in all required fields.');
}

$to      = 'ceo@elmayhop.com';
$title   = "[MSA Website] Contact from $name" . ($subject ? " – $subject" : '');
$body    = "Name: $name\nEmail: $email\n\nMessage:\n$message\n";
$headers = "From: $name <$email>\r\nReply-To: $email\r\n";

if (mail($to, $title, $body, $headers)) {
    echo "<p>Thank you, $name — your message has been sent. We will get back to you shortly.</p>";
    echo '<p><a href="index.html">Return to Home</a></p>';
} else {
    echo "<p>Sorry, there was a problem sending your message. Please try again later.</p>";
}
?>
