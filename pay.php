<?php
require_once __DIR__ . '/lib/square.php';

$errors    = flash_get('pay_errors', []);
$pay_fail  = flash_get('pay_fail');
$configured = !defined('NETLIFY_STATIC_BUILD') && square_is_configured();

// Quick-select buttons use the monthly plan prices.
$plans = cfg('pricing');

// One idempotency key per rendered form: a double-submit cannot double-charge.
$idempotency_key = bin2hex(random_bytes(16));
$_SESSION['pay_idempotency'] = $idempotency_key;

$prefill_amount = '';
if (isset($_GET['amount']) && is_string($_GET['amount'])) {
    $cents = payment_parse_amount($_GET['amount']);
    if ($cents !== null && $cents > 0) {
        $prefill_amount = number_format($cents / 100, 2, '.', '');
    }
}
$prefill_ref = isset($_GET['ref']) && is_string($_GET['ref'])
    ? substr(preg_replace('/[^A-Za-z0-9\-\s]/', '', $_GET['ref']), 0, 40)
    : '';

$page_title = 'Payment information — Intuit Billings';
$page_desc  = 'Card payments are not available online yet. Contact Intuit Billings about your invoice.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Payments</span>
    <h1>Payment information</h1>
    <p>
      Online card payments are not available yet. Please contact us about your invoice.
    </p>
  </div>
</section>

