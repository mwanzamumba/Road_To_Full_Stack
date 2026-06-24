<?php render_header('Member Registration'); ?>
<main id="main" class="container auth-page py-5">
  <div class="auth-card auth-card-wide">
    <p class="eyebrow">Member Portal</p>
    <h1>Create Account</h1>
    <form id="registerForm">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label" for="firstName">First name</label>
          <input id="firstName" name="firstName" class="form-control" maxlength="80" required>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="lastName">Last name</label>
          <input id="lastName" name="lastName" class="form-control" maxlength="80" required>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="phone">Phone</label>
          <input id="phone" name="phone" class="form-control" maxlength="40">
        </div>
        <div class="col-md-6">
          <label class="form-label" for="registerEmail">Email</label>
          <input id="registerEmail" name="email" type="email" class="form-control" autocomplete="email" required>
        </div>
        <div class="col-12">
          <label class="form-label" for="registerPassword">Password</label>
          <input id="registerPassword" name="password" type="password" class="form-control" autocomplete="new-password" minlength="8" required>
        </div>
      </div>
      <button class="btn btn-cfl mt-3" type="submit">Create Account</button>
      <div class="form-status mt-3" role="status"></div>
    </form>
    <p class="mt-3 mb-0">Already registered? <a href="?p=member/login">Login</a></p>
  </div>
</main>
<?php render_footer(); ?>
