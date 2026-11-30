<?php
require_once __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$pages = ['index.php', 'about.php', 'services.php', 'vehicles.php', 'destinations.php', 'packages.php', 'contact.php', 'privacy.php', 'terms.php'];
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($pages as $page) {
    echo '<url><loc>' . htmlspecialchars(app_url($page), ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>';
}
echo '</urlset>';
