<?php render_header('Admin Dashboard', 'admin'); ?>
<main id="main" class="container-fluid py-4" data-admin-page>
  <div class="row g-4">
    <aside class="col-lg-2">
      <div class="admin-sidebar">
        <h1 class="h4">CFL Admin</h1>
        <button class="btn btn-outline-danger btn-sm w-100 mb-3" type="button" data-logout>Logout</button>
        <nav class="nav flex-column nav-pills" role="tablist">
          <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview" type="button">Overview</button>
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#members" type="button">Members</button>
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#eventsAdmin" type="button">Events</button>
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#contentAdmin" type="button">Content</button>
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#reports" type="button">Reports</button>
        </nav>
      </div>
    </aside>
    <section class="col-lg-10">
      <div class="tab-content">
        <div class="tab-pane fade show active" id="overview">
          <div class="page-title">
            <p class="eyebrow">Dashboard</p>
            <h2>Ministry Overview</h2>
          </div>
          <div class="row g-3" data-admin-stats>
            <div class="col-md-3"><div class="stat-card"><span>Members</span><strong data-stat="Users">0</strong></div></div>
            <div class="col-md-3"><div class="stat-card"><span>Events</span><strong data-stat="Events">0</strong></div></div>
            <div class="col-md-3"><div class="stat-card"><span>Donations</span><strong data-stat="Donations">0</strong></div></div>
            <div class="col-md-3"><div class="stat-card"><span>Prayer</span><strong data-stat="PrayerRequests">0</strong></div></div>
          </div>
        </div>

        <div class="tab-pane fade" id="members">
          <div class="admin-panel">
            <h2>Manage Members</h2>
            <div data-admin-table="Users"></div>
          </div>
        </div>

        <div class="tab-pane fade" id="eventsAdmin">
          <div class="admin-panel">
            <h2>Manage Events</h2>
            <form class="row g-3 mb-4" data-admin-create="Events">
              <div class="col-md-4"><input class="form-control" name="title" placeholder="Event title" required></div>
              <div class="col-md-3"><input class="form-control" name="venue" placeholder="Venue"></div>
              <div class="col-md-2"><input class="form-control" name="startDate" type="date"></div>
              <div class="col-md-3"><button class="btn btn-cfl w-100" type="submit">Create Event</button></div>
              <div class="col-12"><textarea class="form-control" name="description" placeholder="Description"></textarea></div>
            </form>
            <div data-admin-table="Events"></div>
          </div>
        </div>

        <div class="tab-pane fade" id="contentAdmin">
          <div class="row g-4">
            <?php foreach (['Announcements', 'Sermons', 'Ministries', 'Gallery', 'Donations', 'PrayerRequests'] as $collection) : ?>
              <div class="col-xl-6">
                <div class="admin-panel">
                  <h2 class="h4"><?= e($collection) ?></h2>
                  <?php if ($collection === 'Gallery') : ?>
                    <form class="gallery-upload-panel mb-4" data-gallery-upload>
                      <?= csrf_field() ?>
                      <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                          <label class="form-label" for="adminGalleryTitle">Title</label>
                          <input id="adminGalleryTitle" class="form-control" name="title" maxlength="120" required>
                        </div>
                        <div class="col-md-4">
                          <label class="form-label d-block" for="adminGalleryFile">External file</label>
                          <input id="adminGalleryFile" class="visually-hidden" name="media" type="file" accept="image/*,video/*" required data-media-file-input>
                          <label class="btn btn-outline-primary w-100 mb-0" for="adminGalleryFile">Choose Picture or Video</label>
                        </div>
                        <div class="col-md-3">
                          <button class="btn btn-cfl w-100" type="submit">Add Media</button>
                        </div>
                        <div class="col-12">
                          <p class="selected-file-name mb-0" data-selected-file-name>No file selected</p>
                        </div>
                      </div>
                      <div class="form-status mt-3" role="status"></div>
                    </form>
                  <?php endif; ?>
                  <div data-admin-table="<?= e($collection) ?>"></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="tab-pane fade" id="reports">
          <div class="admin-panel">
            <h2>Reports</h2>
            <p>Export collection summaries from Firestore for ministry planning and accountability.</p>
            <button class="btn btn-outline-primary" type="button" data-export-report>Download CSV Summary</button>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>
<?php render_footer(); ?>
