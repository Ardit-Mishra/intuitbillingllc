<?php
require_once __DIR__ . '/lib/lead.php';

$errors    = [];
$form_fail = null;

/* --- Handle the submission (POST to this same page, then redirect) ------ */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['_token'] ?? null)) {
        $form_fail = 'Your session expired before the form was sent. Please try again.';
    } elseif (lead_is_spam($_POST)) {
        // Say nothing useful to a bot; a real person retrying will pass.
        $form_fail = 'We could not verify this submission. Please try again, or call us directly.';
    } else {
        [$clean, $errors] = lead_validate($_POST);

        if (!$errors) {
            $lead   = lead_record($clean);
            $logged = lead_log($lead);
            $mailed = lead_notify($lead);

            if (!$logged && !$mailed) {
                // Nothing was stored anywhere — do not pretend it was received.
                $form_fail = 'We could not deliver your message. Please call us at '
                           . cfg('company.phone') . ' or email '
                           . cfg('company.email') . ' and we will pick it up right away.';
            } else {
                flash_set('lead_name', $clean['name']);
                flash_set('lead_mailed', $mailed);
                old_clear();
                header('Location: /thanks.php', true, 303);
                exit;
            }
        }
    }

    // Keep what they typed so the form can be re-rendered with their input.
    $_SESSION['_old'] = array_intersect_key($_POST, array_flip([
        'name', 'business', 'email', 'phone', 'service', 'volume', 'status', 'message', 'plan',
    ]));
}

/* Pre-select a plan when arriving from a pricing card. */
$plans         = array_column(cfg('pricing'), 'name');
$selected_plan = isset($_GET['plan']) && in_array($_GET['plan'], $plans, true) ? $_GET['plan'] : '';
if ($selected_plan === '') {
    $selected_plan = $_SESSION['_old']['plan'] ?? '';
    $selected_plan = in_array($selected_plan, $plans, true) ? $selected_plan : '';
}

$page_title = 'Contact — Intuit Billings';
$page_desc  = 'Request a free 30-minute bookkeeping review, or call Intuit Billings directly. We reply to every inquiry within one business day.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="shell">
    <span class="eyebrow">Contact</span>
    <h1>Let's look at your books together</h1>
    <p>
      Call during business hours and you will reach a bookkeeper, not a queue. Or send the
      form and we will reply within one business day with a quote or a question.
    </p>
  </div>
</section>

