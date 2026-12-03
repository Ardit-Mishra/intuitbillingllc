<?php
declare(strict_types=1);

/**
 * Lead intake: validation, CSV backup and notification email.
 * Used by contact.php. Nothing here trusts $_POST directly.
 */

require_once __DIR__ . '/../includes/functions.php';

/** Options offered in the form's select fields. Values are validated against these. */
function lead_service_options(): array
{
    $options = ['Not sure yet — need advice'];
    foreach (cfg('services') as $service) {
        $options[] = html_entity_decode($service['title'], ENT_QUOTES, 'UTF-8');
    }
    return $options;
}

function lead_volume_options(): array
{
    return [
        'Under 100 transactions / month',
        '100 – 300 transactions / month',
        '300 – 700 transactions / month',
        '700+ transactions / month',
        'I honestly do not know',
    ];
}

function lead_status_options(): array
{
    return [
        'Current — just need someone to take over',
        '1 – 3 months behind',
        '3 – 12 months behind',
        'Over a year behind',
        'Starting a new business, nothing recorded yet',
    ];
}

/**
 * Validate a submitted inquiry.
 *
 * @return array{0: array<string,string>, 1: array<string,string>} [clean, errors]
 */
function lead_validate(array $input): array
{
    $clean = [];
    $errors = [];

    $get = static function (string $key) use ($input): string {
        $value = $input[$key] ?? '';
        if (!is_string($value)) {
            return '';
        }
        // Strip control characters and collapse whitespace runs.
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);
        return trim((string) $value);
    };

    // Name
    $clean['name'] = $get('name');
    if (mb_strlen($clean['name']) < 2) {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($clean['name']) > 120) {
        $errors['name'] = 'That name is too long.';
    }

    // Business (optional)
    $clean['business'] = $get('business');
    if (mb_strlen($clean['business']) > 160) {
        $errors['business'] = 'That business name is too long.';
    }

    // Email
    $clean['email'] = $get('email');
    if ($clean['email'] === '') {
        $errors['email'] = 'We need an email address to reply to.';
    } elseif (!filter_var($clean['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'That does not look like a valid email address.';
    } elseif (mb_strlen($clean['email']) > 190) {
        $errors['email'] = 'That email address is too long.';
    }

    // Phone (optional, but must look like a US number if given)
    $clean['phone'] = $get('phone');
    if ($clean['phone'] !== '') {
        $digits = preg_replace('/\D/', '', $clean['phone']);
        if (strlen((string) $digits) < 10 || strlen((string) $digits) > 15) {
            $errors['phone'] = 'Enter a 10-digit phone number, or leave this blank.';
        }
    }

    // Selects — must match an offered option
    $selects = [
        'service' => lead_service_options(),
        'volume'  => lead_volume_options(),
        'status'  => lead_status_options(),
    ];
    foreach ($selects as $field => $allowed) {
        $value = $get($field);
        if ($value === '') {
            $clean[$field] = '';
            continue;
        }
        $clean[$field] = in_array($value, $allowed, true) ? $value : '';
        if ($clean[$field] === '') {
            $errors[$field] = 'Please choose one of the listed options.';
        }
    }

    // Message
    $clean['message'] = $get('message');
    if (mb_strlen($clean['message']) < 10) {
        $errors['message'] = 'Tell us a little about your business — 10 characters or more.';
    } elseif (mb_strlen($clean['message']) > 4000) {
        $errors['message'] = 'Please keep this under 4,000 characters.';
    }

    // Consent
    $clean['consent'] = isset($input['consent']) ? 'yes' : '';
    if ($clean['consent'] !== 'yes') {
        $errors['consent'] = 'Please confirm we may contact you about your inquiry.';
    }

    // Plan, if they arrived from a pricing card
    $plans = array_column(cfg('pricing'), 'name');
    $plan = $get('plan');
    $clean['plan'] = in_array($plan, $plans, true) ? $plan : '';

    return [$clean, $errors];
}

/** True when the submission looks automated. */
function lead_is_spam(array $input): bool
{
    // Honeypot field: real users never see it, bots fill it in.
    if (!empty($input['website_url'])) {
        return true;
    }

    // Submitted faster than a person could type the form.
    $minimum = (int) cfg('form.min_seconds');
    $started = isset($input['started_at']) ? (int) $input['started_at'] : 0;
    if ($minimum > 0 && $started > 0 && (time() - $started) < $minimum) {
        return true;
    }

    // Obvious link-spam in the message body.
    $message = (string) ($input['message'] ?? '');
    if (preg_match_all('#https?://#i', $message) > 3) {
        return true;
    }

    return false;
}

/** Append the inquiry to storage/leads.csv. Returns false if it could not be written. */
function lead_log(array $lead): bool
{
    if (!cfg('form.log_to_csv')) {
        return true;
    }

    $dir = dirname(__DIR__) . '/storage';
    if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
        return false;
    }

    $file = $dir . '/leads.csv';
    $isNew = !file_exists($file);

    $handle = @fopen($file, 'ab');
    if ($handle === false) {
        return false;
    }

    $columns = ['received_at', 'name', 'business', 'email', 'phone', 'service',
                'volume', 'status', 'plan', 'message', 'ip', 'user_agent'];

    if (flock($handle, LOCK_EX)) {
        if ($isNew) {
            fputcsv($handle, $columns);
        }
        $row = [];
        foreach ($columns as $column) {
            $row[] = $lead[$column] ?? '';
        }
        fputcsv($handle, $row);
        fflush($handle);
        flock($handle, LOCK_UN);
    }
    fclose($handle);

    return true;
}

