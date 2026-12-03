<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Bookkeeping Services — Intuit Billings';
$page_desc  = 'Bookkeeping, cleanup and catch-up, financial reporting, payroll support, sales tax filing and year-end CPA handoff for US small businesses.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Services</span>
    <h1>Bookkeeping, done properly</h1>
    <p>
      Bookkeeping services arranged around your agreed schedule: recording and reconciling what happened,
      reporting what it means, and handing your CPA a file they do not have to rebuild.
    </p>
    <div class="hero-cta">
      <a class="btn btn-primary btn-arrow" href="/contact.php">Get a free quote <?= icon('arrow', 'icon icon-sm') ?></a>
      <a class="btn btn-ghost" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>">
        <?= icon('phone', 'icon icon-sm') ?> <?= e(cfg('company.phone')) ?>
      </a>
    </div>
  </div>
</section>

<section class="section-tight">
  <div class="shell">
    <?php foreach (cfg('services') as $index => $service): ?>
      <article class="service-row reveal" id="<?= e($service['slug']) ?>">
        <div>
          <span class="service-icon icon-fam-<?= ($index % 6) + 1 ?>"><?= icon($service['icon'], 'icon icon-lg') ?></span>
          <h2><?= $service['title'] ?></h2>
          <p><?= $service['blurb'] ?></p>
        </div>
        <div class="card">
          <h3 style="font-size:1rem;margin-bottom:1rem">Tasks available</h3>
          <ul class="check-list">
            <?php foreach ($service['points'] as $point): ?>
              <li><?= icon('check') ?><span><?= $point ?></span></li>
            <?php endforeach; ?>
          </ul>
          <p class="mt-md" style="font-size:.9rem;color:var(--muted)">
            Your written proposal confirms which tasks are included and any additional charge.
            <a href="/pricing.php">Compare service terms</a>.
          </p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section section-sand">
  <div class="shell">
    <div class="section-head">
      <span class="eyebrow">Software</span>
      <h2>We work in your file, not ours</h2>
      <p>Tell us which accounting and payroll platforms you use. We confirm the systems and setup work covered by your proposal before the engagement begins.</p>
    </div>
    <div class="chip-row">
      <?php foreach ([
        'QuickBooks Online', 'Xero', 'Wave', 'Zoho Books', 'Gusto', 'ADP', 'Paychex',
        'Bill.com', 'Stripe', 'Square', 'Shopify', 'Expensify', 'Dext', 'Ramp',
      ] as $tool): ?>
        <span class="pill"><?= e($tool) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$cta_heading = 'Not sure which services you actually need?';
$cta_body    = 'Most owners come to us for one thing and find out they needed something else. Thirty minutes on the phone is usually enough to tell.';
include __DIR__ . '/includes/partials/cta.php';
include __DIR__ . '/includes/footer.php';
