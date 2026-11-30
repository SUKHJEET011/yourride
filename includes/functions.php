<?php
declare(strict_types=1);

function h(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
}

function require_valid_csrf(): void
{
    $provided = (string)($_POST['_csrf'] ?? '');
    $known = (string)($_SESSION['_csrf'] ?? '');
    if ($known === '' || !hash_equals($known, $provided)) {
        http_response_code(419);
        exit('Your session expired. Please go back, reload the page, and try again.');
    }
}

function redirect(string $path): never
{
    header('Location: ' . app_url($path), true, 303);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $flashes = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $flashes;
}

function is_admin(): bool
{
    return isset($_SESSION['admin_id'], $_SESSION['admin_name']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('admin/login.php');
    }
}

function format_status(string $status): string
{
    return ucfirst(strtolower($status));
}

function format_notification_status(?string $status): string
{
    return match ($status) {
        'sent' => 'Sent',
        'failed' => 'Failed',
        'not_configured' => 'Not configured',
        default => 'Pending',
    };
}

function notification_status_class(?string $status): string
{
    return match ($status) {
        'sent' => 'status-success',
        'failed' => 'status-failed',
        'not_configured' => 'status-muted',
        default => 'status-pending',
    };
}

function whatsapp_url(string $message): string
{
    $number = preg_replace('/\D+/', '', site_config('whatsapp'));
    return $number === '' ? '' : 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
}

function phone_href(): string
{
    return 'tel:' . preg_replace('/[^+\d]/', '', site_config('phone'));
}

function business_contact_available(): bool
{
    return site_config('phone') !== '' || site_config('whatsapp') !== '' || site_config('email') !== '';
}

function asset(string $path): string
{
    return app_url('assets/' . ltrim($path, '/'));
}

function request_ip_hash(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    return hash_hmac('sha256', $ip, app_key());
}

function content_value(string $key, string $default): string
{
    static $content = null;
    if ($content === null) {
        try {
            $content = [];
            foreach (db()->query('SELECT content_key, content_value FROM site_content')->fetchAll() as $row) {
                $content[$row['content_key']] = $row['content_value'];
            }
        } catch (Throwable $exception) {
            // If a database migration is pending, public pages can still use safe defaults.
            $content = [];
        }
    }
    return isset($content[$key]) && trim((string)$content[$key]) !== '' ? (string)$content[$key] : $default;
}

function notification_config(): array
{
    global $config;
    $settings = is_array($config['notifications'] ?? null) ? $config['notifications'] : [];
    if (trim((string)($settings['email_to'] ?? '')) === '') {
        $settings['email_to'] = trim((string)($config['site']['email'] ?? ''));
    }
    return $settings;
}
