<?php
declare(strict_types=1);

/**
 * Square Web Payments integration.
 *
 * The browser collects the card through Square's SDK and never sends card
 * numbers to this server — it returns a single-use token, and this file
 * exchanges that token for a payment using the Payments API.
 *
 * No Composer dependency: Square's REST API is called directly over cURL.
 */

require_once __DIR__ . '/../includes/functions.php';

/** @return array<string,mixed> */
function square_config(): array
{
    return (array) cfg('square');
}

/** True only when every credential the payment flow needs is present. */
function square_is_configured(): bool
{
    $square = square_config();
    foreach (['application_id', 'location_id', 'access_token'] as $key) {
        if (empty($square[$key]) || str_contains((string) $square[$key], 'REPLACE_ME')) {
            return false;
        }
    }
    return true;
}

function square_is_sandbox(): bool
{
    return (string) (square_config()['environment'] ?? 'sandbox') !== 'production';
}

/** API host for the configured environment. */
function square_api_base(): string
{
    return square_is_sandbox()
        ? 'https://connect.squareupsandbox.com'
        : 'https://connect.squareup.com';
}

/** The Web Payments SDK build that matches the environment. */
function square_sdk_url(): string
{
    return square_is_sandbox()
        ? 'https://sandbox.web.squarecdn.com/v1/square.js'
        : 'https://web.squarecdn.com/v1/square.js';
}

/**
 * Parse a user-entered amount into whole cents.
 * Accepts "1,250.50", "$1250.5", "1250". Returns null if it is not a number.
 */
function payment_parse_amount(string $input): ?int
{
    $normalized = preg_replace('/[^0-9.]/', '', $input);
    if ($normalized === '' || !is_numeric($normalized)) {
        return null;
    }
    return (int) round(((float) $normalized) * 100);
}

function payment_format_amount(int $cents): string
{
    return '$' . number_format($cents / 100, 2);
}

/**
 * Charge a card token.
 *
 * @param string $sourceId       Single-use token from the Web Payments SDK.
 * @param int    $amountCents    Amount to charge, in cents.
 * @param array  $meta           reference, note, email, idempotency_key.
 * @return array{ok: bool, payment?: array, error?: string, detail?: string}
 */
function square_create_payment(string $sourceId, int $amountCents, array $meta = []): array
{
    if (!square_is_configured()) {
        return ['ok' => false, 'error' => 'Online payments are not configured yet.'];
    }
    if (!function_exists('curl_init')) {
        return ['ok' => false, 'error' => 'This server cannot reach Square (cURL is not installed).'];
    }

    $square = square_config();

    $body = [
        'source_id'       => $sourceId,
        'idempotency_key' => (string) ($meta['idempotency_key'] ?? bin2hex(random_bytes(16))),
        'amount_money'    => [
            'amount'   => $amountCents,
            'currency' => (string) ($square['currency'] ?? 'USD'),
        ],
        'location_id'     => (string) $square['location_id'],
        'autocomplete'    => true,
    ];

    if (!empty($meta['reference'])) {
        // Square caps reference_id at 40 characters.
        $body['reference_id'] = mb_substr((string) $meta['reference'], 0, 40);
    }
    if (!empty($meta['note'])) {
        $body['note'] = mb_substr((string) $meta['note'], 0, 500);
    }
    if (!empty($meta['email']) && filter_var($meta['email'], FILTER_VALIDATE_EMAIL)) {
        $body['buyer_email_address'] = (string) $meta['email'];
    }

    $handle = curl_init(square_api_base() . '/v2/payments');
    curl_setopt_array($handle, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_SLASHES),
        CURLOPT_HTTPHEADER     => [
            'Square-Version: 2024-10-17',
            'Authorization: Bearer ' . $square['access_token'],
            'Content-Type: application/json',
        ],
    ]);

    $raw    = curl_exec($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
    $curlError = curl_error($handle);
    curl_close($handle);

    if ($raw === false) {
        error_log('[square] request failed: ' . $curlError);
        return ['ok' => false, 'error' => 'We could not reach the payment processor. Please try again.'];
    }

    $decoded = json_decode((string) $raw, true);
    if (!is_array($decoded)) {
        error_log('[square] unreadable response: ' . substr((string) $raw, 0, 500));
        return ['ok' => false, 'error' => 'We received an unexpected response from the payment processor.'];
    }

    if ($status >= 200 && $status < 300 && isset($decoded['payment'])) {
        return ['ok' => true, 'payment' => $decoded['payment']];
    }

    // Square returns a list of errors; show the cardholder-friendly one.
    $first = $decoded['errors'][0] ?? [];
    $code  = (string) ($first['code'] ?? 'UNKNOWN');
    error_log(sprintf('[square] payment failed (%d/%s): %s', $status, $code, (string) ($first['detail'] ?? '')));

    return [
        'ok'     => false,
        'error'  => square_friendly_error($code),
        'detail' => $code,
    ];
}

