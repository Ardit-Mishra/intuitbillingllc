<section class="cta-band">
  <div class="shell cta-inner">
    <div>
      <h2><?= $cta_heading ?? 'Find out what your books are actually telling you.' ?></h2>
      <p><?= $cta_body ?? 'Book a free 30-minute review. We will look at your file together, tell you what is wrong with it, and quote a flat monthly fee — no obligation and no sales script.' ?></p>
      <div class="cta-actions mt-md">
        <a class="btn btn-primary btn-lg btn-arrow" href="/contact.php">
          Request a free quote <?= icon('arrow', 'icon icon-sm') ?>
        </a>
        <a class="btn btn-light btn-lg" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>">
          <?= icon('phone', 'icon icon-sm') ?> Call now
        </a>
      </div>
    </div>
    <div class="cta-phone">
      <span>Prefer to talk it through?</span>
      <a href="<?= e(tel_href(cfg('company.phone_e164'))) ?>"><?= e(cfg('company.phone')) ?></a>
      <span><?= e(cfg('company.hours')) ?></span>
    </div>
  </div>
</section>
