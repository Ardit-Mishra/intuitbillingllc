<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Intuit Billings — Six-month and annual bookkeeping';
$page_desc  = 'Bookkeeping, financial reporting and payroll support with six-month and annual service options for US small businesses.';
$share_title = 'Intuit Billings | Bookkeeping Services';
$share_desc  = 'Bookkeeping, financial reporting, and payroll support for small businesses.';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="shell hero-inner">
    <div>
      <span class="eyebrow">Bookkeeping for US small businesses</span>
      <h1>Books you can <em>finally trust</em>.</h1>
      <p class="hero-lede">
        Intuit Billings keeps your transactions categorized, your accounts reconciled,
        your payroll records maintained, and your financial statements organized — with
        transparent six-month and annual pricing and dedicated bookkeeping support.
      </p>

      <div class="hero-cta">
        <a class="btn btn-primary btn-lg btn-arrow" href="/contact.php">
          Get a free quote <?= icon('arrow', 'icon icon-sm') ?>
        </a>
        <a class="btn btn-ghost btn-lg" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>">
          <?= icon('phone', 'icon icon-sm') ?> <?= e(cfg('company.phone')) ?>
        </a>
      </div>

      <p class="hero-note">
        <?= icon('check') ?>
        <span>Free 30-minute review of your current books &middot; <?= e(cfg('company.response')) ?></span>
      </p>

      <?php if (cfg('credentials')): ?>
        <div class="hero-creds">
          <?php foreach (cfg('credentials') as $cred): ?>
            <span><?= e($cred) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Illustrative work summary, not live data. -->
    <div class="close-card reveal" aria-label="Example of a bookkeeping summary">
      <div class="close-card-top">
        <div>
          <strong>Your books, organized</strong><br>
          <span>Example of agreed bookkeeping work</span>
        </div>
        <span class="badge-done"><?= icon('check', 'icon icon-sm') ?> Closed</span>
      </div>
      <div class="close-rows">
        <div class="close-row">
          <span class="close-row-label"><?= icon('check') ?> Bank accounts reconciled</span>
          <span class="close-row-val">4 of 4</span>
        </div>
        <div class="close-row">
          <span class="close-row-label"><?= icon('check') ?> Transactions categorized</span>
          <span class="close-row-val">412</span>
        </div>
        <div class="close-row">
          <span class="close-row-label"><?= icon('check') ?> Uncategorized remaining</span>
          <span class="close-row-val">0</span>
        </div>
        <div class="close-row">
          <span class="close-row-label"><?= icon('check') ?> Payroll tied to ledger</span>
          <span class="close-row-val">2 runs</span>
        </div>
        <div class="close-row">
          <span class="close-row-label"><?= icon('check') ?> Gross margin vs. August</span>
          <span class="close-row-val pos">+3.4%</span>
        </div>
      </div>
      <div class="close-card-foot">
        <span>Statements<br><strong>Organized</strong></span>
        <span>Schedule<br><strong>Agreed</strong></span>
      </div>
    </div>
  </div>
</section>

<section class="stats-band">
  <div class="shell">
    <dl class="stat-grid">
      <?php foreach (cfg('stats') as $stat): ?>
        <div class="stat-item">
          <dt><?= e($stat['value']) ?></dt>
          <dd><?= e($stat['label']) ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>

<section class="section section-surface" id="services">
  <div class="shell">
    <div class="section-head">
      <span class="eyebrow">What we do</span>
      <h2>Everything between your receipts and your CPA</h2>
      <p>Choose the services you need for a six-month or annual engagement. The work and delivery schedule are set out in your agreement.</p>
    </div>

    <div class="grid grid-3">
      <?php foreach (cfg('services') as $i => $service): ?>
        <article class="card service-card reveal">
          <span class="service-icon icon-fam-<?= ($i % 6) + 1 ?>"><?= icon($service['icon'], 'icon icon-lg') ?></span>
          <h3><?= $service['title'] ?></h3>
          <p><?= $service['blurb'] ?></p>
          <ul class="check-list">
            <?php foreach (array_slice($service['points'], 0, 3) as $point): ?>
              <li><?= icon('check') ?><span><?= $point ?></span></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="mt-lg">
      <a class="btn btn-ghost btn-arrow" href="/services.php">
        See what each service includes <?= icon('arrow', 'icon icon-sm') ?>
      </a>
    </p>
  </div>
</section>

<section class="section section-sand" id="how">
  <div class="shell">
    <div class="section-head">
      <span class="eyebrow">How it works</span>
      <h2>From first call to an agreed plan</h2>
      <p>You will know the price and the scope before you commit to anything.</p>
    </div>

    <div class="steps">
      <?php foreach (cfg('steps') as $step): ?>
        <article class="step reveal">
          <h3><?= e($step['title']) ?></h3>
          <p><?= e($step['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="section-head center">
      <span class="eyebrow">Six-month and annual pricing</span>
      <h2>Know the number before you sign</h2>
      <p>Choose a six-month or annual service term. We confirm the scope and delivery schedule before you pay.</p>
    </div>

    <?php include __DIR__ . '/includes/partials/pricing-cards.php'; ?>

    <div class="price-note">
      <?= icon('receipt', 'icon icon-sm') ?>
      <p>
        Catch-up and cleanup work is quoted separately as a one-time flat fee, based on
        how many months are behind and how many accounts are involved. You see that number
        before we touch your file. <a href="/pricing.php">Full pricing details</a>.
      </p>
    </div>
  </div>
</section>

<section class="section block-accent">
  <div class="shell">
    <?php if (cfg('testimonials')): ?>
      <div class="section-head">
        <span class="eyebrow">Client results</span>
        <h2>What owners say after the first close</h2>
      </div>
      <div class="grid grid-3">
        <?php foreach (cfg('testimonials') as $testimonial): ?>
          <article class="card quote-card reveal">
            <?= icon('quote', 'icon icon-lg icon-quote') ?>
            <blockquote>&ldquo;<?= e($testimonial['quote']) ?>&rdquo;</blockquote>
            <div class="quote-cite">
              <strong><?= e($testimonial['name']) ?></strong>
              <span><?= e($testimonial['role']) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="section-head">
        <span class="eyebrow">Straight answer</span>
        <h2>We are new. Here is why that works in your favour.</h2>
        <p>
          Intuit Billings opened this year, so there is no wall of reviews on this page and we are not
          going to invent one. What a new practice can give you is attention an established
          one cannot.
        </p>
      </div>
      <div class="grid grid-3">
        <?php foreach (cfg('new_practice') as $ni => $reason): ?>
          <article class="card value-card reveal">
            <span class="service-icon icon-fam-<?= ($ni % 6) + 1 ?>"><?= icon($reason['icon'], 'icon icon-lg') ?></span>
            <h3><?= e($reason['title']) ?></h3>
            <p><?= e($reason['body']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="mt-lg">
      <h3>Industries we work with</h3>
      <div class="chip-row mt-md">
        <?php foreach (cfg('industries') as $industry): ?>
          <span class="pill"><?= $industry ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/partials/faq.php'; ?>
<?php include __DIR__ . '/includes/partials/cta.php'; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
