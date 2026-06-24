<?php render_header('Events'); ?>
<main id="main" class="container py-5">
  <div class="page-title">
    <p class="eyebrow">Calendar</p>
    <h1>Events</h1>
    <p class="lead">View upcoming services, conferences, missions, trainings, and outreach programs.</p>
  </div>

  <section class="feature-card mb-5">
    <div class="row g-4 align-items-center">
      <div class="col-lg-5">
        <img class="img-fluid rounded media-feature" src="/assets/images/hour-of-praise.jpg" alt="Daily Hour of Praise reminder">
      </div>
      <div class="col-lg-7">
        <p class="eyebrow">Daily event</p>
        <h2>Set Your Reminder - Daily Hour of Praise</h2>
        <p>Before you sleep tonight, set your alarm for 05:00 AM and join us for our Daily Hour of Praise.</p>
        <p>Start your day in God's presence through worship, prayer, and His Word. As we commune with Him, He strengthens, guides, and refines us for the day ahead.</p>
        <dl class="row">
          <dt class="col-sm-3">Schedule</dt>
          <dd class="col-sm-9">Every Day</dd>
          <dt class="col-sm-3">Time</dt>
          <dd class="col-sm-9">05:00 AM - 06:00 AM</dd>
          <dt class="col-sm-3">Venue</dt>
          <dd class="col-sm-9">Online via Google Meet</dd>
        </dl>
        <a class="btn btn-cfl" href="https://meet.google.com/vpu-qdfk-zwb" target="_blank" rel="noopener">Join with Google Meet</a>
        <p class="mt-3 mb-3">Do not miss your daily appointment with God. Set your reminder now and invite a friend to join you.</p>
        <div class="hashtag-list">
          <a href="https://web.facebook.com/hashtag/hourofpraise" target="_blank" rel="noopener">#HourOfPraise</a>
          <a href="https://web.facebook.com/hashtag/christforlifenetwork" target="_blank" rel="noopener">#ChristForLifeNetwork</a>
          <a href="https://web.facebook.com/hashtag/startyourdaywithgod" target="_blank" rel="noopener">#StartYourDayWithGod</a>
          <a href="https://web.facebook.com/hashtag/morningprayer" target="_blank" rel="noopener">#MorningPrayer</a>
        </div>
      </div>
    </div>
  </section>

  <div id="eventsList" data-collection-list="Events" class="row g-4">
    <div class="col-12"><div class="placeholder-card">Events will appear here after Firebase is configured.</div></div>
  </div>
</main>
<?php render_footer(); ?>
