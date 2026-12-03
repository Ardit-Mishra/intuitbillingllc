<div class="price-grid">
  <?php foreach (cfg('pricing') as $plan): ?>
    <div class="price-card reveal<?= $plan['featured'] ? ' featured' : '' ?>">
      <div>
        <div class="price-name"><?= e($plan['name']) ?></div>
        <p class="price-best"><?= $plan['best_for'] ?></p>
      </div>
      <div class="price-amount">
        <strong>$<?= number_format((int) $plan['price']) ?></strong>
        <span><?= e($plan['period']) ?></span>
      </div>
      <ul class="check-list">
        <?php foreach ($plan['features'] as $feature): ?>
          <li><?= icon('check') ?><span><?= $feature ?></span></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-ghost' ?> btn-block"
         href="/contact.php?plan=<?= urlencode($plan['name']) ?>">Get started</a>
      <p class="price-foot">Total for the stated service term. Every payment has a 30-day money-back guarantee from its payment date.</p>
    </div>
  <?php endforeach; ?>
</div>
