<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Destinations | Punjab, Delhi and beyond | YourRide';
$pageDescription = 'Ask about taxi travel across Punjab, Delhi, Delhi Airport, Himachal and other destinations.';
$activePage = 'destinations';
$canonicalPath = 'destinations.php';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Routes to explore</p><h1>Punjab, Delhi and wherever you are headed.</h1><p class="hero-copy">Send any pickup and destination. Punjab cities, Delhi, Delhi Airport, and Himachal are examples; availability and fares are confirmed for each requested trip.</p></div></section>
<section class="section"><div class="container"><div class="destination-list">
  <article class="destination-detail" id="punjab"><p class="section-kicker">Punjab routes</p><h2>Amritsar, Ludhiana, Jalandhar &amp; more</h2><p>Ask about city-to-city travel between Punjab destinations such as Amritsar, Ludhiana, Jalandhar, Patiala, Chandigarh, and Mohali. The team confirms route availability for your date.</p><p style="margin-top:15px"><a class="text-link" href="<?= h(app_url('form.php?pickup=Chandigarh&destination=Amritsar')) ?>">Enquire about Punjab travel &#8599;</a></p></article>
  <article class="destination-detail" id="delhi-airport"><p class="section-kicker">Delhi transfers</p><h2>Delhi &amp; Delhi Airport (IGI)</h2><p>Enquire about a pickup or drop at Delhi Airport, a Delhi address, or a trip between Delhi and Punjab. Add your flight details to help plan your timing.</p><p style="margin-top:15px"><a class="text-link" href="<?= h(app_url('form.php?pickup=Chandigarh&destination=Delhi%20Airport')) ?>">Ask about Delhi Airport &#8599;</a></p></article>
  <article class="destination-detail" id="himachal"><p class="section-kicker">Himachal Pradesh</p><h2>Shimla, Manali &amp; beyond</h2><p>Share your pickup point, date, group size, and whether you need a one-way or return trip. YourRide will check availability and pricing.</p><p style="margin-top:15px"><a class="text-link" href="<?= h(app_url('form.php?pickup=Chandigarh&destination=Manali')) ?>">Enquire about Himachal &#8599;</a></p></article>
  <article class="destination-detail" id="anywhere"><p class="section-kicker">Your route</p><h2>Another destination?</h2><p>Enter any city, address, or airport in the enquiry form. The team will confirm if the route and dates can be served.</p><p style="margin-top:15px"><a class="text-link" href="<?= h(app_url('form.php')) ?>">Plan your route &#8599;</a></p></article>
</div></div></section>
<section class="cta-band"><div class="container cta-band-inner"><div><h2>Going somewhere else?</h2><p>Enter any pickup and destination. We will check if the route is available.</p></div><a class="button button-light" href="<?= h(app_url('form.php')) ?>">Send a route enquiry &#8599;</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
