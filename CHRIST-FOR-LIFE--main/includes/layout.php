<?php
declare(strict_types=1);

function nav_link(string $route, string $label): string
{
    $current = trim(strtolower((string) ($_GET['p'] ?? 'home')), '/');
    $active = $current === $route ? ' active' : '';
    return '<a class="nav-link' . $active . '" href="?p=' . e($route) . '">' . e($label) . '</a>';
}

function render_header(string $title = PROJECT_NAME, string $variant = 'public'): void
{
    $bodyClass = $variant === 'admin' ? 'admin-shell' : 'site-shell';
    ?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Christ for Life Network church website and management system.">
  <title><?= e($title) ?> - <?= e(PROJECT_NAME) ?></title>
  <link rel="preconnect" href="https://cdn.jsdelivr.net">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
  <script defer src="/firebase/firebase-config.js"></script>
  <script defer src="/assets/js/app.js"></script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="visually-hidden-focusable skip-link" href="#main">Skip to content</a>
<nav class="navbar navbar-expand-lg fixed-top navbar-dark cfl-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold" href="?p=home">CFL Network</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><?= nav_link('home', 'Home') ?></li>
        <li class="nav-item"><?= nav_link('about', 'About') ?></li>
        <li class="nav-item"><?= nav_link('ministries', 'Ministries') ?></li>
        <li class="nav-item"><?= nav_link('events', 'Events') ?></li>
        <li class="nav-item"><?= nav_link('sermons', 'Sermons') ?></li>
        <li class="nav-item"><?= nav_link('gallery', 'Gallery') ?></li>
        <li class="nav-item"><?= nav_link('prayer', 'Prayer') ?></li>
        <li class="nav-item"><?= nav_link('donations', 'Give') ?></li>
        <li class="nav-item"><button class="btn btn-sm btn-outline-light ms-lg-2" type="button" data-theme-toggle aria-label="Toggle dark mode">Dark</button></li>
        <li class="nav-item"><a class="btn btn-sm btn-cfl ms-lg-2" href="?p=member/login">Member Portal</a></li>
      </ul>
    </div>
  </div>
</nav>
    <?php
}

function render_footer(): void
{
    ?>
<footer class="site-footer mt-5">
  <div class="container py-4">
    <div class="row g-4">
      <div class="col-md-5">
        <h2 class="h5">Christ for Life Network</h2>
        <p class="mb-0">Serving communities across Zambia through discipleship, outreach, missions, prayer, and practical care.</p>
      </div>
      <div class="col-md-3">
        <h2 class="h6">Connect</h2>
        <ul class="list-unstyled mb-0">
          <li><a href="?p=contact">Contact Us</a></li>
          <li><a href="?p=prayer">Prayer Requests</a></li>
          <li><a href="?p=donations">Donations</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h2 class="h6">Member Access</h2>
        <a class="btn btn-outline-light btn-sm" href="?p=member/login">Login</a>
        <a class="btn btn-light btn-sm" href="?p=member/register">Register</a>
      </div>
    </div>
    <hr>
    <p class="small mb-0">&copy; <?= date('Y') ?> Christ for Life Network. All rights reserved.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <?php
}
