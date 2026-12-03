<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Privacy Policy — Intuit Billings';
$page_desc  = 'How Intuit Billings collects, uses, stores and protects your personal and financial information.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Legal</span>
    <h1>Privacy Policy</h1>
    <p>Effective <?= e(cfg('legal.effective_date')) ?>. This policy explains what we collect, why, and what we never do with it.</p>
  </div>
</section>

<section class="section-tight">
  <div class="shell legal-prose">
    <h2>Who we are</h2>
    <p>
      <?= e(cfg('legal.entity')) ?> (&ldquo;Intuit Billings&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo;) is a bookkeeping
      practice registered in <?= e(cfg('legal.state')) ?>, at <?= e(cfg('company.address')) ?>,
      <?= e(cfg('company.city')) ?>. We are the controller of the personal information described below.
      Questions about this policy go to
      <a href="mailto:<?= e(cfg('legal.privacy_email')) ?>"><?= e(cfg('legal.privacy_email')) ?></a>
      or <?= e(cfg('company.phone')) ?>.
    </p>

    <h2>What we collect</h2>
    <h3>When you contact us</h3>
    <p>
      Our contact form collects your name, business name, email address, telephone number, the
      service you are interested in, your approximate transaction volume, how current your books
      are, and whatever you write in the message field. We collect this only to answer your
      inquiry and prepare a quote.
    </p>

    <h3>When we invoice you</h3>
    <p>
      We use invoice and billing information needed to document the agreed services and payments.
      Online card entry is not currently available on this website. Do not send card details through
      the public contact form.
    </p>

    <h3>When you become a client</h3>
    <p>
      Delivering bookkeeping services requires access to your financial records: bank and credit
      card statements, invoices, receipts, payroll records and your accounting file. Bank
      connections we use are read-only. We access this information solely to perform the services
      you have engaged us for.
    </p>

    <h3>Automatically</h3>
    <p>
      Netlify processes contact form submissions and may record technical information needed to
      operate and protect the service. This site sets no advertising or
      analytics cookies and runs no tracking pixels. Your light/dark theme preference is stored
      in your own browser&rsquo;s local storage and is never sent to us.
    </p>

    <h2>Third parties your browser contacts</h2>
    <ul class="check-list">
      <li><?= icon('check') ?><span><strong>Netlify</strong> &mdash; hosts this website and processes public contact form submissions.</span></li>
      <li><?= icon('check') ?><span><strong>Google Fonts</strong> &mdash; serves the typefaces used on this site. Google receives your IP address as part of that request.</span></li>
    </ul>
    <p>We do not sell, rent or trade your personal information to anyone, for any purpose, ever.</p>

    <h2>Who else sees your information</h2>
    <p>We share information only with:</p>
    <ul class="check-list">
      <li><?= icon('check') ?><span>Service providers involved in the services you engage us for, including website hosting, accounting software platforms, payroll providers and document storage.</span></li>
      <li><?= icon('check') ?><span>Your own CPA, attorney or advisors, when you ask us to.</span></li>
      <li><?= icon('check') ?><span>Government authorities, where the law requires it of us.</span></li>
    </ul>

    <h2>How long we keep it</h2>
    <p>
      Inquiries that do not become engagements are deleted within 24 months. Client financial
      records are retained for seven years after an engagement ends, which is the period relevant
      tax and professional record-keeping rules require. Payment records are retained for seven
      years. You may ask us to delete anything we are not legally required to keep.
    </p>

    <h2>How we protect it</h2>
    <ul class="check-list">
      <li><?= icon('check') ?><span>Transport encryption (TLS) across the whole site.</span></li>
      <li><?= icon('check') ?><span>Do not submit card details through the contact form; this website does not currently accept online card payments.</span></li>
      <li><?= icon('check') ?><span>Two-factor authentication on every system that holds client data.</span></li>
      <li><?= icon('check') ?><span>Read-only bank connections, so we can see transactions but never move money.</span></li>
      <li><?= icon('check') ?><span>Access removed on the day an engagement ends or a team member leaves.</span></li>
    </ul>

    <h2>Your rights</h2>
    <p>
      You may ask us for a copy of the personal information we hold about you, ask us to correct
      it, ask us to delete what we are not required to retain, or withdraw consent to being
      contacted. Email <a href="mailto:<?= e(cfg('legal.privacy_email')) ?>"><?= e(cfg('legal.privacy_email')) ?></a>
      and we will respond within 30 days.
    </p>
    <p>
      If you are a California resident, the CCPA gives you the rights to know, delete, correct and
      opt out of sale. We do not sell personal information, so there is nothing to opt out of, and
      we will never discriminate against you for exercising any of these rights.
    </p>

    <h2>Children</h2>
    <p>This site and our services are for businesses. We do not knowingly collect information from anyone under 18.</p>

    <h2>Changes</h2>
    <p>
      If we change this policy we will update the effective date above, and we will tell active
      clients by email before any material change takes effect.
    </p>

    <p class="legal-contact">
      <strong><?= e(cfg('legal.entity')) ?></strong><br>
      <?= e(cfg('company.address')) ?><br>
      <?= e(cfg('company.city')) ?><br>
      <a href="mailto:<?= e(cfg('legal.privacy_email')) ?>"><?= e(cfg('legal.privacy_email')) ?></a> &middot;
      <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a>
    </p>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
