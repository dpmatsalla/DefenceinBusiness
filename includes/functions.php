<?php
declare(strict_types=1);

function clean_text(string $value, int $max = 500): string
{
    $value = trim(strip_tags($value));
    return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect_to(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function data_path(string $file): string
{
    return dirname(__DIR__) . '/data/' . $file;
}

function read_json_file(string $file, mixed $fallback): mixed
{
    $path = data_path($file);
    if (!is_file($path)) {
        return $fallback;
    }
    $decoded = json_decode((string) file_get_contents($path), true);
    return is_array($decoded) ? $decoded : $fallback;
}

function write_json_file(string $file, mixed $data): void
{
    file_put_contents(data_path($file), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL, LOCK_EX);
}

function status_page(string $title, string $message): never
{
    echo '<!doctype html><html lang="en-AU"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . e($title) . '</title><link rel="stylesheet" href="assets/css/site.css?v=20260618-3"></head><body><main class="section"><div class="container content"><h1>' . e($title) . '</h1><p>' . e($message) . '</p><p><a class="button primary" href="index.html">Return home</a></p></div></main></body></html>';
    exit;
}
