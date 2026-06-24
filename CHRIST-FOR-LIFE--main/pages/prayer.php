<?php render_header('Prayer Requests'); ?>
<main id="main" class="container py-5">
  <div class="page-title">
    <p class="eyebrow">Prayer</p>
    <h1>Submit a Prayer Request</h1>
    <p class="lead">Share your request with the CFL prayer team. Sensitive requests are handled with care.</p>
  </div>
  <div class="row g-4">
    <div class="col-lg-7">
      <form id="prayerForm" class="form-panel" data-firestore-form="PrayerRequests">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="prayerTitle">Title</label>
          <input id="prayerTitle" class="form-control" name="title" maxlength="120" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="prayerMessage">Request</label>
          <textarea id="prayerMessage" class="form-control" name="message" rows="6" maxlength="1500" required></textarea>
        </div>
        <button class="btn btn-cfl" type="submit">Submit Request</button>
        <div class="form-status mt-3" role="status"></div>
      </form>
    </div>
    <aside class="col-lg-5">
      <div class="info-panel">
        <h2 class="h4">Need urgent care?</h2>
        <p>Use the contact page for direct ministry contact details. For medical or safety emergencies, contact local emergency services immediately.</p>
      </div>
    </aside>
  </div>
</main>
<?php render_footer(); ?>
