<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Refund &amp; Cancellation Policy — Intuit Billings';
$page_desc  = 'Intuit Billings refund, cancellation and billing policy: how monthly service, catch-up projects and card payments are handled.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Legal</span>
    <h1>Refund &amp; Cancellation Policy</h1>
    <p>Effective <?= e(cfg('legal.effective_date')) ?>. Plain terms on billing, cancellation and when we give money back.</p>
  </div>
</section>

<section class="section-tight">
  <div class="shell legal-prose">
    <h2>What you are buying</h2>
    <p>
      Intuit Billings sells professional bookkeeping services to businesses in the United States:
      monthly bookkeeping, cleanup and catch-up work, financial reporting, payroll support, sales
      tax filing and year-end preparation for your CPA. These are services, not physical goods, so
      nothing is shipped and there is nothing to return.
    </p>

    <h2>Billing</h2>
    <ul class="check-list">
      <li><?= icon('check') ?><span><strong>Monthly service</strong> is billed in advance, on the same day each month, at the flat fee stated in your engagement letter.</span></li>
      <li><?= icon('check') ?><span><strong>Catch-up and cleanup projects</strong> are billed as a one-time fixed fee agreed in writing before work starts. Projects over $2,000 are split 50% at the start and 50% on delivery.</span></li>
      <li><?= icon('check') ?><span><strong>Add-on services</strong> are billed monthly alongside your plan.</span></li>
      <li><?= icon('check') ?><span>All amounts are in <strong>US dollars (USD)</strong>. We charge no setup fee and no cancellation fee.</span></li>
    </ul>
    <p>
      Card payments appear on your statement as
      <strong><?= e(cfg('legal.descriptor')) ?></strong>. If you see a charge you do not recognise,
      call us on <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a>
      before disputing it &mdash; we can almost always resolve it the same day.
    </p>

    <h2>When services are delivered</h2>
    <p>
      Monthly bookkeeping for a given month is delivered as a closed set of financial statements
      within ten calendar days of that month ending. Catch-up projects are delivered on the date
      agreed in your written scope, typically two to four weeks from receiving your records.
      Onboarding begins within five business days of your first payment.
    </p>

    <h2>Cancelling</h2>
    <p>
      Monthly service is month-to-month. There is no annual contract and no minimum term. Cancel
      by emailing <a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a>
      or calling us, with <?= (int) cfg('legal.notice_days') ?> days&rsquo; notice. You are billed for
      the notice period and we close the books for every month in it, so you leave with records
      that are current, not half-finished. Your files are exported to you at no charge.
    </p>

    <h2>Refunds</h2>
    <ul class="check-list">
      <li><?= icon('check') ?><span><strong>Work not yet started.</strong> A full refund, no questions asked, if you cancel before we begin work on the period you paid for.</span></li>
      <li><?= icon('check') ?><span><strong>Work in progress.</strong> A pro-rata refund for the portion not yet delivered.</span></li>
      <li><?= icon('check') ?><span><strong>Our error.</strong> If we miss our ten-day close commitment, that month&rsquo;s fee is credited or refunded in full at your choice.</span></li>
      <li><?= icon('check') ?><span><strong>Duplicate or incorrect charge.</strong> Refunded in full as soon as you tell us, usually the same business day.</span></li>
      <li><?= icon('check') ?><span><strong>Completed and delivered work</strong> is not refundable, because the service has been performed &mdash; but see below if you are unhappy with it.</span></li>
    </ul>

    <h2>If you are not happy with the work</h2>
    <p>
      Tell us within <?= (int) cfg('legal.refund_days') ?> days of delivery. We will re-perform the work at
      no charge. If it still is not right after that, we refund the fee for the affected period in
      full. We would rather fix it or refund it than argue about it.
    </p>

    <h2>How refunds are paid</h2>
    <p>
      Refunds go back to the original payment method, which for card payments means the same card
      through Square. We process approved refunds within three business days; your bank then
      typically takes five to ten business days to post it. We will email you a confirmation when
      we send it.
    </p>

    <h2>Requesting a refund</h2>
    <p>
      Email <a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a> or call
      <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a> during
      <?= e(cfg('company.hours')) ?>. Include the invoice number or the payment reference from your
      receipt. We acknowledge every request within one business day.
    </p>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
