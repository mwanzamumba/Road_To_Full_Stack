<?php render_header('Gallery'); ?>
<main id="main" class="container py-5">
  <div class="page-title">
    <p class="eyebrow">Media</p>
    <h1>Gallery</h1>
    <p class="lead">Photos and videos from worship gatherings, outreach, missions, and conferences.</p>
  </div>

  <section class="form-panel mb-4 d-none" data-gallery-admin-panel>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
      <div>
        <p class="eyebrow mb-1">Admin tools</p>
        <h2 class="h4 mb-0">Add Gallery Media</h2>
      </div>
      <span class="badge text-bg-warning">Admins only</span>
    </div>
    <form data-gallery-upload>
      <?= csrf_field() ?>
      <div class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label" for="galleryTitle">Title</label>
          <input id="galleryTitle" class="form-control" name="title" maxlength="120" required>
        </div>
        <div class="col-md-5">
          <label class="form-label d-block" for="galleryFile">External file</label>
          <input id="galleryFile" class="visually-hidden" name="media" type="file" accept="image/*,video/*" required data-media-file-input>
          <label class="btn btn-outline-primary w-100 mb-0" for="galleryFile">Choose Picture or Video</label>
          <p class="selected-file-name mb-0 mt-2" data-selected-file-name>No file selected</p>
        </div>
        <div class="col-md-3">
          <button class="btn btn-cfl w-100" type="submit">Upload to Gallery</button>
        </div>
      </div>
      <div class="form-status mt-3" role="status"></div>
    </form>
  </section>

  <div id="galleryList" data-collection-list="Gallery" class="row g-4">
    <div class="col-12"><div class="placeholder-card">Gallery items will appear here after Firebase is configured.</div></div>
  </div>
</main>
<?php render_footer(); ?>
