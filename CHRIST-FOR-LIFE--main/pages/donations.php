<?php render_header('Donations'); ?>
<main id="main" class="container py-5">
  <div class="page-title">
    <p class="eyebrow">Give</p>
    <h1>Donations</h1>
    <p class="lead">Support outreach, missions, prison ministry, youth discipleship, and community care.</p>
  </div>
  <div class="row g-4">
    <section class="col-lg-5">
      <div class="info-panel">
        <h2 class="h4">Mobile Money</h2>
        <dl class="mb-0">
          <dt>MTN Mobile Money</dt>
          <dd>Replace with official CFL number</dd>
          <dt>Airtel Money</dt>
          <dd>Replace with official CFL number</dd>
          <dt>Reference</dt>
          <dd>Your name and purpose of giving</dd>
        </dl>
      </div>
    </section>
    <section class="col-lg-7">
      <form id="donationForm" class="form-panel" data-firestore-form="Donations">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="donorName">Full name</label>
            <input id="donorName" class="form-control" name="name" maxlength="120" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="donationAmount">Amount</label>
            <input id="donationAmount" class="form-control" name="amount" type="number" min="1" step="0.01" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="donationMethod">Method</label>
            <select id="donationMethod" class="form-select" name="method" required>
              <option value="">Choose method</option>
              <option>MTN Mobile Money</option>
              <option>Airtel Money</option>
              <option>Bank Transfer</option>
              <option>Cash</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="transactionRef">Transaction reference</label>
            <input id="transactionRef" class="form-control" name="reference" maxlength="120">
          </div>
        </div>
        <button class="btn btn-cfl mt-3" type="submit">Submit Confirmation</button>
        <div class="form-status mt-3" role="status"></div>
      </form>
    </section>
  </div>
</main>
<?php render_footer(); ?>
