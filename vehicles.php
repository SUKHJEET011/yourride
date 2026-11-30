<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/vehicle_guides.php';
$pageTitle = 'Vehicles | YourRide taxi service';
$pageDescription = 'Compare YourRide vehicle categories for local trips, airport transfers, groups, and outstation routes.';
$activePage = 'vehicles';
$canonicalPath = 'vehicles.php';
$vehicles = db()->query('SELECT * FROM vehicles WHERE is_available = 1 ORDER BY sort_order, category, name')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Vehicle categories</p><h1>Find a ride that fits your plans.</h1><p class="hero-copy">Compare what each category may suit. YourRide confirms the exact model, passenger and luggage space, availability, and quotation when you enquire.</p></div></section>
<section class="section"><div class="container">
  <?php if ($vehicles): ?>
    <div class="vehicle-grid">
      <?php foreach ($vehicles as $vehicle): $guide = vehicle_travel_guide((string)$vehicle['category']); ?>
        <article class="vehicle-card">
          <a class="vehicle-photo" href="<?= h(app_url('vehicle.php?id=' . (int)$vehicle['id'])) ?>" aria-label="View details for <?= h($vehicle['name']) ?>">
            <?php if ($vehicle['image_path']): ?><img src="<?= h(asset($vehicle['image_path'])) ?>" alt="Representative exterior photo for the <?= h($vehicle['category']) ?> category" loading="lazy"><?php endif; ?>
            <span class="photo-note">Representative category image</span>
          </a>
          <div class="vehicle-copy">
            <span class="vehicle-badge"><?= h($vehicle['category']) ?></span>
            <h2><?= h($vehicle['name']) ?></h2>
            <p class="vehicle-card-summary"><?= h($guide['summary']) ?></p>
            <div class="vehicle-meta"><span><?= $vehicle['passenger_capacity'] ? h((string)$vehicle['passenger_capacity']) . ' passengers listed' : 'Capacity confirmed on enquiry' ?></span><span><?= h($vehicle['price_note'] ?: 'Price on quotation') ?></span></div>
            <?php if ($vehicle['specifications']): ?><p class="vehicle-specifications"><?= nl2br(h($vehicle['specifications'])) ?></p><?php endif; ?>
            <div class="vehicle-actions">
              <a class="button button-outline" href="<?= h(app_url('vehicle.php?id=' . (int)$vehicle['id'])) ?>">Ask about this vehicle <span aria-hidden="true">&rarr;</span></a>
              <a class="button" href="<?= h(app_url('form.php?vehicle=' . rawurlencode($vehicle['name']))) ?>">Enquire about this ride <span aria-hidden="true">&rarr;</span></a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">No vehicles are currently listed. Please contact YourRide to ask about availability.</div>
  <?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
