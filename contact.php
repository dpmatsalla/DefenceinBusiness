<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('index.html#contact');
}

if (!empty($_POST['website'])) {
    status_page('Message received', 'Thank you. Your message has been received.');
}

$firstname = clean_text((string) ($_POST['firstname'] ?? ''), 50);
$lastname = clean_text((string) ($_POST['lastname'] ?? ''), 50);
$email = filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = clean_text((string) ($_POST['phone'] ?? ''), 40);
$message = clean_text((string) ($_POST['message'] ?? ''), 2000);

if (!$firstname || !$lastname || !$email || !$message) {
    status_page('Message not sent', 'Please complete all required fields and try again.');
}

$subject = 'New Defence in Business enquiry';
$body = "Name: {$firstname} {$lastname}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}\n";
$headers = 'From: ' . CONTACT_RECIPIENT . "\r\n" . 'Reply-To: ' . $email . "\r\n";

if (mail(CONTACT_RECIPIENT, $subject, $body, $headers)) {
    status_page('Message sent', 'Thank you for contacting Defence in Business. We will respond as soon as practical.');
}

status_page('Message not sent', 'There was a problem sending your message. Please email info@defenceinbusiness.com directly.');