<section class="section-tight">
  <div class="shell contact-layout">

    <div class="card form-card">
      <h2 style="font-size:1.5rem;margin-bottom:.5rem">Request a free quote</h2>
      <p style="color:var(--muted);font-size:.95rem;margin-bottom:1.75rem">
        Takes about a minute. Everything except your name, email and message is optional —
        it just helps us quote accurately.
      </p>

      <?php if ($form_fail): ?>
        <div class="alert alert-err" role="alert">
          <?= icon('receipt', 'icon icon-sm') ?>
          <div>
            <strong>Your message was not sent</strong>
            <?= e($form_fail) ?>
          </div>
        </div>
      <?php elseif ($errors): ?>
        <div class="alert alert-err" role="alert">
          <?= icon('receipt', 'icon icon-sm') ?>
          <div>
            <strong>Please check <?= count($errors) === 1 ? 'one field' : count($errors) . ' fields' ?></strong>
            The details are marked below.
          </div>
        </div>
      <?php endif; ?>

      <form id="contactForm" name="contact" method="post" action="/thanks.html" data-netlify="true" netlify-honeypot="website_url">
        <?php if ($selected_plan !== ''): ?>
          <input type="hidden" name="plan" value="<?= e($selected_plan) ?>">
        <?php endif; ?>

        <!-- Spam trap: hidden from people, tempting to bots. -->
        <div class="honeypot" aria-hidden="true">
          <label for="website_url">Website</label>
          <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-grid">
          <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
            <label for="name">Your name <span class="req" aria-hidden="true">*</span></label>
            <input type="text" id="name" name="name" value="<?= old('name') ?>"
                   autocomplete="name" required>
            <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
          </div>

          <div class="field<?= isset($errors['business']) ? ' has-error' : '' ?>">
            <label for="business">Business name</label>
            <input type="text" id="business" name="business" value="<?= old('business') ?>"
                   autocomplete="organization">
            <?php if (isset($errors['business'])): ?><p class="field-error"><?= e($errors['business']) ?></p><?php endif; ?>
          </div>

          <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
            <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
            <input type="email" id="email" name="email" value="<?= old('email') ?>"
                   autocomplete="email" inputmode="email" required>
            <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
          </div>

          <div class="field<?= isset($errors['phone']) ? ' has-error' : '' ?>">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?= old('phone') ?>"
                   autocomplete="tel" inputmode="tel" placeholder="(415) 555-0142">
            <?php if (isset($errors['phone'])): ?><p class="field-error"><?= e($errors['phone']) ?></p><?php endif; ?>
          </div>

          <div class="field field-full<?= isset($errors['service']) ? ' has-error' : '' ?>">
            <label for="service">What do you need help with?</label>
            <div class="select-wrap">
              <select id="service" name="service">
                <option value="">Select a service…</option>
                <?php foreach (lead_service_options() as $option): ?>
                  <option value="<?= e($option) ?>"<?= old('service') === e($option) ? ' selected' : '' ?>>
                    <?= e($option) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php if (isset($errors['service'])): ?><p class="field-error"><?= e($errors['service']) ?></p><?php endif; ?>
          </div>

          <div class="field<?= isset($errors['volume']) ? ' has-error' : '' ?>">
            <label for="volume">Monthly transaction volume</label>
            <div class="select-wrap">
              <select id="volume" name="volume">
                <option value="">Select…</option>
                <?php foreach (lead_volume_options() as $option): ?>
                  <option value="<?= e($option) ?>"<?= old('volume') === e($option) ? ' selected' : '' ?>>
                    <?= e($option) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php if (isset($errors['volume'])): ?><p class="field-error"><?= e($errors['volume']) ?></p><?php endif; ?>
          </div>

          <div class="field<?= isset($errors['status']) ? ' has-error' : '' ?>">
            <label for="status">How current are your books?</label>
            <div class="select-wrap">
              <select id="status" name="status">
                <option value="">Select…</option>
                <?php foreach (lead_status_options() as $option): ?>
                  <option value="<?= e($option) ?>"<?= old('status') === e($option) ? ' selected' : '' ?>>
                    <?= e($option) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php if (isset($errors['status'])): ?><p class="field-error"><?= e($errors['status']) ?></p><?php endif; ?>
          </div>

          <div class="field field-full<?= isset($errors['message']) ? ' has-error' : '' ?>">
            <label for="message">Tell us about your business <span class="req" aria-hidden="true">*</span></label>
            <textarea id="message" name="message" required
              placeholder="What you do, what software you use, and what is going wrong with the books right now."><?= old('message') ?></textarea>
            <?php if (isset($errors['message'])): ?>
              <p class="field-error"><?= e($errors['message']) ?></p>
            <?php else: ?>
              <p class="hint">The more detail you give, the more accurate the quote.</p>
            <?php endif; ?>
          </div>

          <div class="field field-full<?= isset($errors['consent']) ? ' has-error' : '' ?>">
            <label class="form-consent" for="consent">
              <input type="checkbox" id="consent" name="consent" value="yes" required
                     <?= isset($_SESSION['_old']) && isset($_POST['consent']) ? 'checked' : '' ?>>
              <span>
                I agree that Intuit Billings may contact me about this inquiry. We never sell
                or share your details, and we do not add you to a mailing list.
              </span>
            </label>
            <?php if (isset($errors['consent'])): ?><p class="field-error"><?= e($errors['consent']) ?></p><?php endif; ?>
          </div>

          <div class="field field-full">
            <button type="submit" class="btn btn-primary btn-lg btn-block">Send request</button>
            <p class="hint center" style="margin-top:.5rem">
              <?= e(cfg('company.response')) ?>
            </p>
          </div>
        </div>
      </form>
      <?php old_clear(); ?>
    </div>

    <div style="display:grid;gap:1.25rem">
      <aside class="call-panel">
        <div>
          <h2>Rather just call?</h2>
          <p>That is usually faster. Thirty minutes on the phone and we can tell you what your books need.</p>
        </div>

        <a class="call-big" href="<?= e(tel_href(cfg('company.phone_e164'))) ?>">
          <?= icon('phone', 'icon') ?><?= e(cfg('company.phone')) ?>
        </a>

        <ul class="call-meta">
          <li><?= icon('clock', 'icon icon-sm') ?><span><?= e(cfg('company.hours')) ?></span></li>
          <li><?= icon('mail', 'icon icon-sm') ?><a href="mailto:<?= e(cfg('company.email')) ?>"><?= e(cfg('company.email')) ?></a></li>
          <li><?= icon('pin', 'icon icon-sm') ?><span><?= e(cfg('company.address')) ?><br><?= e(cfg('company.city')) ?></span></li>
        </ul>
      </aside>

      <div class="card">
        <h3 style="font-size:1.1rem;margin-bottom:1rem">What happens next</h3>
        <ol class="next-steps">
          <li><b>1</b><span>We reply within one business day to book a 30-minute call.</span></li>
          <li><b>2</b><span>On the call we review your current file and find what is broken.</span></li>
          <li><b>3</b><span>You get a written scope, delivery schedule and total price before you pay.</span></li>
          <li><b>4</b><span>If you say yes, onboarding takes about a week.</span></li>
        </ol>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
