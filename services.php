<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Taxi services | YourRide'; $pageDescription = 'Local and outstation taxi enquiries across Punjab, Delhi, Delhi Airport, and destinations on request.'; $activePage = 'services'; $canonicalPath = 'services.php';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">YourRide services</p><h1>Trips shaped around your plans.</h1><p class="hero-copy">Share your pickup, destination, dates, and group size. YourRide will follow up to discuss availability and a quote.</p></div></section>
<section class="section"><div class="container"><div class="service-grid">
  <article class="service-card"><span class="service-num">01</span><h3>Local taxi</h3><p>Request a local ride or city transfer in Punjab. Add an exact pickup and destination; availability is confirmed for each route.</p></article>
  <article class="service-card"><span class="service-num">02</span><h3>One-way outstation</h3><p>Plan a one-way trip between Punjab, Delhi, Delhi Airport, Himachal, or another destination. Send the exact route for an availability check.</p></article>
  <article class="service-card"><span class="service-num">03</span><h3>Round trip</h3><p>Include your travel and return dates so the team can review the complete route and provide a trip-specific quote.</p></article>
  <article class="service-card"><span class="service-num">04</span><h3>Delhi & airport transfers</h3><p>Ask about a ride to or from Delhi Airport, a Delhi address, or another city. Include your flight time when relevant.</p></article>
  <article class="service-card"><span class="service-num">05</span><h3>Punjab city-to-city</h3><p>Enquire about travel between places such as Amritsar, Ludhiana, Jalandhar, Patiala, Chandigarh, and Mohali. Route availability is confirmed individually.</p></article>
  <article class="service-card"><span class="service-num">06</span><h3>Any destination on request</h3><p>Tell us where you want to go, inside or outside the listed examples. YourRide will check the requested route and dates.</p></article>
</div></div></section>
<section class="cta-band"><div class="container cta-band-inner"><div><h2>Ready to talk through your route?</h2><p>Send a trip enquiry with the details you already know.</p></div><a class="button button-light" href="<?= h(app_url('form.php')) ?>">Plan a ride ↗</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
