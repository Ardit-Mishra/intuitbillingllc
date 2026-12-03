<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Terms of Service — Intuit Billings';
$page_desc  = 'The terms governing use of the Intuit Billings website and our bookkeeping services.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Legal</span>
    <h1>Terms of Service</h1>
    <p>Effective <?= e(cfg('legal.effective_date')) ?>. These terms govern this website and the services we provide.</p>
  </div>
</section>

<section class="section-tight">
  <div class="shell legal-prose">
    <h2>1. Who these terms are between</h2>
    <p>
      These terms are an agreement between you and <?= e(cfg('legal.entity')) ?>, a bookkeeping
      practice located at <?= e(cfg('company.address')) ?>, <?= e(cfg('company.city')) ?>. By using
      this website or engaging our services you accept them. Where you have signed an engagement
      letter with us, that letter governs if it conflicts with anything here.
    </p>

    <h2>2. What we do &mdash; and what we do not</h2>
    <p>
      We provide bookkeeping services to businesses: recording and categorizing transactions,
      reconciling accounts, preparing financial statements, supporting payroll, filing sales tax
      returns, and preparing year-end records for your tax preparer.
    </p>
    <p>
      <strong>We are not a CPA firm, a law firm or a registered investment adviser.</strong> We do
      not prepare or sign income tax returns, perform audits, reviews or compilations under AICPA
      standards, give legal advice, or give investment advice. Nothing on this website is tax,
      legal or investment advice, and you should not act on it as though it were. Where you need
      those services we will work alongside the professional you appoint.
    </p>

    <h2>3. Your responsibilities</h2>
    <p>Our work is only as good as what we are given. You agree to:</p>
    <ul class="check-list">
      <li><?= icon('check') ?><span>Give us complete, accurate records and supporting documents in reasonable time.</span></li>
      <li><?= icon('check') ?><span>Keep the access credentials you grant us current, and tell us promptly when they change.</span></li>
      <li><?= icon('check') ?><span>Review the financial statements we deliver and tell us about anything that looks wrong.</span></li>
      <li><?= icon('check') ?><span>Remain responsible for your own tax filings, regulatory obligations and the final accuracy of your records.</span></li>
    </ul>
    <p>
      We rely on the information you provide without independently auditing or verifying it. We are
      not responsible for consequences that follow from records that were incomplete, inaccurate or
      given to us late.
    </p>

    <h2>4. Fees and payment</h2>
    <p>
      Fees are as stated in your engagement letter and are quoted in US dollars. Six-month and annual
      services are billed as stated in the accepted agreement; additional work is billed as agreed in writing before it starts. Invoices are
      due according to the invoice. Any late-payment consequence must be specified in the accepted
      agreement and permitted by law.
      Billing, cancellation and refunds are set out in our
      <a href="/refunds.php">Refund &amp; Cancellation Policy</a>, which forms part of these terms.
    </p>

    <h2>5. Payment processing</h2>
    <p>
      Online card payments are currently unavailable on this site. If card payments are enabled
      later, the checkout will identify the processor and applicable payment terms before you pay.
      See our <a href="/billing.php">Billing &amp; Payment Policy</a> for invoice and subscription information.
    </p>

    <h2>6. Confidentiality</h2>
    <p>
      We treat everything you give us as confidential and use it only to perform the services. We
      do not disclose it to anyone outside our practice except the service providers who help us
      deliver the work, people you direct us to share it with, and where the law requires
      disclosure. This obligation survives the end of our engagement.
    </p>

    <h2>7. Ownership of records</h2>
    <p>
      Your financial records and the statements we prepare for you are yours. Our internal working
      papers, templates, checklists and procedures remain ours. On request at the end of an
      engagement we will export your records to you in a standard format at no charge.
    </p>

    <h2>8. Term and termination</h2>
    <p>
      You can request cancellation of a six-month or annual engagement at any time. The effective date,
      renewal and any amount due after the 30-day money-back guarantee follow the written terms accepted before payment.
      We may suspend or end services immediately if we are asked to do something unlawful
      or unethical, if we are repeatedly denied the records we need to work, or if fees remain
      unpaid after notice.
    </p>

    <h2>9. Limitation of liability</h2>
    <p>
      To the maximum extent the law allows, our total liability arising out of or relating to our
      services is limited to the fees you paid us in the twelve months before the event giving
      rise to the claim. Neither party is liable for indirect, incidental, special or consequential
      damages, or for lost profits. Nothing in these terms excludes liability for fraud, wilful
      misconduct or anything else that cannot lawfully be excluded.
    </p>

    <h2>10. Website use</h2>
    <p>
      This website is provided for information. We try to keep it accurate but make no warranty
      that it is complete or current, and pricing shown here is indicative until confirmed in a
      written quote. You may not attempt to gain unauthorised access to it, interfere with its
      operation, or use it to transmit anything unlawful.
    </p>

    <h2>11. Governing law</h2>
    <p>
      These terms are governed by the laws of <?= e(cfg('legal.governing_law')) ?>, without regard to
      its conflict-of-law rules. Disputes are subject to the exclusive jurisdiction of the state
      and federal courts located there. We both agree to attempt to resolve any dispute by direct
      discussion first.
    </p>

    <h2>12. Changes</h2>
    <p>
      We may update these terms; the effective date above will change when we do, and we will
      notify active clients by email of any material change before it takes effect.
    </p>

    <h2>13. Contact</h2>
    <p class="legal-contact">
      <strong><?= e(cfg('legal.entity')) ?></strong><br>
      <?= e(cfg('company.address')) ?><br>
      <?= e(cfg('company.city')) ?><br>
      <a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a> &middot;
      <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a><br>
      <?= e(cfg('company.hours')) ?>
    </p>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
