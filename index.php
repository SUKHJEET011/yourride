<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/vehicle_guides.php';
$pageTitle = 'YourRide | Taxi service across Punjab, Delhi and beyond';
$pageDescription = 'Plan local and outstation taxi travel across Punjab, Delhi, Delhi Airport and other destinations. Send YourRide your route to check availability.';
$activePage = 'home';
$vehicles = db()->query('SELECT * FROM vehicles WHERE is_available = 1 ORDER BY sort_order, id LIMIT 6')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-image" aria-hidden="true"></div>
  <div class="route-note" aria-hidden="true"><span class="route-label">PUNJAB</span><span class="route-track"><i></i></span><span class="route-label">YOUR ROUTE</span><span class="route-caption">DESTINATIONS</span></div>
  <div class="container hero-inner">
    <div>
      <p class="eyebrow">YourRide taxi service</p>
      <h1><?= nl2br(h(content_value('home_headline', 'Good journeys start right here.'))) ?></h1>
      <p class="hero-copy"><?= h(content_value('home_intro', 'Plan local travel, a Punjab city transfer, a Delhi or airport ride, or a trip farther away. Tell us where you’re going and we’ll follow up with the details.')) ?></p>
      <div class="hero-actions"><a class="button button-light" href="#quick-book">Plan your ride <span aria-hidden="true">↗</span></a><a class="button button-outline" href="<?= h(app_url('destinations.php')) ?>">Explore destinations</a></div>
      <div class="hero-note"><span class="note-dot"></span>Local, one-way and round-trip enquiries</div>
    </div>
    <div id="quick-book" class="booking-card">
      <h2>Where can we take you?</h2><p>Share a few trip details. We’ll get back to you about availability.</p>
      <form method="get" action="<?= h(app_url('form.php')) ?>">
        <div class="form-grid">
          <div class="field field-full"><label for="hero-pickup">Pickup location</label><input id="hero-pickup" name="pickup" placeholder="e.g. Chandigarh" required maxlength="190"></div>
          <div class="field field-full"><label for="hero-destination">Destination</label><input id="hero-destination" name="destination" placeholder="e.g. Delhi Airport" required maxlength="190"></div>
          <div class="field"><label for="hero-date">Travel date</label><input id="hero-date" type="date" name="travel_date" required></div>
          <div class="field"><label for="hero-passengers">Passengers</label><select id="hero-passengers" name="passengers" required><?php for ($i = 1; $i <= 16; $i++): ?><option value="<?= $i ?>"><?= $i ?><?= $i === 1 ? ' passenger' : ' passengers' ?></option><?php endfor; ?></select></div>
        </div>
        <button class="button" type="submit">Continue to booking <span aria-hidden="true">→</span></button>
        <p class="form-footnote">No payment is taken through this enquiry form.</p>
      </form>
    </div>
  </div>
