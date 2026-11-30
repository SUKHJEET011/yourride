<?php
declare(strict_types=1);

// Use with PHP's built-in server for local previews. Apache uses .htaccess.
$requestPath = rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));

$blockedPath = preg_match('~(?:^|/)\.git(?:/|$)~i', $requestPath)
    || preg_match('~^/(?:private|migrations|scripts|tests|docs)(?:/|$)~i', $requestPath)
    || preg_match('~^/(?:\.env(?:\..*)?|README\.md|DEVELOPMENT_PLAN\.md|composer\.(?:json|lock)|package\.json)$~i', $requestPath);

if ($blockedPath) {
    http_response_code(404);
    exit;
}

return false;
