<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'About — Intuit Billings';
$page_desc  = 'Intuit Billings offers six-month and annual bookkeeping service with written scope and delivery schedules.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">About Intuit Billings</span>
    <h1>A bookkeeping practice, not a software subscription</h1>
    <p>
      You get a named bookkeeper who knows your business, backed by a close process that
      does not depend on any one person remembering what to do.
    </p>
  </div>
</section>

<section class="section-tight">
  <div class="shell contact-layout">
    <div class="prose">
      <h2>Why we started</h2>
      <p>
        Intuit Billings opened in <?= (int) cfg('company.founded') ?>, built around one thing we kept seeing go wrong:
        a business owner hands a shoebox of receipts to a CPA in February, pays cleanup rates to
        have a year reconstructed, and still has no idea what their margin was in June.
      </p>
      <p>
        That is a bookkeeping problem, not a tax problem. Organized books are easier to review
        and more useful than records rebuilt after a long delay.
      </p>

      <h3>How we work</h3>
      <p>
        Every client gets a written delivery schedule and a checklist for the agreed work —
        reconciliation, accruals, payroll tie-out and review where applicable. You can
        ask to see the checklist for work completed on your file.
      </p>
      <p>
        We are a bookkeeping practice and we say so plainly: we do not prepare income tax
        returns, and we will not pretend to be your CPA. What we do is hand your CPA a file
        that needs no rebuilding, and sit on the call when they have questions.
      </p>

      <h3>Who we are built for</h3>
      <p>
        Owner-run businesses between roughly $250k and $12M in revenue, with one to fifty
        employees, across the <?= count(cfg('industries')) ?> industries listed on our home page.
        Some have an internal bookkeeper and want review and close; most want to hand the whole
        function over.
      </p>
      <p>
        We are a good fit if you want the books right and the price fixed. We are a bad fit if
        you want someone to tell you what you hope to hear.
      </p>

      <h3>On being new</h3>
      <p>
        Intuit Billings is a new practice and we are not going to pretend otherwise with invented numbers.
        We are taking on a deliberately small number of founding clients so each one gets the
        owner's attention. We explain the scope, subscription period and cancellation terms
        before you start, so you can choose the arrangement that fits your business.
      </p>
    </div>

    <aside class="card side-card">
      <h2 style="font-size:1.25rem">Practice at a glance</h2>
      <dl>
        <div>
          <dt>Founded</dt>
          <dd><?= (int) cfg('company.founded') ?>, Chicago</dd>
        </div>
        <div>
          <dt>Taking on</dt>
          <dd>Six-month and annual service clients</dd>
        </div>
        <?php if (cfg('credentials')): ?>
          <div>
            <dt>Credentials</dt>
            <dd><?= e(implode(' · ', cfg('credentials'))) ?></dd>
          </div>
        <?php endif; ?>
        <div>
          <dt>Service terms</dt>
          <dd>Six months or one year; delivery follows your agreement</dd>
        </div>
        <div>
          <dt>Data security</dt>
          <dd>Record-sharing method agreed during onboarding</dd>
        </div>
        <div>
          <dt>Office</dt>
          <dd><?= e(cfg('company.address')) ?><br><?= e(cfg('company.city')) ?></dd>
        </div>
      </dl>
      <a class="btn btn-primary btn-block" href="/contact.php">Request a free quote</a>
      <a class="btn btn-ghost btn-block" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>">
        <?= icon('phone', 'icon icon-sm') ?> <?= e(cfg('company.phone')) ?>
      </a>
    </aside>
  </div>
</section>

<section class="section section-sand">
  <div class="shell">
    <div class="section-head">
      <span class="eyebrow">What we hold ourselves to</span>
      <h2>Four commitments, in writing</h2>
    </div>
    <div class="grid grid-4">
      <?php foreach ([
        ['icon' => 'clock',  'title' => 'Agreed delivery', 'body' => 'Your written agreement sets out the deliverables and timetable before work begins.'],
        ['icon' => 'receipt','title' => 'Flat fee, stated up front', 'body' => 'No hourly billing and no scope creep. If the work changes, we re-quote before doing it.'],
        ['icon' => 'people', 'title' => 'A named bookkeeper', 'body' => 'You know who does your books and you can reach them directly, not through a ticket queue.'],
        ['icon' => 'shield', 'title' => 'Documented work', 'body' => 'A checklist you can review for the work completed on your file.'],
      ] as $vi => $value): ?>
        <article class="card value-card reveal">
          <span class="service-icon icon-fam-<?= ($vi % 6) + 1 ?>"><?= icon($value['icon'], 'icon icon-lg') ?></span>
          <h3><?= $value['title'] ?></h3>
          <p><?= $value['body'] ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$cta_heading = 'Talk to the person who would do your books.';
$cta_body    = 'No sales team and no discovery funnel. The first call is with a bookkeeper who can tell you straight away whether we can help.';
include __DIR__ . '/includes/partials/cta.php';
include __DIR__ . '/includes/footer.php';
