<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Tours and trip plans | YourRide';
$pageDescription = 'Plan a route or tour across Punjab, Delhi, Delhi Airport, Himachal, or another destination with YourRide.';
$activePage = 'destinations';
$canonicalPath = 'packages.php';
$packages = db()->query('SELECT * FROM tour_packages WHERE is_published = 1 ORDER BY sort_order, id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Tours and trip plans</p><h1>A plan built around your places.</h1><p class="hero-copy">Share your dates, route, and stops. Tour details, vehicle availability, and pricing are confirmed for each enquiry.</p></div></section>
<section class="section"><div class="container"><?php if ($packages): ?><div class="service-grid"><?php foreach ($packages as $package): ?><article class="service-card"><?php if ($package['image_path']): ?><img src="<?= h(asset($package['image_path'])) ?>" alt="<?= h($package['title']) ?>" loading="lazy" style="width:100%;height:170px;object-fit:cover;border-radius:10px;margin-bottom:18px"><?php endif; ?><span class="service-num"><?= h($package['destination']) ?></span><h3><?= h($package['title']) ?></h3><p><?= nl2br(h($package['description'] ?? '')) ?></p><?php if ($package['duration']): ?><p style="margin-top:10px"><strong>Duration:</strong> <?= h($package['duration']) ?></p><?php endif; ?><p style="margin-top:9px;color:#50627a;font-weight:600"><?= h($package['price_note'] ?: 'Ask YourRide for a quotation') ?></p><a class="text-link" href="<?= h(app_url('form.php?trip=tour&destination=' . rawurlencode($package['destination']))) ?>">Ask about this trip &#8599;</a></article><?php endforeach; ?></div><?php else: ?><div class="empty-state">Trip plans are arranged by enquiry. Tell us your dates, group size, and the places you hope to visit, and ask for a plan.</div><?php endif; ?></div></section>
<section class="cta-band"><div class="container cta-band-inner"><div><h2>Have a route or itinerary in mind?</h2><p>We can check a city transfer, airport ride, or multi-stop trip.</p></div><a class="button button-light" href="<?= h(app_url('form.php?trip=tour')) ?>">Request a trip quote &#8599;</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
