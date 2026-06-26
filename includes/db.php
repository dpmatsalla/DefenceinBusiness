<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): ?mysqli
{
    if (DB_NAME === '' || DB_USER === '') {
        return null;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $connection->set_charset('utf8mb4');
    return $connection;
}
