<?php
declare(strict_types=1);

/** Send owner alerts after an enquiry is safely stored. Delivery errors never discard the enquiry. */
function send_enquiry_notifications(PDO $pdo, int $enquiryId, array $enquiry): void
{
    send_enquiry_notification($pdo, $enquiryId, $enquiry, 'email');
    send_enquiry_notification($pdo, $enquiryId, $enquiry, 'whatsapp');
}

function retry_enquiry_notification(PDO $pdo, int $enquiryId, array $enquiry, string $channel): void
{
    if (!in_array($channel, ['email', 'whatsapp'], true)) {
        throw new RuntimeException('notification_channel_invalid');
    }
    $statement = $pdo->prepare('SELECT status FROM notification_deliveries WHERE enquiry_id = :id AND channel = :channel');
    $statement->execute(['id' => $enquiryId, 'channel' => $channel]);
    $currentStatus = $statement->fetchColumn();
    if ($currentStatus === 'sent') {
        throw new RuntimeException('notification_already_sent');
    }
    send_enquiry_notification($pdo, $enquiryId, $enquiry, $channel);
}

function send_enquiry_notification(PDO $pdo, int $enquiryId, array $enquiry, string $channel): void
{
    $settings = notification_config();
    if ($channel === 'email') {
        $summary = implode("\n", [
            'New YourRide enquiry: ' . (string)$enquiry['reference_code'],
            'Customer: ' . (string)$enquiry['customer_name'],
            'Mobile: ' . (string)$enquiry['mobile'],
            'Email: ' . ((string)($enquiry['email'] ?? '') ?: 'Not provided'),
            'Route: ' . (string)$enquiry['pickup_location'] . ' to ' . (string)$enquiry['destination'],
            'Travel date: ' . (string)$enquiry['travel_date'],
            'Return date: ' . ((string)($enquiry['return_date'] ?? '') ?: 'Not provided'),
            'Passengers: ' . (string)$enquiry['passenger_count'],
            'Trip type: ' . str_replace('_', ' ', (string)$enquiry['trip_type']),
            'Vehicle: ' . ((string)($enquiry['vehicle_preference'] ?? '') ?: 'No preference'),
            'Requirements: ' . ((string)($enquiry['requirements'] ?? '') ?: 'None'),
        ]);
        $email = $settings;
        $configured = trim((string)($email['email_to'] ?? '')) !== ''
            && is_array($email['smtp'] ?? null)
            && trim((string)($email['smtp']['host'] ?? '')) !== ''
            && (trim((string)($email['email_from'] ?? '')) !== '' || trim((string)($email['smtp']['username'] ?? '')) !== '');
        record_notification($pdo, $enquiryId, 'email', $configured, static function () use ($email, $summary): ?string {
            send_owner_email($email, $summary);
            return null;
        });
        return;
    }

    if ($channel === 'whatsapp') {
        $whatsapp = $settings['whatsapp'] ?? [];
        $configured = is_array($whatsapp)
            && trim((string)($whatsapp['access_token'] ?? '')) !== ''
            && trim((string)($whatsapp['phone_number_id'] ?? '')) !== ''
            && trim((string)($whatsapp['recipient'] ?? '')) !== ''
            && trim((string)($whatsapp['template_name'] ?? '')) !== '';
        $summary = implode("\n", [
            'Enquiry ' . (string)$enquiry['reference_code'],
            (string)$enquiry['customer_name'] . ' / ' . (string)$enquiry['mobile'],
            (string)$enquiry['pickup_location'] . ' to ' . (string)$enquiry['destination'],
            'Date: ' . (string)$enquiry['travel_date'] . ' / ' . (string)$enquiry['passenger_count'] . ' passenger(s)',
            'Open the YourRide admin area for all trip details.',
        ]);
        record_notification($pdo, $enquiryId, 'whatsapp', $configured, static function () use ($whatsapp, $summary): ?string {
            return send_owner_whatsapp($whatsapp, $summary);
        });
        return;
    }

    throw new RuntimeException('notification_channel_invalid');
}

function record_notification(PDO $pdo, int $enquiryId, string $channel, bool $configured, callable $send): void
{
    $status = 'not_configured';
    $providerMessageId = null;
    $errorCode = null;

    if ($configured) {
        try {
            $providerMessageId = $send();
            $status = 'sent';
        } catch (Throwable $exception) {
            $status = 'failed';
            $errorCode = preg_replace('/[^a-zA-Z0-9_.-]/', '', $exception->getMessage()) ?: 'delivery_failed';
            error_log('[YourRide] Notification failed for enquiry ' . $enquiryId . ' (' . $channel . '): ' . $errorCode);
        }
    }

    try {
        $statement = $pdo->prepare(
            'INSERT INTO notification_deliveries (enquiry_id, channel, status, provider_message_id, error_code) '
            . 'VALUES (:enquiry_id, :channel, :status, :provider_message_id, :error_code) '
            . 'ON DUPLICATE KEY UPDATE status = VALUES(status), provider_message_id = VALUES(provider_message_id), '
            . 'error_code = VALUES(error_code), attempted_at = CURRENT_TIMESTAMP'
        );
        $statement->execute([
            'enquiry_id' => $enquiryId,
            'channel' => $channel,
            'status' => $status,
            'provider_message_id' => $providerMessageId,
            'error_code' => $errorCode,
        ]);
    } catch (Throwable $exception) {
        error_log('[YourRide] Notification status could not be recorded for enquiry ' . $enquiryId . ' (' . $channel . ').');
    }
}

