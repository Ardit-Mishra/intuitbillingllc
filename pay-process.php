<?php
declare(strict_types=1);

/**
 * Handles the card payment POST from pay.php.
 * Validates everything server-side, charges through Square, then redirects.
 */

require_once __DIR__ . '/lib/square.php';

/** Send the payer back to the form with their errors. */
function pay_reject(array $errors, ?string $message = null): never
{
    flash_set('pay_errors', $errors);
    if ($message !== null) {
        flash_set('pay_fail', $message);
    }
    header('Location: /pay.php', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: /pay.php', true, 303);
    exit;
}

if (!csrf_verify($_POST['_token'] ?? null)) {
    pay_reject([], 'Your session expired before the payment was sent. Nothing was charged — please try again.');
}

if (!square_is_configured()) {
    pay_reject([], 'Card payments are not available right now. Please call us to pay.');
}

$errors = [];

// --- Amount ------------------------------------------------------------
$amountCents = payment_parse_amount((string) ($_POST['amount'] ?? ''));
$min = ((int) cfg('square.min_amount')) * 100;
$max = ((int) cfg('square.max_amount')) * 100;

if ($amountCents === null || $amountCents <= 0) {
    $errors['amount'] = 'Enter the amount you want to pay.';
} elseif ($amountCents < $min) {
    $errors['amount'] = 'The smallest payment we can take online is ' . payment_format_amount($min) . '.';
} elseif ($amountCents > $max) {
    $errors['amount'] = 'That is above our online limit of ' . payment_format_amount($max) . '. Please call us.';
}

// --- Payer details -----------------------------------------------------
$name = trim((string) ($_POST['name'] ?? ''));
if (mb_strlen($name) < 2) {
    $errors['name'] = 'Please enter the name on the account.';
} elseif (mb_strlen($name) > 120) {
    $errors['name'] = 'That name is too long.';
}

$email = trim((string) ($_POST['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'We need a valid email address to send the receipt to.';
}

if (($_POST['terms'] ?? '') !== 'yes') {
    $errors['terms'] = 'Please confirm you authorise the charge and accept the policies.';
}

$reference = trim((string) ($_POST['reference'] ?? ''));
if ($reference !== '' && !preg_match('/^[A-Za-z0-9\-\s]{1,40}$/', $reference)) {
    $errors['reference'] = 'Invoice numbers can contain letters, numbers and hyphens only.';
}

// --- Card token --------------------------------------------------------
$sourceId = trim((string) ($_POST['source_id'] ?? ''));
if ($sourceId === '') {
    pay_reject($errors, 'Your card details were not submitted. Nothing was charged — please re-enter the card and try again.');
}

if ($errors) {
    pay_reject($errors, 'Please check the highlighted fields. Nothing was charged.');
}

// Reuse the key issued with the form so a double submit cannot double-charge.
$idempotencyKey = (string) ($_POST['idempotency_key'] ?? '');
if ($idempotencyKey === '' || $idempotencyKey !== ($_SESSION['pay_idempotency'] ?? '')) {
    $idempotencyKey = bin2hex(random_bytes(16));
}

$result = square_create_payment($sourceId, (int) $amountCents, [
    'idempotency_key' => $idempotencyKey,
    'reference'       => $reference,
    'email'           => $email,
    'note'            => $reference !== ''
        ? 'Invoice ' . $reference . ' — ' . $name
        : 'Website payment — ' . $name,
]);

if (!$result['ok']) {
    pay_reject([], (string) $result['error']);
}

$summary = square_payment_summary((array) $result['payment']);

square_log_payment($summary + [
    'paid_at'     => date('Y-m-d H:i:s T'),
    'name'        => $name,
    'email'       => $email,
    'environment' => square_is_sandbox() ? 'sandbox' : 'production',
]);

// Done — clear the key so a refresh cannot replay this charge.
unset($_SESSION['pay_idempotency']);

flash_set('receipt', $summary + ['name' => $name, 'email' => $email]);
header('Location: /receipt.php', true, 303);
exit;
