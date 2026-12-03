<?php
require_once __DIR__ . '/functions.php';

$company    = cfg('company');
$page_title = $page_title ?? $company['name'];
$page_desc  = $page_desc  ?? 'Bookkeeping, cleanup and financial reporting for US small businesses. Six-month and annual service options.';
$share_title = $share_title ?? $page_title;
$share_desc  = $share_desc ?? $page_desc;
$share_base  = rtrim((string) (getenv('DEPLOY_PRIME_URL') ?: getenv('URL') ?: 'https://intuitbillingsllc.netlify.app'), '/');
$share_image = $share_base . '/assets/img/share-card.png';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="theme-color" content="#ffffff">
<meta property="og:title" content="<?= e($share_title) ?>">
<meta property="og:description" content="<?= e($share_desc) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Intuit Billings">
<meta property="og:image" content="<?= e($share_image) ?>">
<meta property="og:image:secure_url" content="<?= e($share_image) ?>">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Intuit Billings — bookkeeping for small businesses">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($share_title) ?>">
<meta name="twitter:description" content="<?= e($share_desc) ?>">
<meta name="twitter:image" content="<?= e($share_image) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap">
<link rel="stylesheet" href="/assets/css/style.css?v=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<script>
  // Applied before paint so there is no flash of the wrong theme.
  try {
    var saved = localStorage.getItem('ib-theme');
    if (saved) document.documentElement.setAttribute('data-theme', saved);
  } catch (e) {}
</script>
<script type="application/ld+json">
<?= json_encode([
    '@context'    => 'https://schema.org',
    '@type'       => 'AccountingService',
    'name'        => $company['name'],
    'description' => $page_desc,
    'telephone'   => $company['phone'],
    'email'       => $company['email'],
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $company['address'],
        'addressLocality' => 'Chicago',
        'addressRegion'   => 'IL',
        'postalCode'      => '60645',
        'addressCountry'  => 'US',
    ],
    'openingHours' => 'Mo-Fr 08:00-18:00',
    'areaServed'   => 'United States',
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" id="siteHeader">
  <div class="shell header-inner">
    <a class="brand" href="/index.php" aria-label="<?= e($company['name']) ?> home">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <rect width="40" height="40" rx="10" fill="currentColor"/>
          <text x="20" y="27.5" text-anchor="middle" fill="var(--mark-ink)" font-family="Inter,system-ui,sans-serif" font-weight="800" font-size="17" letter-spacing="-0.5">IB</text>
        </svg>
      </span>
      <span class="brand-text">
        <strong>Intuit</strong>
        <span>Billings</span>
      </span>
    </a>

    <div class="header-tools">
      <button class="theme-toggle" id="themeToggle" type="button" aria-label="Switch colour theme">
        <?= icon('sun', 'icon icon-sun') ?><?= icon('moon', 'icon icon-moon') ?>
      </button>
      <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="primaryNav">
        <span class="nav-toggle-bars" aria-hidden="true"><span></span><span></span></span>
        <span class="sr-only">Menu</span>
      </button>
    </div>

    <nav class="primary-nav" id="primaryNav" aria-label="Primary">
      <ul>
        <li><a href="/services.php" <?= is_current('services') ? 'aria-current="page"' : '' ?>>Services</a></li>
        <li><a href="/pricing.php"  <?= is_current('pricing')  ? 'aria-current="page"' : '' ?>>Pricing</a></li>
        <li><a href="/about.php"    <?= is_current('about')    ? 'aria-current="page"' : '' ?>>About</a></li>
        <li><a href="/index.php#faq">FAQ</a></li>
      </ul>
      <div class="nav-actions">
        <a class="nav-pay" href="/pay.php" <?= is_current('pay') ? 'aria-current="page"' : '' ?>>
          <?= icon('receipt', 'icon icon-sm') ?> Payment information
        </a>
        <a class="btn btn-ghost btn-call" href="<?= e(tel_href($company['phone_e164'])) ?>">
          <?= icon('phone', 'icon icon-sm') ?>
          <span><?= e($company['phone']) ?></span>
        </a>
        <a class="btn btn-primary" href="/contact.php">Get a free quote</a>
      </div>
    </nav>
  </div>
</header>

<main id="main">
