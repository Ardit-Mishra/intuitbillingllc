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
      <li><?= icon('check') ?><span><strong>Monthly service</strong> follows the price and billing schedule in your written agreement.</span></li>
      <li><?= icon('check') ?><span><strong>Annual arrangements</strong> are quoted separately, with the term, renewal and cancellation conditions stated before acceptance.</span></li>
      <li><?= icon('check') ?><span><strong>Catch-up and cleanup projects</strong> are billed as a one-time fixed fee agreed in writing before work starts. Projects over $2,000 are split 50% at the start and 50% on delivery.</span></li>
      <li><?= icon('check') ?><span><strong>Add-on services</strong> are billed monthly alongside your plan.</span></li>
      <li><?= icon('check') ?><span>All amounts are in <strong>US dollars (USD)</strong>. We charge no setup fee and no cancellation fee.</span></li>
    </ul>
    <p>If you do not recognize an invoice or charge, contact us at <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a> so we can investigate.</p>

    <h2>When services are delivered</h2>
    <p>
      Monthly bookkeeping for a given month is delivered as a closed set of financial statements
      within ten calendar days of that month ending. Catch-up projects are delivered on the date
      agreed in your written scope, typically two to four weeks from receiving your records.
      Onboarding begins within five business days of your first payment.
    </p>

    <h2>Cancelling</h2>
    <p>
      You can request cancellation at any time by emailing <a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a>
      or calling us. We do not require a long-term service contract. The effective date, renewal and any remaining amount due are
      determined by your written subscription or project agreement. We will confirm your request
      and explain the next steps for your records.
    </p>

    <h2>30-day money-back guarantee</h2>
    <p>Every payment is eligible for a full refund when you request it within 30 calendar days of its payment date. This includes monthly and annual subscription payments and payments for completed service work. Each payment has its own 30-day period.</p>

    <h2>Refunds after 30 days</h2>
    <ul class="check-list">
      <li><?= icon('check') ?><span><strong>Work not yet started.</strong> Contact us promptly so we can review the charge and the terms of your agreement.</span></li>
      <li><?= icon('check') ?><span><strong>Work in progress or delivered.</strong> After the guarantee period, eligibility depends on the work completed and the written terms for your arrangement.</span></li>
      <li><?= icon('check') ?><span><strong>Duplicate or incorrect charge.</strong> Contact support with the invoice or payment reference so we can investigate and correct it.</span></li>
    </ul>

    <h2>If you are not happy with the work</h2>
    <p>
      Tell us what needs correction and provide the relevant invoice or deliverable. We will review
      the issue and respond with the available correction or refund options under your agreement.
    </p>

    <h2>How refunds are paid</h2>
    <p>
      Approved refunds are sent through the original payment channel where possible. The timing
      depends on the payment provider and financial institution; we will confirm the status with you.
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
