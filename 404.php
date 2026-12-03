<?php
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);
$page_title = 'Page not found — Intuit Billings';
$page_desc  = 'That page does not exist. Browse our bookkeeping services or get in touch.';
include __DIR__ . '/includes/header.php';
?>

<div class="shell">
  <div class="thanks-wrap">
    <span class="eyebrow" style="justify-content:center">Error 404</span>
    <h1 style="font-size:clamp(2rem,4vw,2.9rem)">This page does not reconcile</h1>
    <p>The page you were looking for is not here. These are the ones that are:</p>

    <div class="thanks-actions">
      <a class="btn btn-primary" href="/index.php">Homepage</a>
      <a class="btn btn-ghost" href="/services.php">Services</a>
      <a class="btn btn-ghost" href="/pricing.php">Pricing</a>
      <a class="btn btn-ghost" href="/contact.php">Contact</a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
