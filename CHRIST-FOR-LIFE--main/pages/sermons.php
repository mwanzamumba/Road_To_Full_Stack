<?php render_header('Sermons'); ?>
<main id="main" class="container py-5">
  <div class="page-title">
    <p class="eyebrow">Word and teaching</p>
    <h1>Sermons</h1>
    <p class="lead">Listen, watch, and download messages from CFL services, devotionals, and conferences.</p>
  </div>

  <section class="feature-card mb-5">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <img class="img-fluid rounded media-feature" src="/assets/images/hour-of-praise.jpg" alt="Christ for Life Family Daily Hour of Praise">
      </div>
      <div class="col-lg-6">
        <p class="eyebrow">Daily devotion</p>
        <h2>Christ for Life Family - Daily Hour of Praise</h2>
        <p>Are you longing for a deeper daily walk with God?</p>
        <p>Join us every morning as we seek His presence through heartfelt praise, fervent prayer, and the life-changing power of His Word. Begin each day refreshed, strengthened, and connected to God.</p>
        <dl class="row">
          <dt class="col-sm-3">Time</dt>
          <dd class="col-sm-9">05:00 - 06:00 AM</dd>
          <dt class="col-sm-3">Day</dt>
          <dd class="col-sm-9">Every Sunday</dd>
          <dt class="col-sm-3">Venue</dt>
          <dd class="col-sm-9">Online via Google Meet</dd>
        </dl>
        <a class="btn btn-cfl" href="https://meet.google.com/vpu-qdfk-zwb" target="_blank" rel="noopener">Join with Google Meet</a>
        <blockquote class="scripture-quote mt-4 mb-3">
          "Draw near to God and He will draw near to you." - James 4:8
        </blockquote>
        <p>Everyone is welcome. Come and commune with God with us!</p>
        <div class="hashtag-list">
          <a href="https://web.facebook.com/hashtag/cfldailyhourofpraise" target="_blank" rel="noopener">#CFLDailyHourOfPraise</a>
          <a href="https://web.facebook.com/hashtag/morningprayer" target="_blank" rel="noopener">#MorningPrayer</a>
          <a href="https://web.facebook.com/hashtag/dailydevotion" target="_blank" rel="noopener">#DailyDevotion</a>
          <a href="https://web.facebook.com/hashtag/praiseandworship" target="_blank" rel="noopener">#PraiseAndWorship</a>
          <a href="https://web.facebook.com/hashtag/seekgodfirst" target="_blank" rel="noopener">#SeekGodFirst</a>
          <a href="https://web.facebook.com/hashtag/christforlifefamily" target="_blank" rel="noopener">#ChristForLifeFamily</a>
          <a href="https://web.facebook.com/hashtag/prayerchangesthings" target="_blank" rel="noopener">#PrayerChangesThings</a>
        </div>
      </div>
    </div>
  </section>

  <div id="sermonList" data-collection-list="Sermons" class="row g-4">
    <div class="col-12"><div class="placeholder-card">Sermons will appear here after Firebase is configured.</div></div>
  </div>
</main>
<?php render_footer(); ?>
