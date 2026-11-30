<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/vehicle_guides.php';

$vehicleId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$vehicle = null;
if ($vehicleId !== false && $vehicleId !== null) {
    $query = db()->prepare('SELECT * FROM vehicles WHERE id = :id AND is_available = 1 LIMIT 1');
    $query->execute(['id' => $vehicleId]);
    $vehicle = $query->fetch() ?: null;
}
if (!$vehicle) {
    http_response_code(404);
}

$pageTitle = $vehicle ? $vehicle['name'] . ' | YourRide vehicle details' : 'Vehicle not found | YourRide';
$pageDescription = $vehicle ? vehicle_travel_guide((string)$vehicle['category'])['summary'] : 'Browse YourRide vehicle categories and request a ride for your route.';
$activePage = 'vehicles';
$canonicalPath = $vehicle ? 'vehicle.php?id=' . (int)$vehicle['id'] : 'vehicles.php';
require __DIR__ . '/includes/header.php';
?>
<?php if (!$vehicle): ?>
  <section class="page-hero"><div class="container"><p class="eyebrow">Vehicle details</p><h1>That vehicle is unavailable.</h1><p class="hero-copy">It may have been removed from the current listings. Browse the available categories to find another option.</p><a class="button button-light" href="<?= h(app_url('vehicles.php')) ?>">Browse vehicles <span aria-hidden="true">&rarr;</span></a></div></section>
<?php else: $guide = vehicle_travel_guide((string)$vehicle['category']); $interiorSlug = strtolower((string)preg_replace('/[^a-z0-9]+/i', '-', trim((string)$vehicle['category']))); $interiorRelative = 'pics/interiors/' . trim($interiorSlug, '-') . '-interior.webp'; $interiorAbsolute = __DIR__ . '/assets/' . $interiorRelative; ?>
  <section class="vehicle-detail-hero">
    <div class="container">
      <a class="detail-back" href="<?= h(app_url('vehicles.php')) ?>"><span aria-hidden="true">&larr;</span> All vehicle categories</a>
      <div class="vehicle-detail-heading">
        <div><p class="eyebrow"><?= h($vehicle['category']) ?> category</p><h1><?= h($vehicle['name']) ?></h1><p class="hero-copy"><?= h($guide['summary']) ?></p>
          <div class="vehicle-detail-facts"><span><?= $vehicle['passenger_capacity'] ? h((string)$vehicle['passenger_capacity']) . ' passengers listed' : 'Passenger capacity confirmed with your enquiry' ?></span><span><?= h($vehicle['price_note'] ?: 'Quotation based on your route') ?></span></div>
          <div class="hero-actions"><a class="button button-light" href="<?= h(app_url('form.php?vehicle=' . rawurlencode($vehicle['name']))) ?>">Enquire about this ride <span aria-hidden="true">&rarr;</span></a><a class="button button-outline button-outline-light" href="#vehicle-gallery">View photos <span aria-hidden="true">&darr;</span></a></div>
        </div>
        <div class="vehicle-detail-seal"><span class="seal-line">YOURRIDE</span><strong>TRIP<br>PLANNING</strong><span class="seal-line">DETAILS THAT MATTER</span></div>
      </div>
    </div>
  </section>

  <section class="section vehicle-gallery-section" id="vehicle-gallery">
    <div class="container">
      <div class="section-head"><div><p class="section-kicker">Vehicle gallery</p><h2>A closer look at the category.</h2><p class="section-intro">Exterior photos are representative category examples. YourRide confirms the assigned make, model, trim, and cabin details with your enquiry.</p></div></div>
      <div class="vehicle-gallery">
        <?php if ($vehicle['image_path']): ?><figure class="vehicle-gallery-photo vehicle-gallery-exterior"><img src="<?= h(asset($vehicle['image_path'])) ?>" alt="Representative exterior photo for the <?= h($vehicle['category']) ?> vehicle category"><figcaption><strong>Exterior</strong><span>Representative image; assigned model may differ.</span></figcaption></figure><?php endif; ?>
        <?php if (is_file($interiorAbsolute)): ?><figure class="vehicle-gallery-photo"><img src="<?= h(asset($interiorRelative)) ?>" alt="Illustrative cabin photo for the <?= h($vehicle['category']) ?> category"><figcaption><strong>Cabin view</strong><span>Illustrative category image; assigned model may differ.</span></figcaption></figure><?php else: ?><div class="vehicle-interior-pending"><div class="interior-mark" aria-hidden="true"><span></span><span></span><i></i></div><div><span class="pending-kicker">CABIN VIEW</span><h3>Interior photos coming soon</h3><p>We are preparing category-matched interior imagery. Before you book, YourRide can confirm the actual cabin layout and available features for the assigned vehicle.</p></div><span class="pending-foot">MODEL AND TRIM CONFIRMED ON ENQUIRY</span></div><?php endif; ?>
      </div>
      <p class="image-disclaimer">Photos on this page are examples for the vehicle category. They do not promise a specific make, model, colour, or trim.</p>
    </div>
  </section>

  <section class="section section-warm">
    <div class="container detail-intro-grid">
      <div class="detail-prose"><p class="section-kicker">Is this a good fit?</p><h2><?= h($vehicle['category']) ?> travel, planned around your journey.</h2><p><?= h($guide['fit']) ?></p><p>When you enquire, YourRide can check the vehicle against your travel dates, pickup and drop-off points, group size, luggage, and any stops you need along the way.</p></div>
      <aside class="detail-side-note"><span class="side-note-number">01</span><h3>Start with your route</h3><p>Pickup city, destination, date, passenger count, and luggage help the team recommend an available option.</p><a class="text-link" href="<?= h(app_url('form.php?vehicle=' . rawurlencode($vehicle['name']))) ?>">Send a route enquiry <span aria-hidden="true">&rarr;</span></a></aside>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head"><div><p class="section-kicker">Why consider this category</p><h2>How it may work for your trip.</h2></div></div>
      <div class="vehicle-reasons-grid"><?php foreach ($guide['why'] as $index => $reason): ?><article class="vehicle-reason"><span class="reason-index">0<?= $index + 1 ?></span><h3><?= h($reason[0]) ?></h3><p><?= h($reason[1]) ?></p></article><?php endforeach; ?></div>
      <div class="vehicle-fit-lists">
        <article class="vehicle-fit-panel"><p class="section-kicker">Often considered for</p><h3>Trip types</h3><ul><?php foreach ($guide['best_for'] as $item): ?><li><?= h($item) ?></li><?php endforeach; ?></ul></article>
        <article class="vehicle-fit-panel vehicle-fit-panel-dark"><p class="section-kicker">Confirm before booking</p><h3>Details to check</h3><ul><?php foreach ($guide['confirm'] as $item): ?><li><?= h($item) ?></li><?php endforeach; ?></ul></article>
      </div>
    </div>
  </section>

  <?php if ($vehicle['specifications']): ?><section class="section section-warm"><div class="container"><div class="section-head"><div><p class="section-kicker">Listing information</p><h2>Details currently provided.</h2></div></div><div class="vehicle-listing-specs"><?= nl2br(h($vehicle['specifications'])) ?></div></div></section><?php endif; ?>

  <section class="cta-band"><div class="container cta-band-inner"><div><p class="section-kicker">Next step</p><h2>Check this ride for your route.</h2><p>Send your travel details with <?= h($vehicle['name']) ?> selected. Availability and the final quotation are confirmed with you.</p></div><a class="button button-light" href="<?= h(app_url('form.php?vehicle=' . rawurlencode($vehicle['name']))) ?>">Enquire about this ride <span aria-hidden="true">&rarr;</span></a></div></section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