function send_owner_email(array $settings, string $body): void
{
    $smtp = $settings['smtp'] ?? [];
    if (!is_array($smtp)) {
        throw new RuntimeException('smtp_configuration_invalid');
    }
    $host = trim((string)($smtp['host'] ?? ''));
    $port = (int)($smtp['port'] ?? 587);
    $username = trim((string)($smtp['username'] ?? ''));
    $password = (string)($smtp['password'] ?? '');
    $encryption = strtolower(trim((string)($smtp['encryption'] ?? 'tls')));
    $to = trim((string)($settings['email_to'] ?? ''));
    $from = trim((string)($settings['email_from'] ?? ''));
    if ($from === '') {
        $from = $username;
    }

    if ($host === '' || $port < 1 || $port > 65535 || !in_array($encryption, ['tls', 'ssl'], true)
        || !filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL)
        || (($username === '') !== ($password === ''))) {
        throw new RuntimeException('smtp_configuration_invalid');
    }

    $context = stream_context_create(['ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => $host,
        'SNI_enabled' => true,
    ]]);
    $target = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $socket = @stream_socket_client($target, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
    if (!is_resource($socket)) {
        throw new RuntimeException('smtp_connection_failed');
    }
    stream_set_timeout($socket, 15);

    try {
        smtp_expect($socket, [220]);
        smtp_command($socket, 'EHLO yourride.local', [250]);
        if ($encryption === 'tls') {
            smtp_command($socket, 'STARTTLS', [220]);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('smtp_tls_failed');
            }
            smtp_command($socket, 'EHLO yourride.local', [250]);
        }
        if ($username !== '') {
            smtp_command($socket, 'AUTH LOGIN', [334]);
            smtp_command($socket, base64_encode($username), [334]);
            smtp_command($socket, base64_encode($password), [235]);
        }
        smtp_command($socket, 'MAIL FROM:<' . $from . '>', [250]);
        smtp_command($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
        smtp_command($socket, 'DATA', [354]);

        $subject = 'YourRide enquiry received';
        $message = 'From: YourRide <' . $from . ">\r\n"
            . 'To: <' . $to . ">\r\n"
            . 'Subject: =?UTF-8?B?' . base64_encode($subject) . "?=\r\n"
            . 'Date: ' . date(DATE_RFC2822) . "\r\n"
            . "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($body), 76, "\r\n");
        $message = preg_replace('/(?m)^\./', '..', $message) ?? $message;
        if (fwrite($socket, rtrim($message, "\r\n") . "\r\n.\r\n") === false) {
            throw new RuntimeException('smtp_message_write_failed');
        }
        smtp_expect($socket, [250]);
        smtp_command($socket, 'QUIT', [221]);
    } finally {
        fclose($socket);
    }
}

function smtp_command($socket, string $command, array $expectedCodes): void
{
    if (fwrite($socket, $command . "\r\n") === false) {
        throw new RuntimeException('smtp_write_failed');
    }
    smtp_expect($socket, $expectedCodes);
}

function smtp_expect($socket, array $expectedCodes): void
{
    $response = '';
    $code = 0;
    for ($lineCount = 0; $lineCount < 50; $lineCount++) {
        $line = fgets($socket, 8192);
        if ($line === false) {
            throw new RuntimeException('smtp_response_missing');
        }
        $response = trim($line);
        if (preg_match('/^(\d{3})([ -])/', $response, $matches) !== 1) {
            throw new RuntimeException('smtp_response_invalid');
        }
        $code = (int)$matches[1];
        if ($matches[2] === ' ') {
            break;
        }
    }
    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException('smtp_rejected_' . $code);
    }
}

function send_owner_whatsapp(array $settings, string $summary): ?string
{
    $version = trim((string)($settings['api_version'] ?? 'v27.0'));
    $phoneNumberId = trim((string)($settings['phone_number_id'] ?? ''));
    $recipient = preg_replace('/\D+/', '', (string)($settings['recipient'] ?? ''));
    $template = trim((string)($settings['template_name'] ?? ''));
    $language = trim((string)($settings['language'] ?? 'en'));
    $token = trim((string)($settings['access_token'] ?? ''));
    if (!preg_match('/^v[0-9]+\.[0-9]+$/', $version) || !preg_match('/^[0-9]+$/', $phoneNumberId)
        || !preg_match('/^[0-9]{8,15}$/', $recipient) || !preg_match('/^[a-z0-9_]{1,512}$/', $template)
        || !preg_match('/^[a-z]{2}(?:_[A-Z]{2})?$/', $language) || $token === '') {
        throw new RuntimeException('whatsapp_configuration_invalid');
    }

    $payload = [
        'messaging_product' => 'whatsapp',
        'to' => $recipient,
        'type' => 'template',
        'template' => [
            'name' => $template,
            'language' => ['code' => $language],
            'components' => [[
                'type' => 'body',
                'parameters' => [['type' => 'text', 'text' => $summary]],
            ]],
        ],
    ];
    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Authorization: Bearer " . $token . "\r\nContent-Type: application/json\r\n",
            'content' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'timeout' => 15,
            'ignore_errors' => true,
        ],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $url = 'https://graph.facebook.com/' . $version . '/' . $phoneNumberId . '/messages';
    $responseBody = @file_get_contents($url, false, $context);
    $statusCode = 0;
    foreach ($http_response_header ?? [] as $header) {
        if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $matches) === 1) {
            $statusCode = (int)$matches[1];
        }
    }
    $response = is_string($responseBody) ? json_decode($responseBody, true) : null;
    if ($statusCode < 200 || $statusCode >= 300 || !is_array($response)) {
        $providerCode = (string)($response['error']['code'] ?? '');
        $safeCode = preg_match('/^[0-9]{1,12}$/', $providerCode) ? $providerCode : (string)$statusCode;
        throw new RuntimeException('whatsapp_rejected_' . ($safeCode ?: 'transport'));
    }
    return isset($response['messages'][0]['id']) ? (string)$response['messages'][0]['id'] : null;
}
