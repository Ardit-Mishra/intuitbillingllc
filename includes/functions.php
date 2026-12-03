<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Load the config file in a scope of its own.
 *
 * An included file shares the scope of whatever includes it, so loading the
 * config directly inside cfg() let config.php's own variables overwrite
 * cfg()'s parameters. This keeps that blast radius to one throwaway function.
 */
function cfg_load(): array
{
    $__loaded = require __DIR__ . '/config.php';
    return is_array($__loaded) ? $__loaded : [];
}

/** Load (once) and return the site config array. */
function cfg(?string $key = null)
{
    static $config = null;
    if ($config === null) {
        $config = cfg_load();
    }
    if ($key === null) {
        return $config;
    }
    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return null;
        }
        $value = $value[$segment];
    }
    return $value;
}

/** Escape for HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Current script name, e.g. "services" — used for nav highlighting. */
function current_page(): string
{
    return pathinfo($_SERVER['SCRIPT_NAME'] ?? 'index.php', PATHINFO_FILENAME);
}

function is_current(string $page): bool
{
    return current_page() === $page;
}

/** One CSRF token per session, verified on form POST. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

/** Flash messages survive exactly one redirect. */
function flash_set(string $key, $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

function flash_get(string $key, $default = null)
{
    if (!isset($_SESSION['_flash'][$key])) {
        return $default;
    }
    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $value;
}

/** Keep submitted values in the inputs when validation fails. */
function old(string $field, string $default = ''): string
{
    $old = $_SESSION['_old'] ?? [];
    return e($old[$field] ?? $default);
}

function old_clear(): void
{
    unset($_SESSION['_old']);
}

/** Format a stored phone number for a tel: href. */
function tel_href(string $number): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $number);
}

/**
 * Inline SVG icons. Kept in PHP so there is no sprite request and the
 * icons inherit currentColor.
 */
function icon(string $name, string $class = 'icon'): string
{
    $paths = [
        'ledger'  => '<path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v16.5a1 1 0 0 1-1 1H6.5A2.5 2.5 0 0 1 4 18V4.5Z"/><path d="M4 18a2.5 2.5 0 0 1 2.5-2.5H20"/><path d="M9 7h7M9 11h4"/>',
        'broom'   => '<path d="M14 3l7 7"/><path d="M11.5 6.5 17 12l-5.5 2.5"/><path d="M9.5 12.5 4 18c-1 1-1 2.5 0 3.5s2.5 1 3.5 0l5.5-5.5"/><path d="m5 15 4 4"/>',
        'chart'   => '<path d="M4 20V4"/><path d="M4 20h16"/><rect x="7" y="12" width="3" height="5" rx=".5"/><rect x="12" y="8" width="3" height="9" rx=".5"/><rect x="17" y="5" width="3" height="12" rx=".5"/>',
        'people'  => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.5a3 3 0 0 1 0 5.8"/><path d="M17.5 14.2A5.5 5.5 0 0 1 21 19.4"/>',
        'receipt' => '<path d="M6 2h12v19l-3-1.8-3 1.8-3-1.8L6 21V2Z"/><path d="M9.5 7h5M9.5 11h5M9.5 15h3"/>',
        'shield'  => '<path d="M12 2.5 20 5.6v5.9c0 4.7-3.2 8.4-8 9.9-4.8-1.5-8-5.2-8-9.9V5.6L12 2.5Z"/><path d="m8.8 12.1 2.2 2.2 4.2-4.4"/>',
        'check'   => '<path d="m4.5 12.5 4.5 4.5L19.5 6.5"/>',
        'phone'   => '<path d="M6.3 3h3l1.6 4-2.1 1.4a11 11 0 0 0 5.3 5.3L15.6 11l4.4 1.6v3A2.4 2.4 0 0 1 17.4 18C10 17.4 4.6 12 4 4.6A2.4 2.4 0 0 1 6.3 3Z"/>',
        'mail'    => '<rect x="2.5" y="4.5" width="19" height="15" rx="2"/><path d="m3 6 9 6.5L21 6"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3.2 2"/>',
        'pin'     => '<path d="M12 21s7-5.3 7-11a7 7 0 1 0-14 0c0 5.7 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
        'arrow'   => '<path d="M5 12h13"/><path d="m12.5 5.5 6.5 6.5-6.5 6.5"/>',
        'quote'   => '<path d="M9 7H6a3 3 0 0 0 0 6h1v4H4"/><path d="M19 7h-3a3 3 0 0 0 0 6h1v4h-3"/>',
        'plus'    => '<path d="M12 5.5v13M5.5 12h13"/>',
        'sun'     => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M19.1 4.9l-1.8 1.8M6.7 17.3l-1.8 1.8"/>',
        'moon'    => '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z"/>',
    ];

    $body = $paths[$name] ?? '';

    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
         . 'stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" '
         . 'focusable="false">' . $body . '</svg>';
}
