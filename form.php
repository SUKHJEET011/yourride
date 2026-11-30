<?php
require_once __DIR__ . '/includes/bootstrap.php';
$errors = [];
$old = [
    'customer_name' => '', 'mobile' => '', 'email' => '', 'pickup_location' => trim((string)($_GET['pickup'] ?? '')),
    'destination' => trim((string)($_GET['destination'] ?? '')), 'travel_date' => trim((string)($_GET['travel_date'] ?? '')),
    'return_date' => '', 'passenger_count' => (string)($_GET['passengers'] ?? '1'), 'trip_type' => in_array($_GET['trip'] ?? '', ['local','one_way','round_trip','tour'], true) ? (string)$_GET['trip'] : 'one_way',
    'vehicle_preference' => trim((string)($_GET['vehicle'] ?? '')), 'requirements' => '',
];
$vehicles = db()->query('SELECT id, name, category FROM vehicles WHERE is_available = 1 ORDER BY sort_order, name')->fetchAll();
$reference = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach ($old as $field => $_) {
        if (isset($_POST[$field]) && is_string($_POST[$field])) {
            $old[$field] = trim($_POST[$field]);
        }
    }
    if (!empty($_POST['website'] ?? '')) {
        $errors[] = 'The enquiry could not be submitted. Please try again.';
    }
    $name = $old['customer_name'];
    $mobile = preg_replace('/[\s().-]+/', '', $old['mobile']);
    $email = $old['email'];
    $tripType = $old['trip_type'];
    $passengers = filter_var($old['passenger_count'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
    $travelDate = DateTime::createFromFormat('!Y-m-d', $old['travel_date']);
    $returnDate = $old['return_date'] !== '' ? DateTime::createFromFormat('!Y-m-d', $old['return_date']) : null;
    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $errors[] = 'Enter your name (2–120 characters).';
    if (!preg_match('/^\+?[0-9]{8,15}$/', $mobile)) $errors[] = 'Enter a valid mobile number with country code if needed.';
    if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190)) $errors[] = 'Enter a valid email address or leave it blank.';
    if ($old['pickup_location'] === '' || mb_strlen($old['pickup_location']) > 190) $errors[] = 'Enter a pickup location (up to 190 characters).';
    if ($old['destination'] === '' || mb_strlen($old['destination']) > 190) $errors[] = 'Enter a destination (up to 190 characters).';
    if (!$travelDate || $travelDate->format('Y-m-d') !== $old['travel_date'] || $travelDate < new DateTime('today')) $errors[] = 'Choose a valid travel date today or later.';
    if (!in_array($tripType, ['local', 'one_way', 'round_trip', 'tour'], true)) $errors[] = 'Choose a valid trip type.';
    if ($tripType === 'round_trip' && (!$returnDate || $returnDate->format('Y-m-d') !== $old['return_date'] || ($travelDate && $returnDate < $travelDate))) $errors[] = 'Choose a return date on or after your travel date.';
    if ($passengers === false) $errors[] = 'Passenger count must be between 1 and 50.';
    if (mb_strlen($old['requirements']) > 2000) $errors[] = 'Additional requirements must be 2,000 characters or fewer.';
    $vehicleId = null;
    if ($old['vehicle_preference'] !== '') {
        foreach ($vehicles as $vehicle) {
            if ($vehicle['name'] === $old['vehicle_preference']) $vehicleId = (int)$vehicle['id'];
        }
        if ($vehicleId === null) $errors[] = 'Choose a vehicle from the available list, or leave the preference blank.';
    }
    $old['mobile'] = $mobile;

    if (!$errors) {
        $pdo = db();
        $limit = $pdo->prepare('SELECT COUNT(*) FROM enquiries WHERE ip_hash = :ip_hash AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)');
        $limit->execute(['ip_hash' => request_ip_hash()]);
        if ((int)$limit->fetchColumn() >= 5) {
            $errors[] = 'We received several requests from this connection recently. Please try again later or use the contact page.';
        } else {
            $reference = 'YR-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $insert = $pdo->prepare('INSERT INTO enquiries (reference_code, customer_name, mobile, email, pickup_location, destination, travel_date, return_date, passenger_count, trip_type, vehicle_id, vehicle_preference, requirements, ip_hash) VALUES (:reference, :name, :mobile, :email, :pickup, :destination, :travel_date, :return_date, :passengers, :trip_type, :vehicle_id, :vehicle_preference, :requirements, :ip_hash)');
            try {
                $insert->execute([
                    'reference' => $reference, 'name' => $name, 'mobile' => $mobile, 'email' => $email !== '' ? $email : null,
                    'pickup' => $old['pickup_location'], 'destination' => $old['destination'], 'travel_date' => $old['travel_date'],
                    'return_date' => $tripType === 'round_trip' ? $old['return_date'] : null, 'passengers' => $passengers,
                    'trip_type' => $tripType, 'vehicle_id' => $vehicleId, 'vehicle_preference' => $old['vehicle_preference'] ?: null,
                    'requirements' => $old['requirements'] ?: null, 'ip_hash' => request_ip_hash(),
                ]);
                try {
                    send_enquiry_notifications($pdo, (int)$pdo->lastInsertId(), [
                        'reference_code' => $reference, 'customer_name' => $name, 'mobile' => $mobile,
                        'email' => $email, 'pickup_location' => $old['pickup_location'],
                        'destination' => $old['destination'], 'travel_date' => $old['travel_date'],
                        'return_date' => $tripType === 'round_trip' ? $old['return_date'] : null,
                        'passenger_count' => (string)$passengers, 'trip_type' => $tripType,
                        'vehicle_preference' => $old['vehicle_preference'], 'requirements' => $old['requirements'],
                    ]);
                } catch (Throwable $notificationException) {
                    error_log('[YourRide] Enquiry ' . $reference . ' was saved, but notification processing did not finish.');
                }
                flash('success', 'Your enquiry is with YourRide. Keep the reference below for your records.');
                redirect('form.php?submitted=' . rawurlencode($reference));
            } catch (Throwable $exception) {
                error_log('[YourRide] Enquiry insert failed: ' . $exception->getMessage());
                $errors[] = 'We could not save your enquiry right now. Please try again or use the contact page.';
            }
        }
    }
}

