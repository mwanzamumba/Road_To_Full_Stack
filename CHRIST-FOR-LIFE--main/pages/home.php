<?php render_header('Home'); ?>
<main id="main">
  <section class="hero-section">
    <img class="hero-logo" src="/assets/images/cfl-logo.jpg" alt="Christ for Life Network logo">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <p class="hero-title">Christ for Life<br>Network</p>
          <h1 class="hero-subtitle">Making Christ known through worship, outreach, missions, and practical love.</h1>
          <p class="lead">A ministry serving families, young people, correctional facilities, campuses, and communities across Zambia.</p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-cfl btn-lg" href="?p=donations">Quick Donation</a>
            <a class="btn btn-outline-light btn-lg" href="?p=member/register">Join the Network</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="hero-panel">
            <span class="stat">Daily prayer, missions, and outreach</span>
            <p class="mb-0">Equipping believers and reaching people with the gospel of Jesus Christ.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="container py-5">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="section-heading">
          <p class="eyebrow">Updates</p>
          <h2>Latest Announcements</h2>
        </div>
        <div id="announcements" data-collection-list="Announcements" data-limit="3" class="row g-3">
          <div class="col-12"><div class="placeholder-card">Announcements will appear here.</div></div>
        </div>

        <div class="section-heading mt-5">
          <p class="eyebrow">Gatherings</p>
          <h2>Upcoming Events</h2>
        </div>
        <div id="events" data-collection-list="Events" data-limit="3" class="row g-3">
          <div class="col-12"><div class="placeholder-card">Upcoming events will appear here.</div></div>
        </div>
      </div>
      <aside class="col-lg-4">
        <div class="side-panel">
          <h2 class="h4">Latest Sermons</h2>
          <div id="sermons" data-collection-list="Sermons" data-limit="4" data-compact="true">
            <div class="placeholder-card">Sermons will appear here.</div>
          </div>
        </div>
      </aside>
    </div>
  </section>
</main>
<?php render_footer(); ?>