/** Map Square's error codes to something a cardholder can act on. */
function square_friendly_error(string $code): string
{
    $messages = [
        'CARD_DECLINED'              => 'Your card was declined. Please try another card or call your bank.',
        'CVV_FAILURE'                => 'The security code did not match. Please check the CVV and try again.',
        'ADDRESS_VERIFICATION_FAILURE' => 'The billing postcode did not match your card. Please check it and try again.',
        'INVALID_EXPIRATION'         => 'That expiry date is not valid. Please check it and try again.',
        'EXPIRATION_FAILURE'         => 'That card appears to be expired.',
        'INSUFFICIENT_FUNDS'         => 'The card was declined for insufficient funds.',
        'CARD_EXPIRED'               => 'That card has expired. Please use another card.',
        'GENERIC_DECLINE'            => 'Your card was declined. Please try another card.',
        'PAYMENT_LIMIT_EXCEEDED'     => 'This payment exceeds the limit on the card. Please try a smaller amount or another card.',
        'TEMPORARY_ERROR'            => 'The payment processor is temporarily unavailable. Please try again in a moment.',
    ];

    return $messages[$code] ?? 'We could not process that payment. No charge was made — please try again or call us.';
}

/** Append a payment record to storage/payments.csv. Card numbers are never stored. */
function square_log_payment(array $row): bool
{
    $dir = dirname(__DIR__) . '/storage';
    if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
        return false;
    }

    $file  = $dir . '/payments.csv';
    $isNew = !file_exists($file);

    $handle = @fopen($file, 'ab');
    if ($handle === false) {
        return false;
    }

    $columns = ['paid_at', 'status', 'payment_id', 'amount', 'currency', 'name',
                'email', 'reference', 'card_brand', 'last_4', 'receipt_url', 'environment'];

    if (flock($handle, LOCK_EX)) {
        if ($isNew) {
            fputcsv($handle, $columns);
        }
        $line = [];
        foreach ($columns as $column) {
            $line[] = $row[$column] ?? '';
        }
        fputcsv($handle, $line);
        fflush($handle);
        flock($handle, LOCK_UN);
    }
    fclose($handle);

    return true;
}

/** Flatten the bits of Square's payment object worth keeping. */
function square_payment_summary(array $payment): array
{
    $card = $payment['card_details']['card'] ?? [];

    return [
        'payment_id'  => (string) ($payment['id'] ?? ''),
        'status'      => (string) ($payment['status'] ?? ''),
        'amount'      => isset($payment['amount_money']['amount'])
                         ? number_format(((int) $payment['amount_money']['amount']) / 100, 2, '.', '')
                         : '',
        'currency'    => (string) ($payment['amount_money']['currency'] ?? 'USD'),
        'card_brand'  => (string) ($card['card_brand'] ?? ''),
        'last_4'      => (string) ($card['last_4'] ?? ''),
        'receipt_url' => (string) ($payment['receipt_url'] ?? ''),
        'reference'   => (string) ($payment['reference_id'] ?? ''),
    ];
}
