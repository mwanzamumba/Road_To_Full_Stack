<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

define('PROJECT_NAME', 'Christ for Life Network (CFL)');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('BASE_URL', rtrim((isset($_SERVER['HTTP_HOST']) ? ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] : ''), '/'));
define('FIREBASE_SERVICE_ACCOUNT', __DIR__ . '/../firebase/serviceAccount.json');

ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');
error_reporting(E_ALL);
