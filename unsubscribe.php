<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo '<!doctype html><html lang="en-AU"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Unsubscribe</title><link rel="stylesheet" href="assets/css/site.css?v=20260618-3"></head><body><main class="section"><div class="container content"><h1>Unsubscribe</h1><form method="post"><label>Email <input type="email" name="email" required></label><button class="button primary" type="submit">Unsubscribe</button></form></div></main></body></html>';
    exit;
}

$email = filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
if (!$email) {
    status_page('Unsubscribe failed', 'Please enter a valid email address.');
}

$connection = db();
if (!$connection) {
    status_page('Unsubscribe unavailable', 'The mailing list database has not been configured yet.');
}

$stmt = $connection->prepare('UPDATE users SET unsubscribed = NOW() WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();

status_page('Unsubscribed', 'The address has been unsubscribed if it was present in our mailing list.');
