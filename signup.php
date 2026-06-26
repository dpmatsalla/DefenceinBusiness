<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('index.html#newsletter');
}

if (!empty($_POST['website'])) {
    status_page('Subscribed', 'Thank you for joining the Defence in Business mailing list.');
}

$firstname = clean_text((string) ($_POST['listfirstname'] ?? ''), 50);
$lastname = clean_text((string) ($_POST['listlastname'] ?? ''), 50);
$email = filter_var((string) ($_POST['listemail'] ?? ''), FILTER_VALIDATE_EMAIL);
$jobtitle = clean_text((string) ($_POST['listjobtitle'] ?? ''), 100);
$company = clean_text((string) ($_POST['listcompany'] ?? ''), 120);
$region = clean_text((string) ($_POST['listregion'] ?? ''), 20);
$level = '';

if (!$firstname || !$lastname || !$email) {
    status_page('Subscription not saved', 'Please complete your name and email address and try again.');
}

$connection = db();
if (!$connection) {
    status_page('Subscription not saved', 'The mailing list database has not been configured yet.');
}

$stmt = $connection->prepare('INSERT INTO users (email, firstname, lastname, jobtitle, company, region, level, subscribed, unsubscribed) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 0) ON DUPLICATE KEY UPDATE firstname = VALUES(firstname), lastname = VALUES(lastname), jobtitle = VALUES(jobtitle), company = VALUES(company), region = VALUES(region), level = VALUES(level), unsubscribed = 0');
$stmt->bind_param('sssssss', $email, $firstname, $lastname, $jobtitle, $company, $region, $level);
$stmt->execute();

$body = "Hello {$firstname},\n\nWelcome to the Defence in Business mailing list. We will keep you posted about events and opportunities.\n\nYou can unsubscribe at https://defenceinbusiness.com/unsubscribe.php\n\nRegards,\nThe DiB Team";
mail($email, 'Welcome to Defence in Business', $body, 'From: ' . CONTACT_RECIPIENT);

status_page('Subscribed', 'Thank you for joining the Defence in Business mailing list.');
