</main>

<footer class="site-footer block-ink">
  <div class="shell">
    <div class="footer-grid">

      <div class="footer-brand">
        <a class="brand brand-footer" href="/index.php">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none" aria-hidden="true">
              <rect width="40" height="40" rx="10" fill="currentColor"/>
              <text x="20" y="27.5" text-anchor="middle" fill="var(--mark-ink)" font-family="Inter,system-ui,sans-serif" font-weight="800" font-size="17" letter-spacing="-0.5">IB</text>
            </svg>
          </span>
          <span class="brand-text"><strong>Intuit</strong><span>Billings</span></span>
        </a>

        <p class="footer-blurb"><?= e(cfg('company.tagline')) ?> Bookkeeping for US small businesses.</p>

        <?php if (cfg('credentials')): ?>
          <ul class="footer-creds">
            <?php foreach (cfg('credentials') as $cred): ?>
              <li><?= e($cred) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if (cfg('social')): ?>
          <ul class="footer-social">
            <?php foreach (cfg('social') as $label => $url): ?>
              <li><a href="<?= e($url) ?>"><?= e($label) ?></a></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <nav class="footer-col" aria-label="Services">
        <h2>Services</h2>
        <ul>
          <?php foreach (cfg('services') as $service): ?>
            <li><a href="/services.php#<?= e($service['slug']) ?>"><?= $service['title'] ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <nav class="footer-col" aria-label="Company">
        <h2>Company</h2>
        <ul>
          <li><a href="/about.php">About</a></li>
          <li><a href="/pricing.php">Pricing</a></li>
          <li><a href="/index.php#how">How it works</a></li>
          <li><a href="/index.php#faq">FAQ</a></li>
          <li><a href="/contact.php">Contact</a></li>
          <li><a href="/pay.php">Payment information</a></li>
        </ul>
      </nav>

      <div class="footer-col footer-contact">
        <h2>Get in touch</h2>
        <ul>
          <li>
            <?= icon('phone', 'icon icon-sm') ?>
            <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a>
          </li>
          <li>
            <?= icon('mail', 'icon icon-sm') ?>
            <a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a>
          </li>
          <li>
            <?= icon('clock', 'icon icon-sm') ?>
            <span><?= e(cfg('company.hours')) ?></span>
          </li>
          <li>
            <?= icon('pin', 'icon icon-sm') ?>
            <address>
              <?= e(cfg('legal.entity')) ?><br>
              <?= e(cfg('company.address')) ?><br>
              <?= e(cfg('company.city')) ?>
            </address>
          </li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-bottom-main">
        <p class="footer-copy">&copy; <?= date('Y') ?> <?= e(cfg('legal.entity')) ?>. All rights reserved.</p>
        <p class="footer-disclaimer">
          Intuit Billings is a bookkeeping practice and does not provide income tax preparation,
          audit or legal services. All prices in USD.
        </p>
      </div>

      <nav class="footer-legal" aria-label="Legal">
        <a href="/terms.php">Terms of Service</a>
        <a href="/privacy.php">Privacy Policy</a>
        <a href="/refunds.php">Refunds &amp; Cancellation</a>
        <a href="/billing.php">Billing &amp; Payment</a>
        <a href="/delivery.php">Service Delivery</a>
      </nav>
    </div>
  </div>
</footer>

<a class="call-fab" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>" aria-label="Call <?= e(cfg('company.name')) ?>">
  <?= icon('phone', 'icon') ?><span>Call now</span>
</a>

<script src="/assets/js/main.js?v=1" defer></script>
</body>
</html>
