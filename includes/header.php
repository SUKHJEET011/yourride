<?php
$pageTitle = $pageTitle ?? 'YourRide | Taxi service and travel bookings';
$pageDescription = $pageDescription ?? 'Taxi bookings across Punjab, Delhi, Delhi Airport, Himachal and destinations on request.';
$activePage = $activePage ?? '';
$canonicalPath = $canonicalPath ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= h($pageDescription) ?>">
  <meta name="theme-color" content="#f6f2ea">
  <link rel="canonical" href="<?= h(app_url($canonicalPath)) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= h($pageTitle) ?>">
  <meta property="og:description" content="<?= h($pageDescription) ?>">
  <meta property="og:url" content="<?= h(app_url($canonicalPath)) ?>">
  <meta property="og:image" content="<?= h(asset('pics/car1-optimized.webp')) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= h(asset('favicon.svg')) ?>">
  <link rel="sitemap" type="application/xml" href="<?= h(app_url('sitemap.php')) ?>">
  <link rel="preload" as="image" href="<?= h(asset('pics/car1-optimized.webp')) ?>">
  <link rel="stylesheet" href="<?= h(asset('css/site.css')) ?>">
  <title><?= h($pageTitle) ?></title>
  <?php if ($activePage === 'home' && site_config('url') !== ''): ?>
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'TaxiService',
      'name' => 'YourRide taxi service',
      'areaServed' => ['Punjab', 'Chandigarh', 'Mohali', 'Delhi', 'Delhi Airport', 'Himachal Pradesh'],
      'url' => app_url(),
      'telephone' => site_config('phone') ?: null,
      'email' => site_config('email') ?: null,
      'sameAs' => [site_config('instagram')],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PARTIAL_OUTPUT_ON_ERROR) ?>
  </script>
  <?php endif; ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<div class="scroll-progress" aria-hidden="true"><span></span></div>
<div class="topbar"><div class="container topbar-inner"><span>Taxi service and travel bookings</span><span>Punjab &middot; Delhi &middot; Delhi Airport &middot; Himachal</span></div></div>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="<?= h(app_url('index.php')) ?>" aria-label="YourRide home"><span class="brand-mark">YR</span><span>Your<span>Ride</span><small>Taxi service</small></span></a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span><span class="sr-only">Toggle navigation</span></button>
    <nav id="primary-nav" class="primary-nav" aria-label="Main navigation">
      <a class="<?= $activePage === 'home' ? 'is-active' : '' ?>" href="<?= h(app_url('index.php')) ?>">Home</a>
      <a class="<?= $activePage === 'services' ? 'is-active' : '' ?>" href="<?= h(app_url('services.php')) ?>">Services</a>
      <a class="<?= $activePage === 'vehicles' ? 'is-active' : '' ?>" href="<?= h(app_url('vehicles.php')) ?>">Vehicles</a>
      <a class="<?= $activePage === 'destinations' ? 'is-active' : '' ?>" href="<?= h(app_url('destinations.php')) ?>">Destinations</a>
      <a class="<?= $activePage === 'about' ? 'is-active' : '' ?>" href="<?= h(app_url('about.php')) ?>">About</a>
      <a class="nav-cta" href="<?= h(app_url('form.php')) ?>">Plan your ride <span aria-hidden="true">↗</span></a>
    </nav>
  </div>
</header>
<main id="main">
<?php foreach (take_flashes() as $notice): ?>
  <div class="container"><div class="notice notice-<?= h($notice['type']) ?>" role="status"><?= h($notice['message']) ?></div></div>
<?php endforeach; ?>