<section class="section-tight">
  <div class="shell contact-layout">

    <div class="card form-card">
      <?php if (!$configured): ?>

        <div class="alert alert-err" role="status">
          <?= icon('receipt', 'icon icon-sm') ?>
          <div>
            <strong>Card payments are not switched on yet</strong>
            We are finishing setup with our payment processor. In the meantime, call us on
            <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a>
            to discuss payment options.
          </div>
        </div>

      <?php else: ?>

        <h2 style="font-size:1.5rem;margin-bottom:.5rem">Card payment</h2>
        <p style="color:var(--muted);font-size:.95rem;margin-bottom:1.75rem">
          Enter the amount shown on your invoice. You will get a receipt by email from Square
          as soon as the payment goes through.
        </p>

        <?php if ($pay_fail): ?>
          <div class="alert alert-err" role="alert">
            <?= icon('receipt', 'icon icon-sm') ?>
            <div>
              <strong>That payment did not go through</strong>
              <?= e((string) $pay_fail) ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (square_is_sandbox()): ?>
          <div class="alert alert-ok" role="status">
            <?= icon('shield', 'icon icon-sm') ?>
            <div>
              <strong>Test mode</strong>
              This form is connected to Square&rsquo;s sandbox. Real cards are not charged.
            </div>
          </div>
        <?php endif; ?>

        <form id="payForm" method="post" action="/pay-process.php" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="idempotency_key" value="<?= e($idempotency_key) ?>">
          <input type="hidden" name="source_id" id="sourceId" value="">

          <div class="form-grid">
            <div class="field field-full">
              <label>Amount to pay <span class="req" aria-hidden="true">*</span></label>
              <div class="amount-presets" role="group" aria-label="Common amounts">
                <?php foreach ($plans as $plan): ?>
                  <button type="button" class="amount-preset" data-amount="<?= (int) $plan['price'] ?>.00">
                    <span><?= e($plan['name']) ?></span>
                    <strong>$<?= number_format((int) $plan['price']) ?></strong>
                  </button>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="field<?= isset($errors['amount']) ? ' has-error' : '' ?>">
              <label for="amount">Or enter an amount <span class="req" aria-hidden="true">*</span></label>
              <div class="amount-input">
                <span aria-hidden="true">$</span>
                <input type="text" id="amount" name="amount" inputmode="decimal"
                       value="<?= e($prefill_amount) ?>" placeholder="0.00" required>
              </div>
              <?php if (isset($errors['amount'])): ?>
                <p class="field-error"><?= e($errors['amount']) ?></p>
              <?php else: ?>
                <p class="hint">
                  Between <?= e(payment_format_amount(((int) cfg('square.min_amount')) * 100)) ?>
                  and <?= e(payment_format_amount(((int) cfg('square.max_amount')) * 100)) ?>.
                </p>
              <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['reference']) ? ' has-error' : '' ?>">
              <label for="reference">Invoice number</label>
              <input type="text" id="reference" name="reference" value="<?= e($prefill_ref) ?>"
                     placeholder="INV-1042">
              <?php if (isset($errors['reference'])): ?>
                <p class="field-error"><?= e($errors['reference']) ?></p>
              <?php else: ?>
                <p class="hint">Optional, but it helps us match the payment.</p>
              <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
              <label for="payer_name">Name on the account <span class="req" aria-hidden="true">*</span></label>
              <input type="text" id="payer_name" name="name" autocomplete="name" required>
              <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
              <label for="payer_email">Email for the receipt <span class="req" aria-hidden="true">*</span></label>
              <input type="email" id="payer_email" name="email" autocomplete="email" required>
              <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
            </div>

            <div class="field field-full">
              <label for="card-container">Card details <span class="req" aria-hidden="true">*</span></label>
              <!-- Square injects a secure iframe here; the card never reaches our server. -->
              <div id="card-container"></div>
              <p class="field-error" id="cardError" hidden></p>
              <div class="card-brands" aria-label="Accepted cards">
                <span>VISA</span><span>MASTERCARD</span><span>AMEX</span>
                <span>DISCOVER</span><span>APPLE PAY</span><span>GOOGLE PAY</span>
              </div>
              <p class="pay-descriptor">
                All amounts are in <strong>USD</strong>. This payment will appear on your
                statement as <strong><?= e(cfg('legal.descriptor')) ?></strong>.
              </p>
            </div>

            <div class="field field-full<?= isset($errors['terms']) ? ' has-error' : '' ?>">
              <label class="pay-terms" for="pay_terms">
                <input type="checkbox" id="pay_terms" name="terms" value="yes" required>
                <span>
                  I authorise this charge and agree to the
                  <a href="/terms.php" target="_blank" rel="noopener">Terms of Service</a>,
                  <a href="/refunds.php" target="_blank" rel="noopener">Refund &amp; Cancellation Policy</a>
                  and <a href="/privacy.php" target="_blank" rel="noopener">Privacy Policy</a>.
                </span>
              </label>
              <?php if (isset($errors['terms'])): ?><p class="field-error"><?= e($errors['terms']) ?></p><?php endif; ?>
            </div>

            <div class="field field-full">
              <button type="submit" class="btn btn-primary btn-lg btn-block" id="payButton">
                Pay securely
              </button>
              <p class="pay-trust">
                <?= icon('shield', 'icon icon-sm') ?>
                <span>Processed by Square over an encrypted connection. We never see your card number.</span>
              </p>
            </div>
          </div>
        </form>

      <?php endif; ?>
    </div>

    <div style="display:grid;gap:1.25rem">
      <aside class="call-panel">
        <div>
          <h2>Questions about an invoice?</h2>
          <p>Call before you pay if anything on it does not look right. We would rather fix it than refund it.</p>
        </div>
        <a class="call-big" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>">
          <?= icon('phone', 'icon') ?><?= e(cfg('company.phone')) ?>
        </a>
        <ul class="call-meta">
          <li><?= icon('clock', 'icon icon-sm') ?><span><?= e(cfg('company.hours')) ?></span></li>
          <li><?= icon('mail', 'icon icon-sm') ?><a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a></li>
        </ul>
      </aside>

      <div class="card">
        <h3 style="font-size:1.1rem;margin-bottom:1rem">What this pays for</h3>
        <p style="font-size:.93rem;color:var(--muted);margin-bottom:1rem">
          Professional bookkeeping services for US businesses &mdash; monthly bookkeeping, cleanup
          and catch-up work, financial reporting, payroll support and sales tax filing. Services
          are delivered to the schedule in your engagement letter; monthly books close within ten
          days of month end. Nothing is shipped.
        </p>
        <p style="font-size:.93rem;color:var(--muted)">
          See the <a href="/refunds.php">Refund &amp; Cancellation Policy</a> before paying.
        </p>
      </div>

      <div class="card">
        <h3 style="font-size:1.1rem;margin-bottom:1rem">Other ways to pay</h3>
        <ul class="check-list">
          <li><?= icon('check') ?><span><strong>ACH bank transfer</strong> &mdash; no processing fee. Ask us for details.</span></li>
          <li><?= icon('check') ?><span><strong>Cheque</strong> &mdash; payable to <?= e(cfg('company.name')) ?>, posted to the office address.</span></li>
          <li><?= icon('check') ?><span><strong>Autopay</strong> &mdash; monthly clients can keep a card on file so invoices settle automatically.</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php
if ($configured) {
    $square = square_config();
    ?>
    <script src="<?= e(square_sdk_url()) ?>"></script>
    <script>
      window.IB_SQUARE = {
        appId: <?= json_encode((string) $square['application_id']) ?>,
        locationId: <?= json_encode((string) $square['location_id']) ?>
      };
    </script>
    <script src="/assets/js/pay.js?v=1" defer></script>
    <?php
}
include __DIR__ . '/includes/footer.php';
