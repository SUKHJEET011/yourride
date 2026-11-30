<?php
// Copy to config.local.php. Keep that file private and out of version control.
return [
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'white_cab',
        'username' => 'root',
        'password' => '', // XAMPP default, local use only. Set a strong DB user in production.
    ],
    'site' => [
        'url' => 'http://localhost/yourride',
        'phone' => '', // Add only after verifying the full business number.
        'whatsapp' => '', // International digits only, e.g. country code + number.
        'email' => '',
        'instagram' => 'https://www.instagram.com/yourride.65/',
        'timezone' => 'Asia/Kolkata',
    ],
    'security' => [
        // Replace with a random value of at least 32 characters before deployment.
        'app_key' => 'replace-this-local-key-before-deployment-please',
        'secure_cookies' => false,
    ],
    'notifications' => [
        // Owner email alerts use SMTP. Obtain these values from your mail provider.
        'email_to' => '', // Leave blank to use the verified site.email address above.
        'email_from' => '',
        'smtp' => [
            'host' => '',
            'port' => 587,
            'username' => '',
            'password' => '',
            'encryption' => 'tls', // 'tls' for STARTTLS, 'ssl' for implicit TLS.
        ],
        // WhatsApp owner alerts use Meta WhatsApp Cloud API and an approved utility template.
        'whatsapp' => [
            'api_version' => 'v27.0',
            'access_token' => '',
            'phone_number_id' => '',
            'recipient' => '', // International digits only, including country code.
            'template_name' => 'yourride_new_enquiry',
            'language' => 'en',
        ],
    ],
];
