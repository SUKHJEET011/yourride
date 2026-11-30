</main>
<footer class="site-footer">
  <div class="container footer-main">
    <div class="footer-brand"><a class="brand brand-light" href="<?= h(app_url('index.php')) ?>"><span class="brand-mark">YR</span><span>Your<span>Ride</span><small>Taxi service</small></span></a><p>Taxi enquiries across Punjab, Delhi, Delhi Airport, Himachal, and destinations on request.</p></div>
    <div><h2>Explore</h2><a href="<?= h(app_url('services.php')) ?>">Taxi services</a><a href="<?= h(app_url('vehicles.php')) ?>">Vehicles</a><a href="<?= h(app_url('packages.php')) ?>">Tour packages</a><a href="<?= h(app_url('destinations.php')) ?>">Destinations</a></div>
    <div><h2>Get in touch</h2><?php if (site_config('phone')): ?><a href="<?= h(phone_href()) ?>">Call <?= h(site_config('phone')) ?></a><?php endif; ?><?php if (site_config('email')): ?><a href="mailto:<?= h(site_config('email')) ?>"><?= h(site_config('email')) ?></a><?php endif; ?><a href="<?= h(site_config('instagram')) ?>" target="_blank" rel="noopener noreferrer">Instagram @yourride.65 ↗</a><a href="<?= h(app_url('contact.php')) ?>">Contact YourRide</a></div>
    <div><h2>Information</h2><a href="<?= h(app_url('privacy.php')) ?>">Privacy policy</a><a href="<?= h(app_url('terms.php')) ?>">Terms and conditions</a><a href="<?= h(app_url('admin/login.php')) ?>">Admin sign in</a></div>
  </div>
  <div class="container footer-bottom"><span>© <?= date('Y') ?> YourRide taxi service</span><span>Punjab &middot; Delhi &middot; Delhi Airport &middot; Himachal</span></div>
</footer>
<?php if (site_config('phone') || site_config('whatsapp')): ?><div class="floating-contact" aria-label="Quick contact"><?php if (site_config('whatsapp')): ?><a class="float-whatsapp" href="<?= h(whatsapp_url('Hello YourRide, I would like to ask about a taxi booking.')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with YourRide on WhatsApp">WA</a><?php endif; ?><?php if (site_config('phone')): ?><a class="float-call" href="<?= h(phone_href()) ?>" aria-label="Call YourRide">Call</a><?php endif; ?></div><?php endif; ?>
<script src="<?= h(asset('js/site.js')) ?>" defer></script>
</body>
</html>
