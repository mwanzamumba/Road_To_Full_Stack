<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
    throw new RuntimeException('Composer dependencies are missing. Run: composer install');
}

require_once __DIR__ . '/../vendor/autoload.php';

use Kreait\Firebase\Factory;

function firebase_factory()
{
    $serviceAccount = FIREBASE_SERVICE_ACCOUNT;
    if (!file_exists($serviceAccount)) {
        throw new Exception('Firebase service account not found. Place it at ' . $serviceAccount);
    }
    $factory = (new Factory)
        ->withServiceAccount($serviceAccount);
    return $factory;
}

function firestore()
{
    $factory = firebase_factory();
    return $factory->createFirestore()->database();
}

function firebase_auth()
{
    $factory = firebase_factory();
    return $factory->createAuth();
}
