<?php
declare(strict_types=1);

/* Enter the MySQL details shown in Hostinger hPanel → Databases → Management. */
const BLAZE_DB_HOST = 'localhost';
const BLAZE_DB_NAME = 'YOUR_DATABASE_NAME';
const BLAZE_DB_USER = 'YOUR_DATABASE_USER';
const BLAZE_DB_PASS = 'YOUR_DATABASE_PASSWORD';

/* Set a long, private password for /admin.php. */
const BLAZE_ADMIN_PASSWORD = 'CHANGE_THIS_TO_A_LONG_PRIVATE_PASSWORD';

date_default_timezone_set('Africa/Lagos');

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;

    if (BLAZE_DB_NAME === 'YOUR_DATABASE_NAME' || BLAZE_DB_USER === 'YOUR_DATABASE_USER' || BLAZE_DB_PASS === 'YOUR_DATABASE_PASSWORD') {
        throw new RuntimeException('Set your Hostinger MySQL details in db.php first.');
    }

    $dsn = 'mysql:host=' . BLAZE_DB_HOST . ';dbname=' . BLAZE_DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, BLAZE_DB_USER, BLAZE_DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+01:00'");
    return $pdo;
}
