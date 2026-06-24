<?php render_header('Ministries'); ?>
<main id="main" class="container py-5">
  <div class="page-title">
    <p class="eyebrow">Serve with us</p>
    <h1>Ministries</h1>
    <p class="lead">Organized ministry areas help CFL serve people consistently and accountably.</p>
  </div>
  <div class="row g-4">
    <?php
    $ministries = [
        ['Prison Ministry', 'Visits, prayer, discipleship, and practical support for correctional facilities.'],
        ['Community Outreach', 'Care programs, relief support, counselling, and local community service.'],
        ['Youth Ministry', 'Discipleship, mentorship, campus engagement, and leadership development.'],
        ['Evangelism', 'Gospel campaigns, street outreach, personal evangelism, and follow-up.'],
        ['Mission Activities', 'Regional missions, church partnerships, conferences, and training.'],
    ];
    foreach ($ministries as [$title, $description]) : ?>
      <div class="col-md-6 col-xl-4">
        <article class="feature-card h-100">
          <h2 class="h4"><?= e($title) ?></h2>
          <p><?= e($description) ?></p>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php render_footer(); ?>
