<section class="section section-sand" id="faq">
  <div class="shell">
    <div class="section-head">
      <span class="eyebrow">Questions</span>
      <h2>Answers before you call</h2>
      <p>If your question is not here, ask it on the phone — we would rather tell you we are not the right fit than sell you a plan you do not need.</p>
    </div>

    <div class="faq-list">
      <?php foreach (cfg('faqs') as $index => $faq): ?>
        <details class="faq-item reveal"<?= $index === 0 ? ' open' : '' ?>>
          <summary>
            <span><?= e($faq['q']) ?></span>
            <?= icon('plus', 'icon icon-sm') ?>
          </summary>
          <div class="faq-body"><p><?= e($faq['a']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
