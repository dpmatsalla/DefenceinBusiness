<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

session_start();

function is_admin(): bool
{
    return !empty($_SESSION['dib_admin']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect_to('login.php');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    $posted = $_POST['csrf'] ?? '';
    if (!is_string($posted) || !hash_equals($_SESSION['csrf'] ?? '', $posted)) {
        http_response_code(400);
        exit('Invalid security token.');
    }
}

function admin_header(string $title): void
{
    echo '<!doctype html><html lang="en-AU"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . e($title) . '</title><link rel="stylesheet" href="../assets/css/site.css?v=20260618-3"></head><body><div class="admin-layout"><aside class="admin-nav"><strong>DiB Admin</strong><a href="index.php">Dashboard</a><a href="events.php">Events</a><a href="gallery.php">Gallery</a><a href="testimonials.php">Testimonials</a><a href="mailing-list.php">Mailing list</a><a href="logout.php">Logout</a></aside><main class="admin-main">';
}

function admin_footer(): void
{
    echo '</main></div></body></html>';
}
