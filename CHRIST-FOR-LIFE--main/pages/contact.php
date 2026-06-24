<?php render_header('Contact Us'); ?>
<main id="main" class="container py-5">
  <div class="page-title">
    <p class="eyebrow">Contact</p>
    <h1>Contact Us</h1>
    <p class="lead">Send a message to CFL leadership or connect through our ministry channels.</p>
  </div>
  <div class="row g-4">
    <section class="col-lg-6">
      <form id="contactForm" class="form-panel" data-firestore-form="ContactMessages">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="contactName">Name</label>
          <input id="contactName" class="form-control" name="name" maxlength="120" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="contactEmail">Email</label>
          <input id="contactEmail" class="form-control" name="email" type="email" maxlength="160" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="contactMessage">Message</label>
          <textarea id="contactMessage" class="form-control" name="message" rows="5" maxlength="1500" required></textarea>
        </div>
        <button class="btn btn-cfl" type="submit">Send Message</button>
        <div class="form-status mt-3" role="status"></div>
      </form>
    </section>
    <aside class="col-lg-6">
      <div class="info-panel h-100">
        <h2 class="h4">Ministry Contacts</h2>
        <p>Email: info@christforlifenetwork.org</p>
        <p>Phone: +260 000 000 000</p>
        <p>Location: Zambia</p>
        <div class="ratio ratio-16x9 mt-3">
          <iframe title="CFL map" src="https://www.google.com/maps?q=Zambia&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </aside>
  </div>
</main>
<?php render_footer(); ?>