</section>
<div class="trust-row"><div class="container" style="display:contents"><div class="trust-item"><span class="trust-icon">⌖</span><div><strong>Pickup where you need us</strong><span>Enter your city, address, or airport</span></div></div><div class="trust-item"><span class="trust-icon">↗</span><div><strong>One-way or round trip</strong><span>Choose the trip type that suits your plans</span></div></div><div class="trust-item"><span class="trust-icon">⌁</span><div><strong>Punjab, Delhi & beyond</strong><span>Share any destination for availability</span></div></div></div></div>
<section class="section section-steps"><div class="container"><div class="section-head"><div><p class="section-kicker">A smoother way to plan</p><h2>From “let’s go” to a confirmed ride.</h2><p class="section-intro">A clear three-step enquiry keeps the important trip details together.</p></div></div><ol class="steps-grid"><li><span class="step-index">01</span><h3>Share the route</h3><p>Choose your pickup, destination, dates, and trip type.</p></li><li><span class="step-index">02</span><h3>Pick your preference</h3><p>Tell us your passenger count and preferred vehicle category.</p></li><li><span class="step-index">03</span><h3>Confirm the details</h3><p>YourRide follows up to confirm availability and the quotation with you.</p></li></ol></div></section>
<section class="section"><div class="container"><div class="section-head"><div><p class="section-kicker">Choose your ride</p><h2>Travel that fits your plans.</h2><p class="section-intro">Browse the vehicle categories already listed by YourRide. Ask us to confirm availability and the right option for your group.</p></div><a class="text-link" href="<?= h(app_url('vehicles.php')) ?>">See all vehicles <span aria-hidden="true">→</span></a></div>
  <?php if ($vehicles): ?><div class="vehicle-grid"><?php foreach ($vehicles as $vehicle): $guide = vehicle_travel_guide((string)$vehicle['category']); ?>
    <article class="vehicle-card"><a class="vehicle-photo" href="<?= h(app_url('vehicle.php?id=' . (int)$vehicle['id'])) ?>" aria-label="View details for <?= h($vehicle['name']) ?>"><?php if ($vehicle['image_path']): ?><img src="<?= h(asset($vehicle['image_path'])) ?>" alt="Representative exterior photo for the <?= h($vehicle['category']) ?> category" loading="lazy"><?php endif; ?><span class="photo-note">Representative category image</span></a><div class="vehicle-copy"><span class="vehicle-badge"><?= h($vehicle['category']) ?></span><h3><?= h($vehicle['name']) ?></h3><p class="vehicle-card-summary"><?= h($guide['summary']) ?></p><div class="vehicle-meta"><span><?= $vehicle['passenger_capacity'] ? h((string)$vehicle['passenger_capacity']) . ' passengers listed' : 'Capacity confirmed on enquiry' ?></span><span><?= h($vehicle['price_note'] ?: 'Price on quotation') ?></span></div><div class="vehicle-actions"><a class="button button-outline" href="<?= h(app_url('vehicle.php?id=' . (int)$vehicle['id'])) ?>">Ask about this vehicle <span aria-hidden="true">&rarr;</span></a><a class="button" href="<?= h(app_url('form.php?vehicle=' . rawurlencode($vehicle['name']))) ?>">Enquire about this ride <span aria-hidden="true">&rarr;</span></a></div></div></article>
  <?php endforeach; ?></div><?php else: ?><div class="empty-state">Vehicle listings are being prepared. You can still <a class="text-link" href="<?= h(app_url('form.php')) ?>">send a booking enquiry</a>.</div><?php endif; ?></div></section>
<section class="split-feature"><div class="split-photo" role="img" aria-label="Vehicle available for group travel"></div><div class="split-copy"><p class="section-kicker">Outstation journeys</p><h2>City transfers and open-road journeys.</h2><p>Ask about a ride across Punjab, into Delhi, to Delhi Airport, or to another destination. Add your pickup and travel dates so YourRide can check the route.</p><a class="button" style="align-self:flex-start;margin-top:13px" href="<?= h(app_url('destinations.php')) ?>">Plan an outstation ride ↗</a></div></section>
<section class="section"><div class="container"><div class="section-head"><div><p class="section-kicker">Popular destinations</p><h2>Popular routes and places.</h2><p class="section-intro">Browse popular examples, or send us any route you have in mind. The team will confirm availability.’s service brief and send a route enquiry when you’re ready.</p></div><a class="text-link" href="<?= h(app_url('destinations.php')) ?>">All destinations ↗</a></div><div class="destination-grid">
<a class="destination-card" href="<?= h(app_url('destinations.php#punjab')) ?>"><img src="<?= h(asset('pics/tempo-optimized.webp')) ?>" alt="Vehicle for a Punjab city journey" loading="lazy"><div class="destination-copy"><h3>Punjab cities</h3><p>Amritsar, Ludhiana, Jalandhar &amp; more</p></div></a>
  <a class="destination-card" href="<?= h(app_url('destinations.php#delhi-airport')) ?>"><img src="<?= h(asset('pics/car2-optimized.webp')) ?>" alt="Car for a Delhi Airport transfer" loading="lazy"><div class="destination-copy"><h3>Delhi &amp; Delhi Airport</h3><p>Enquire about a city or airport transfer</p></div></a>
  <a class="destination-card" href="<?= h(app_url('form.php')) ?>"><img src="<?= h(asset('pics/hybrid-optimized.webp')) ?>" alt="YourRide vehicle ready for your chosen destination" loading="lazy"><div class="destination-copy"><h3>Somewhere else?</h3><p>Enter any destination to check availability</p></div></a>
</div></div></section>
<section class="cta-band"><div class="container cta-band-inner"><div><h2><?= h(content_value('home_cta_title', 'Have a route in mind?')) ?></h2><p><?= h(content_value('home_cta_copy', 'Tell us your dates and trip details. YourRide will follow up about the next steps.')) ?></p></div><a class="button button-light" href="<?= h(app_url('form.php')) ?>">Send a booking enquiry ↗</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
