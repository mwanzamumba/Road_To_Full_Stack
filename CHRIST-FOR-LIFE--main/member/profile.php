<?php render_header('Member Profile'); ?>
<main id="main" class="container py-5" data-member-page>
  <div class="page-title d-flex flex-wrap align-items-end justify-content-between gap-3">
    <div>
      <p class="eyebrow">Member Portal</p>
      <h1>Your Profile</h1>
      <p class="lead">Manage your profile, events, prayer requests, sermons, and notifications.</p>
    </div>
    <button class="btn btn-outline-danger" type="button" data-logout>Logout</button>
  </div>

  <div class="row g-4">
    <section class="col-lg-4">
      <div class="info-panel">
        <h2 class="h4">Profile</h2>
        <div id="profile">Loading profile...</div>
      </div>
    </section>
    <section class="col-lg-8">
      <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#memberEvents" type="button">Events</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#memberAnnouncements" type="button">Announcements</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#memberSermons" type="button">Sermons</button></li>
      </ul>
      <div class="tab-content form-panel border-top-0">
        <div class="tab-pane fade show active" id="memberEvents">
          <div data-collection-list="Events" data-compact="true">Events will appear here.</div>
        </div>
        <div class="tab-pane fade" id="memberAnnouncements">
          <div data-collection-list="Announcements" data-compact="true">Announcements will appear here.</div>
        </div>
        <div class="tab-pane fade" id="memberSermons">
          <div data-collection-list="Sermons" data-compact="true">Sermons will appear here.</div>
        </div>
      </div>
    </section>
  </div>
</main>
<?php render_footer(); ?>
