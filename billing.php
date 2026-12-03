<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Billing & Payment Policy — Intuit Billings';
$page_desc = 'How Intuit Billings documents charges, subscriptions and payment questions.';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="shell"><span class="eyebrow">Legal</span><h1>Billing &amp; Payment Policy</h1><p>How prices, invoices and payment arrangements are communicated.</p></div></section>
<section class="section-tight"><div class="shell legal-prose">
  <h2>Written pricing</h2>
  <p>Our <a href="/pricing.php">pricing page</a> lists $649 total for six-month service and $999 total for annual service. Any additional work is quoted separately. Your written agreement or billing document identifies the services, amount in USD, payment timing, delivery schedule and any renewal terms before payment.</p>
  <h2>Authorization and recurring charges</h2>
  <p>We only bill according to the arrangement you accept. A recurring subscription must identify its amount or pricing method, charge schedule, renewal terms and cancellation procedure in your written agreement. A change in scope or price requires updated written terms.</p>
  <h2>Declined payments and balances</h2>
  <p>If a payment is declined, the balance remains due under your invoice or agreement. Contact us to confirm the amount and available payment methods. Any late fee, retry, or service suspension applies only if disclosed in your written agreement and permitted by law.</p>
  <h2>Cancellation and guarantee</h2>
  <p>You can request cancellation at any time. Every payment has a 30-day money-back guarantee starting on its payment date, including payments for six-month and annual arrangements. See our <a href="/refunds.php">Refund &amp; Cancellation Policy</a> for how to request a refund.</p>
  <h2>Questions and corrections</h2>
  <p>We provide an invoice when a customer requests one. For an invoice, a billing correction or payment support, email <a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a> or call <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a>. Our <a href="/refunds.php">Refund &amp; Cancellation Policy</a> explains how refund requests are handled.</p>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
