<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('Enquiry not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $action = (string)($_POST['action'] ?? 'update_status');
    if ($action === 'retry_notification') {
        $channel = (string)($_POST['channel'] ?? '');
        $enquiryQuery = db()->prepare('SELECT * FROM enquiries WHERE id = :id');
        $enquiryQuery->execute(['id' => $id]);
        $retryEnquiry = $enquiryQuery->fetch();
        if (!$retryEnquiry) {
            http_response_code(404);
            exit('Enquiry not found.');
        }
        try {
            retry_enquiry_notification(db(), (int)$id, $retryEnquiry, $channel);
            $deliveryCheck = db()->prepare('SELECT status FROM notification_deliveries WHERE enquiry_id = :id AND channel = :channel');
            $deliveryCheck->execute(['id' => $id, 'channel' => $channel]);
            $deliveryStatus = (string)$deliveryCheck->fetchColumn();
            if ($deliveryStatus === 'sent') {
                flash('success', ucfirst($channel) . ' alert was accepted by the delivery provider.');
            } else {
                flash('error', ucfirst($channel) . ' alert could not be sent. Check the private notification settings.');
            }
        } catch (Throwable $exception) {
            flash('error', 'This alert cannot be retried. Check its channel and current delivery status.');
        }
        redirect('admin/enquiry.php?id=' . $id);
    }

    $status = (string)($_POST['status'] ?? '');
    if (!in_array($status, ['new', 'pending', 'contacted', 'confirmed', 'cancelled'], true)) {
        flash('error', 'Choose a valid enquiry status.');
    } else {
        $update = db()->prepare('UPDATE enquiries SET status = :status WHERE id = :id');
        $update->execute(['status' => $status, 'id' => $id]);
        flash('success', 'Enquiry status updated.');
    }
    redirect('admin/enquiry.php?id=' . $id);
}

$stmt = db()->prepare('SELECT e.*, v.name AS vehicle_name FROM enquiries e LEFT JOIN vehicles v ON v.id = e.vehicle_id WHERE e.id = :id');
$stmt->execute(['id' => $id]);
$enquiry = $stmt->fetch();
if (!$enquiry) {
    http_response_code(404);
    exit('Enquiry not found.');
}
$deliveryQuery = db()->prepare('SELECT channel, status, error_code, provider_message_id, attempted_at FROM notification_deliveries WHERE enquiry_id = :id ORDER BY channel');
$deliveryQuery->execute(['id' => $id]);
$deliveries = $deliveryQuery->fetchAll();
$deliveryByChannel = array_column($deliveries, null, 'channel');
$pageTitle = 'Enquiry ' . $enquiry['reference_code'] . ' | YourRide';
$pageDescription = 'Private YourRide enquiry record.';
$activePage = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Administration / <?= h($enquiry['reference_code']) ?></p><h1><?= h($enquiry['customer_name']) ?></h1><p class="hero-copy"><?= h($enquiry['pickup_location']) ?> to <?= h($enquiry['destination']) ?></p></div></section>
<section class="content"><div class="container content-grid">
  <article class="contact-panel">
    <h2>Trip information</h2>
    <div class="table-wrap"><table class="data-table"><tbody>
      <?php $details = ['Mobile' => $enquiry['mobile'], 'Email' => $enquiry['email'] ?: 'Not provided', 'Pickup' => $enquiry['pickup_location'], 'Destination' => $enquiry['destination'], 'Travel date' => $enquiry['travel_date'], 'Return date' => $enquiry['return_date'] ?: 'Not provided', 'Passengers' => (string)$enquiry['passenger_count'], 'Trip type' => str_replace('_', ' ', ucfirst($enquiry['trip_type'])), 'Vehicle preference' => $enquiry['vehicle_name'] ?: ($enquiry['vehicle_preference'] ?: 'No preference'), 'Additional requirements' => $enquiry['requirements'] ?: 'None provided', 'Submitted' => $enquiry['created_at']]; foreach ($details as $label => $value): ?>
      <tr><th><?= h($label) ?></th><td><?= nl2br(h((string)$value)) ?></td></tr>
      <?php endforeach; ?>
    </tbody></table></div>

    <h2 style="margin-top:25px">Message delivery</h2>
    <p>Track each owner alert here. If settings are added or corrected, retry an unsent alert without resending a channel already marked sent.</p>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Channel</th><th>Status</th><th>Last attempt</th><th>Action</th></tr></thead><tbody>
      <?php foreach (['email' => 'Email', 'whatsapp' => 'WhatsApp'] as $channel => $label): $delivery = $deliveryByChannel[$channel] ?? null; $deliveryStatus = $delivery['status'] ?? null; ?>
      <tr>
        <td><?= h($label) ?></td>
        <td><span class="status <?= h(notification_status_class($deliveryStatus)) ?>"><?= h(format_notification_status($deliveryStatus)) ?></span><?php if (!empty($delivery['error_code'])): ?><small class="delivery-detail"><?= h($delivery['error_code']) ?></small><?php endif; ?></td>
        <td><?= h($delivery['attempted_at'] ?? 'Not attempted') ?></td>
        <td><?php if ($deliveryStatus !== 'sent'): ?><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$id ?>"><input type="hidden" name="action" value="retry_notification"><input type="hidden" name="channel" value="<?= h($channel) ?>"><button class="button button-small" type="submit">Try again</button></form><?php else: ?><span class="form-footnote">Accepted by provider</span><?php endif; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody></table></div>
    <p style="margin-top:18px"><a class="text-link" href="<?= h(app_url('admin/enquiries.php')) ?>">&#8592; Back to enquiries</a></p>
  </article>
  <aside class="contact-panel">
    <h2>Update enquiry</h2>
    <p>Current status: <span class="status"><?= h(format_status($enquiry['status'])) ?></span></p>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$enquiry['id'] ?>"><input type="hidden" name="action" value="update_status"><div class="field"><label for="status">Enquiry status</label><select id="status" name="status"><?php foreach (['new','pending','contacted','confirmed','cancelled'] as $status): ?><option value="<?= h($status) ?>" <?= $enquiry['status'] === $status ? 'selected' : '' ?>><?= h(format_status($status)) ?></option><?php endforeach; ?></select></div><button class="button" style="margin-top:14px" type="submit">Save status</button></form>
    <?php if ($enquiry['email']): ?><p style="margin-top:25px"><a class="text-link" href="mailto:<?= h($enquiry['email']) ?>">Reply by email &#8599;</a></p><?php endif; ?>
  </aside>
</div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
