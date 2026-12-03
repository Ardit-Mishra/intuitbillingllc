<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Pricing — Intuit Billings';
$page_desc  = 'Six-month bookkeeping service for $649 total or annual service for $999 total, with scope and delivery schedule agreed in writing.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Pricing</span>
    <h1>Six-month and annual service</h1>
    <p>Choose the term that suits your business. These are total service prices in USD, not monthly charges. We agree on the work and delivery schedule before payment.</p>
  </div>
</section>

<section class="section-tight">
  <div class="shell">
    <?php include __DIR__ . '/includes/partials/pricing-cards.php'; ?>
    <div class="price-note">
      <?= icon('receipt', 'icon icon-sm') ?>
      <p><strong>Before you pay:</strong> your written proposal identifies the services, deliverables, payment timing, renewal and cancellation terms. Payroll, catch-up work and other additional services are quoted separately when requested.</p>
    </div>
  </div>
</section>

<section class="section block-ink">
  <div class="shell">
    <div class="grid grid-2">
      <div class="card value-card reveal">
        <span class="service-icon icon-fam-2"><?= icon('broom', 'icon icon-lg') ?></span>
        <h3>Catch-up &amp; cleanup work</h3>
        <p>We review your records and give you a separate written price before this work begins.</p>
      </div>
      <div class="card value-card reveal">
        <span class="service-icon icon-fam-3"><?= icon('shield', 'icon icon-lg') ?></span>
        <h3>Additional services</h3>
        <p>Payroll and other requested services are included only when they are listed in your written proposal. We confirm any additional charges before payment.</p>
      </div>
    </div>
  </div>
</section>

<?php
$cta_heading = 'Talk through the right service term.';
$cta_body    = 'Tell us what you need done, and we will explain the six-month and annual options and agree on a delivery schedule.';
include __DIR__ . '/includes/partials/cta.php';
include __DIR__ . '/includes/footer.php';
