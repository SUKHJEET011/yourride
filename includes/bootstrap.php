<?php
declare(strict_types=1);

$localConfigPath = dirname(__DIR__) . '/private/config.local.php';
if (!is_file($localConfigPath)) {
    http_response_code(503);
    exit('YourRide needs local configuration. Follow the setup guide in README.md.');
}

$config = require $localConfigPath;
date_default_timezone_set($config['site']['timezone'] ?? 'Asia/Kolkata');

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; font-src 'self'; script-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'");

$secureCookie = (bool)($config['security']['secure_cookies'] ?? false);
if (session_status() !== PHP_SESSION_ACTIVE) {
    $sessionPath = dirname(__DIR__) . '/private/sessions';
    if (!is_dir($sessionPath) && !@mkdir($sessionPath, 0700, true) && !is_dir($sessionPath)) {
        http_response_code(503);
        exit('YourRide cannot start a secure session. Check the private/sessions folder permissions.');
    }
    if (!is_writable($sessionPath)) {
        http_response_code(503);
        exit('YourRide cannot start a secure session. Check the private/sessions folder permissions.');
    }
    session_save_path($sessionPath);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('yourride_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/notifications.php';

function db(): PDO
{
    global $config;
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $db = $config['database'];
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $db['host'], $db['port'] ?? 3306, $db['name']);
    try {
        $pdo = new PDO($dsn, $db['username'], $db['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $exception) {
        error_log('[YourRide] Database connection failed: ' . $exception->getMessage());
        http_response_code(503);
        exit('The booking service is temporarily unavailable. Please call us to enquire.');
    }
}

function site_config(string $key): string
{
    global $config;
    return trim((string)($config['site'][$key] ?? ''));
}

function app_url(string $path = ''): string
{
    global $config;
    $base = rtrim((string)($config['site']['url'] ?? ''), '/');
    return $base . ($path === '' ? '' : '/' . ltrim($path, '/'));
}

function app_key(): string
{
    global $config;
    return (string)($config['security']['app_key'] ?? '');
}