if (isset($_GET['submitted']) && preg_match('/^YR-[0-9]{8}-[A-F0-9]{8}$/', (string)$_GET['submitted'])) $reference = (string)$_GET['submitted'];
$pageTitle = 'Book a taxi | YourRide';
$pageDescription = 'Send YourRide a taxi enquiry for local or outstation travel in Punjab, Delhi, Delhi Airport, Himachal, or another destination.';
$activePage = 'booking';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Booking enquiry</p><h1>Let’s plan your ride.</h1><p class="hero-copy">Choose any pickup and destination. Ask about travel across Punjab, Delhi, Delhi Airport, Himachal, or elsewhere in India. YourRide will confirm availability and a quote; this form does not take payment or confirm a booking.</p></div></section>
<section class="content"><div class="container content-grid"><div class="contact-panel">
  <?php if ($reference): ?><h2>Enquiry received</h2><p>Your enquiry has been saved for the YourRide team to review.</p><div class="booking-reference" aria-label="Enquiry reference"><?= h($reference) ?></div><p>Keep this reference if you contact us about this trip. A submitted enquiry is not a confirmed booking.</p><a class="button" href="<?= h(app_url('index.php')) ?>">Back to home</a>
  <?php else: ?><h2>Trip details</h2><p>Fields marked * are required. We use your information only to respond to this trip enquiry.</p>
    <?php if ($errors): ?><ul class="error-list" role="alert"><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form method="post" action="<?= h(app_url('form.php')) ?>" novalidate>
      <?= csrf_field() ?><div class="honeypot" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
      <div class="form-grid">
        <div class="field"><label for="customer_name">Your name *</label><input id="customer_name" name="customer_name" required maxlength="120" autocomplete="name" value="<?= h($old['customer_name']) ?>"></div>
        <div class="field"><label for="mobile">Mobile number *</label><input id="mobile" name="mobile" type="tel" required maxlength="24" autocomplete="tel" value="<?= h($old['mobile']) ?>"></div>
        <div class="field field-full"><label for="email">Email (optional)</label><input id="email" name="email" type="email" maxlength="190" autocomplete="email" value="<?= h($old['email']) ?>"></div>
        <div class="field"><label for="pickup_location">Pickup location *</label><input id="pickup_location" name="pickup_location" required maxlength="190" placeholder="City, address, or airport" value="<?= h($old['pickup_location']) ?>"></div>
        <div class="field"><label for="destination">Destination *</label><input id="destination" name="destination" required maxlength="190" placeholder="Any destination you have in mind" value="<?= h($old['destination']) ?>"></div>
        <div class="field"><label for="travel_date">Travel date *</label><input id="travel_date" name="travel_date" type="date" required value="<?= h($old['travel_date']) ?>"></div>
        <div class="field" data-return-wrap hidden><label for="return_date">Return date *</label><input id="return_date" name="return_date" type="date" value="<?= h($old['return_date']) ?>"></div>
        <div class="field"><label for="passenger_count">Passengers *</label><input id="passenger_count" name="passenger_count" type="number" min="1" max="50" required value="<?= h($old['passenger_count']) ?>"></div>
        <div class="field"><label for="trip_type">Trip type *</label><select id="trip_type" name="trip_type" data-trip-type required><option value="local" <?= $old['trip_type'] === 'local' ? 'selected' : '' ?>>Local</option><option value="one_way" <?= $old['trip_type'] === 'one_way' ? 'selected' : '' ?>>One way</option><option value="round_trip" <?= $old['trip_type'] === 'round_trip' ? 'selected' : '' ?>>Round trip</option><option value="tour" <?= $old['trip_type'] === 'tour' ? 'selected' : '' ?>>Tour / package enquiry</option></select></div>
        <div class="field field-full"><label for="vehicle_preference">Vehicle preference (optional)</label><select id="vehicle_preference" name="vehicle_preference"><option value="">No preference</option><?php foreach ($vehicles as $vehicle): ?><option value="<?= h($vehicle['name']) ?>" <?= $old['vehicle_preference'] === $vehicle['name'] ? 'selected' : '' ?>><?= h($vehicle['name']) ?> · <?= h($vehicle['category']) ?></option><?php endforeach; ?></select></div>
        <div class="field field-full"><label for="requirements">Additional requirements (optional)</label><textarea id="requirements" name="requirements" maxlength="2000" placeholder="Anything else that will help us understand your trip?"><?= h($old['requirements']) ?></textarea></div>
      </div>
      <button class="button" type="submit" style="margin-top:17px">Send booking enquiry ↗</button>
    </form>
  <?php endif; ?>
</div><aside class="contact-panel"><h2>Need to ask first?</h2><p>Call or message YourRide if the trip is urgent, or if you want to discuss a route before sending details.</p><?php if (site_config('phone')): ?><p><a class="text-link" href="<?= h(phone_href()) ?>">Call <?= h(site_config('phone')) ?> ↗</a></p><?php endif; ?><?php if (site_config('whatsapp')): ?><p><a class="text-link" href="<?= h(whatsapp_url('Hello YourRide, I have a question about a trip.')) ?>" target="_blank" rel="noopener noreferrer">Message on WhatsApp ↗</a></p><?php endif; ?><?php if (!business_contact_available()): ?><p>Call and WhatsApp details will appear here after the verified business number is added to the local configuration.</p><?php endif; ?><p class="form-footnote" style="text-align:left">An enquiry reference confirms receipt only. YourRide will confirm availability, price, and booking separately.</p></aside></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
