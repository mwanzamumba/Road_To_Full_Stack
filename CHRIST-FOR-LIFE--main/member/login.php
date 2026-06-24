<?php render_header('Member Login'); ?>
<main id="main" class="container auth-page py-5">
  <div class="auth-card">
    <p class="eyebrow">Member Portal</p>
    <h1>Login</h1>
    <form id="loginForm" data-redirect="?p=member/profile">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="loginEmail">Email</label>
        <input id="loginEmail" name="email" type="email" class="form-control" autocomplete="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="loginPassword">Password</label>
        <input id="loginPassword" name="password" type="password" class="form-control" autocomplete="current-password" required>
      </div>
      <button class="btn btn-cfl w-100" type="submit">Login</button>
      <button class="btn btn-link w-100 mt-2" type="button" data-password-reset>Forgot password?</button>
      <div class="form-status mt-3" role="status"></div>
    </form>
    <p class="mt-3 mb-0">No account? <a href="?p=member/register">Register</a></p>
  </div>
</main>
<?php render_footer(); ?>
