<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Pricing — Intuit Billings';
$page_desc  = 'Monthly bookkeeping plans from $299. Customized services and annual arrangements are quoted separately.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Pricing</span>
    <h1>Flat monthly fees</h1>
    <p>
      Compare our standard monthly plans below. Customized services and annual arrangements
      receive a separate written quote with their own billing and cancellation terms.
    </p>
  </div>
</section>

<section class="section-tight">
  <div class="shell legal-prose">
    <h2>Customized Subscription Packages</h2>
    <p>In addition to our standard monthly bookkeeping plans, we can quote customized service packages and annual subscription options based on your business requirements.</p>
    <p>Pricing depends on the scope of services, payroll requirements, transaction volume and subscription arrangement. Your proposal states all applicable charges before payment. The monthly prices above are not annual prices.</p>
    <a class="btn btn-primary" href="/contact.php">Request a custom quote</a>
  </div>
</section>

<section class="section-tight">
  <div class="shell">
    <?php include __DIR__ . '/includes/partials/pricing-cards.php'; ?>

    <div class="price-note">
      <?= icon('receipt', 'icon icon-sm') ?>
      <p>
        <strong>About these numbers:</strong> the figures above are our standard rates for a
        single-entity business. Your quote depends on transaction volume, number of accounts
        and how current your books are — we confirm it in writing after the free review,
        and it does not change unless your scope does.
      </p>
    </div>
  </div>
</section>

<section class="section section-sand">
  <div class="shell">
    <div class="section-head">
      <span class="eyebrow">Side by side</span>
      <h2>What changes between plans</h2>
    </div>

    <div class="table-wrap">
      <table class="compare">
        <caption class="sr-only">Comparison of Intuit Billings monthly plans</caption>
        <thead>
          <tr>
            <th scope="col">Included</th>
            <th scope="col">Starter</th>
            <th scope="col">Growth</th>
            <th scope="col">Full-Service</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $rows = [
            ['Monthly transactions',        'Up to 150', 'Up to 500', 'Unlimited'],
            ['Financial accounts',          '2',         'Up to 6',   'Unlimited'],
            ['Entities',                    '1',         '1',         'Unlimited'],
            ['Monthly P&amp;L and balance sheet', 'Yes',  'Yes',       'Yes'],
            ['Cash-flow statement',         '&mdash;',   'Yes',       'Yes'],
            ['Accounts payable &amp; receivable', '&mdash;', 'Yes',   'Yes'],
            ['Payroll reconciliation',      '&mdash;',   'Yes',       'Yes'],
            ['Sales tax filing',            'Add-on',    'Add-on',    'Included'],
            ['Class / project reporting',   '&mdash;',   '&mdash;',   'Yes'],
            ['Review calls',                'Annual',    'Quarterly', 'Monthly'],
            ['Year-end CPA package',        'Yes',       'Yes',       'Yes'],
            ['Support response',            '1 business day', 'Same day', 'Same day + direct line'],
          ];
          foreach ($rows as $row): ?>
            <tr>
              <th scope="row"><?= $row[0] ?></th>
              <td><?= $row[1] ?></td>
              <td><?= $row[2] ?></td>
              <td><?= $row[3] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section block-ink">
  <div class="shell">
    <div class="grid grid-2">
      <div class="card value-card reveal">
        <span class="service-icon icon-fam-2"><?= icon('broom', 'icon icon-lg') ?></span>
        <h3>Catch-up &amp; cleanup projects</h3>
        <p>
          Quoted as a one-time flat fee, typically $75&ndash;$150 per month of backlog depending on
          transaction volume and how much source documentation exists. We give you the number
          after a free diagnostic review of your file — before any work starts.
        </p>
        <ul class="check-list">
          <li><?= icon('check') ?><span>Diagnostic review at no charge</span></li>
          <li><?= icon('check') ?><span>Fixed fee agreed in writing</span></li>
          <li><?= icon('check') ?><span>Most projects finished in 2&ndash;4 weeks</span></li>
        </ul>
      </div>

      <div class="card value-card reveal">
        <span class="service-icon icon-fam-3"><?= icon('shield', 'icon icon-lg') ?></span>
        <h3>Add-on services</h3>
        <p>Available on any plan, billed at a flat monthly rate so your total stays predictable.</p>
        <ul class="check-list">
          <li><?= icon('check') ?><span>Sales tax filing &mdash; from $75/month per state</span></li>
          <li><?= icon('check') ?><span>Payroll processing &mdash; from $90/month</span></li>
          <li><?= icon('check') ?><span>1099 filing &mdash; $12 per contractor at year end</span></li>
          <li><?= icon('check') ?><span>Additional entity &mdash; from $199/month</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php
$cta_heading = 'Get your number in one phone call.';
$cta_body    = 'Tell us your transaction volume and how current your books are, and we will quote the monthly fee on the spot.';
include __DIR__ . '/includes/partials/cta.php';
include __DIR__ . '/includes/footer.php';
