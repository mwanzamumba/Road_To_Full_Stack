<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/layout.php';

$route = $_GET['p'] ?? 'home';
$route = trim(strtolower((string) $route), '/');
$route = $route === '' ? 'home' : $route;

$routes = [
    'home' => 'pages/home.php',
    'about' => 'pages/about.php',
    'ministries' => 'pages/ministries.php',
    'events' => 'pages/events.php',
    'sermons' => 'pages/sermons.php',
    'gallery' => 'pages/gallery.php',
    'testimonies' => 'pages/testimonies.php',
    'prayer' => 'pages/prayer.php',
    'contact' => 'pages/contact.php',
    'donations' => 'pages/donations.php',
    'member/login' => 'member/login.php',
    'member/register' => 'member/register.php',
    'member/profile' => 'member/profile.php',
    'admin/login' => 'admin/login.php',
    'admin/dashboard' => 'admin/dashboard.php',
];

if (!isset($routes[$route])) {
    http_response_code(404);
    render_header('Page Not Found');
    echo '<main class="container py-5"><h1>Page not found</h1><p>The page you requested does not exist.</p><a class="btn btn-primary" href="?p=home">Return home</a></main>';
    render_footer();
    exit;
}

require __DIR__ . '/' . $routes[$route];
