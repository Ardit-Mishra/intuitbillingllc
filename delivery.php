<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Service Delivery Policy — Intuit Billings';
$page_desc = 'How Intuit Billings delivers bookkeeping and payroll support remotely.';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="shell"><span class="eyebrow">Legal</span><h1>Service Delivery Policy</h1><p>What to expect from remote bookkeeping and payroll support.</p></div></section>
<section class="section-tight"><div class="shell legal-prose">
  <h2>Scope and start</h2>
  <p>Services are delivered remotely unless a separate written agreement says otherwise. Your proposal identifies the specific bookkeeping, financial reporting, billing support and payroll tasks we will perform, along with the start date, schedule, deliverables and any software or third-party costs.</p>
  <h2>Records and access</h2>
  <p>You provide the records, authorizations and access needed for the agreed work. We confirm a suitable way to exchange financial and payroll information during onboarding. Please do not send sensitive payroll or banking records through the public contact form.</p>
  <h2>Delivery and changes</h2>
  <p>We deliver statements, reconciliations, payroll records or other agreed outputs through the channels and timetable in your written scope. Delays caused by missing records or changed requirements are communicated to you. Additional work is quoted before it begins.</p>
  <h2>Support</h2>
  <p>Contact <a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a> or <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a> with questions about delivery or corrections.</p>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
