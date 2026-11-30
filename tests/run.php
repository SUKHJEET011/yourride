<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$checks = [
    'HTML output escaping' => h('<script>"x" &') === '&lt;script&gt;&quot;x&quot; &amp;',
    'Status labels' => format_status('new') === 'New' && format_status('confirmed') === 'Confirmed',
    'Session CSRF token size' => strlen(csrf_token()) === 64,
    'CSRF hidden field output' => str_contains(csrf_field(), 'name="_csrf"'),
    'Application URL building' => app_url('admin/login.php') === rtrim(site_config('url'), '/') . '/admin/login.php',
    'WhatsApp disabled without a verified number' => site_config('whatsapp') !== '' || whatsapp_url('Test enquiry') === '',
];

$failed = false;
foreach ($checks as $label => $passed) {
    fwrite($passed ? STDOUT : STDERR, ($passed ? 'PASS' : 'FAIL') . ' ' . $label . PHP_EOL);
    if (!$passed) $failed = true;
}
exit($failed ? 1 : 0);
