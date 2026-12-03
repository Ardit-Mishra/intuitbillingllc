<?php
require_once __DIR__ . '/lib/square.php';

$receipt = flash_get('receipt');

// Nothing to show (direct visit or a refresh) — send them back to the form.
if (!is_array($receipt)) {
    header('Location: /pay.php', true, 303);
    exit;
}

$page_title = 'Payment received — Intuit Billings';
$page_desc  = 'Your payment to Intuit Billings was received.';
include __DIR__ . '/includes/header.php';
?>

<div class="shell">
  <div class="thanks-wrap">
    <div class="thanks-mark"><?= icon('check', 'icon') ?></div>

    <h1 style="font-size:clamp(2rem,4vw,2.9rem)">Payment received</h1>
    <p>
      Thanks, <?= e((string) $receipt['name']) ?>. Square has emailed a receipt to
      <?= e((string) $receipt['email']) ?>.
    </p>

    <dl class="receipt-grid">
      <div>
        <dt>Amount</dt>
        <dd><strong>$<?= e((string) $receipt['amount']) ?> <?= e((string) $receipt['currency']) ?></strong></dd>
      </div>
      <?php if (!empty($receipt['reference'])): ?>
        <div>
          <dt>Invoice</dt>
          <dd><?= e((string) $receipt['reference']) ?></dd>
        </div>
      <?php endif; ?>
      <?php if (!empty($receipt['last_4'])): ?>
        <div>
          <dt>Card</dt>
          <dd><?= e((string) $receipt['card_brand']) ?> &bull;&bull;&bull;&bull; <?= e((string) $receipt['last_4']) ?></dd>
        </div>
      <?php endif; ?>
      <div>
        <dt>Reference</dt>
        <dd class="receipt-id"><?= e((string) $receipt['payment_id']) ?></dd>
      </div>
    </dl>

    <div class="thanks-actions">
      <?php if (!empty($receipt['receipt_url'])): ?>
        <a class="btn btn-primary btn-lg" href="<?= e((string) $receipt['receipt_url']) ?>"
           target="_blank" rel="noopener">View Square receipt</a>
      <?php endif; ?>
      <a class="btn btn-ghost btn-lg" href="/index.php">Back to the homepage</a>
    </div>

    <p style="font-size:.9rem;margin-top:2.5rem">
      Keep this reference if you need to ask us about the payment, or call
      <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a>.
    </p>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
