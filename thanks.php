<?php
require_once __DIR__ . '/includes/functions.php';

$lead_name   = flash_get('lead_name');
$lead_mailed = flash_get('lead_mailed');

$page_title = 'Request received — Intuit Billings';
$page_desc  = 'Thanks for contacting Intuit Billings. We reply to every inquiry within one business day.';
include __DIR__ . '/includes/header.php';
?>

<div class="shell">
  <div class="thanks-wrap">
    <div class="thanks-mark"><?= icon('check', 'icon') ?></div>

    <h1 style="font-size:clamp(2rem,4vw,2.9rem)">
      <?= $lead_name ? 'Thanks, ' . e((string) $lead_name) . '.' : 'Thanks — we have your request.' ?>
    </h1>

    <p>
      Your request is in. <?= e(cfg('company.response')) ?>
      If it is urgent, call us and we will pick it up straight away.
    </p>

    <?php if ($lead_mailed === false): ?>
      <p style="font-size:.92rem">
        Note: our mail server did not confirm delivery, so your details were saved locally
        instead. If you have not heard from us by tomorrow, please call.
      </p>
    <?php endif; ?>

    <div class="thanks-actions">
      <a class="btn btn-primary btn-lg" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>">
        <?= icon('phone', 'icon icon-sm') ?> <?= e(cfg('company.phone')) ?>
      </a>
      <a class="btn btn-ghost btn-lg" href="/index.php">Back to the homepage</a>
    </div>

    <p style="font-size:.9rem;margin-top:2.5rem">
      While you wait: have a look at
      <a href="/pricing.php">how our flat fees work</a> or
      <a href="/index.php#faq">the questions owners ask most</a>.
    </p>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
