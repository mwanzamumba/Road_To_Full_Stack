<?php render_header('Admin Login'); ?>
<main id="main" class="container auth-page py-5">
  <div class="auth-card">
    <p class="eyebrow">Administration</p>
    <h1>Admin Login</h1>
    <form id="loginForm" data-admin-login data-redirect="?p=admin/dashboard">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="adminEmail">Email</label>
        <input id="adminEmail" name="email" type="email" class="form-control" autocomplete="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="adminPassword">Password</label>
        <input id="adminPassword" name="password" type="password" class="form-control" autocomplete="current-password" required>
      </div>
      <button class="btn btn-cfl w-100" type="submit">Login</button>
      <div class="form-status mt-3" role="status"></div>
    </form>
  </div>
</main>
<?php render_footer(); ?>