/** Email the inquiry to the business. Returns false when mail() fails or is off. */
function lead_notify(array $lead): bool
{
    if (!cfg('form.use_mail')) {
        return false;
    }

    $to = (string) cfg('form.to');
    $company = (string) cfg('company.name');

    $subject = sprintf(
        'New inquiry: %s%s',
        $lead['name'],
        $lead['business'] !== '' ? ' (' . $lead['business'] . ')' : ''
    );

    $lines = [
        'New website inquiry for ' . $company,
        str_repeat('-', 52),
        'Received:    ' . $lead['received_at'],
        'Name:        ' . $lead['name'],
        'Business:    ' . ($lead['business'] ?: '—'),
        'Email:       ' . $lead['email'],
        'Phone:       ' . ($lead['phone'] ?: '—'),
        'Service:     ' . ($lead['service'] ?: '—'),
        'Volume:      ' . ($lead['volume'] ?: '—'),
        'Books:       ' . ($lead['status'] ?: '—'),
        'Plan viewed: ' . ($lead['plan'] ?: '—'),
        '',
        'Message:',
        $lead['message'],
        '',
        str_repeat('-', 52),
        'IP: ' . $lead['ip'],
        'UA: ' . $lead['user_agent'],
    ];

    $body = implode("\r\n", $lines);

    // Never put user input in a header unvalidated; $lead['email'] passed
    // FILTER_VALIDATE_EMAIL, so it is safe as a Reply-To value.
    $headers = [
        'From: ' . $company . ' Website <no-reply@' . lead_mail_domain() . '>',
        'Reply-To: ' . $lead['email'],
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion(),
    ];

    return @mail($to, $subject, $body, implode("\r\n", $headers));
}

/** Host to use in the From address, without any port. */
function lead_mail_domain(): string
{
    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
    $host = preg_replace('/:\d+$/', '', $host);
    $host = preg_replace('/[^a-z0-9.\-]/i', '', (string) $host);
    return $host !== '' ? strtolower($host) : 'localhost';
}

/** Build the record that gets logged and emailed. */
function lead_record(array $clean): array
{
    return $clean + [
        'received_at' => date('Y-m-d H:i:s T'),
        'ip'          => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
        'user_agent'  => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250),
    ];
}
