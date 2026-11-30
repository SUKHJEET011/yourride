<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$allowedStatuses = ['new', 'pending', 'contacted', 'confirmed', 'cancelled'];
$status = (string)($_GET['status'] ?? '');
$deliveryFilter = in_array($_GET['delivery'] ?? '', ['attention', 'sent'], true) ? (string)$_GET['delivery'] : '';
$query = trim((string)($_GET['q'] ?? ''));
$dateFrom = (string)($_GET['date_from'] ?? '');
$dateTo = (string)($_GET['date_to'] ?? '');
$filterError = '';
$where = [];
$params = [];
if (in_array($status, $allowedStatuses, true)) { $where[] = 'e.status = :status'; $params['status'] = $status; }
if ($deliveryFilter === 'attention') {
    $where[] = "(EXISTS (SELECT 1 FROM notification_deliveries nd WHERE nd.enquiry_id = e.id AND nd.status IN ('failed','not_configured')) OR NOT EXISTS (SELECT 1 FROM notification_deliveries nd WHERE nd.enquiry_id = e.id))";
} elseif ($deliveryFilter === 'sent') {
    $where[] = "EXISTS (SELECT 1 FROM notification_deliveries nd WHERE nd.enquiry_id = e.id AND nd.channel = 'email' AND nd.status = 'sent') AND EXISTS (SELECT 1 FROM notification_deliveries nd WHERE nd.enquiry_id = e.id AND nd.channel = 'whatsapp' AND nd.status = 'sent')";
}
if ($query !== '') { $where[] = '(e.reference_code LIKE :search_ref OR e.customer_name LIKE :search_name OR e.mobile LIKE :search_mobile OR e.destination LIKE :search_destination)'; $search = '%' . $query . '%'; $params['search_ref'] = $search; $params['search_name'] = $search; $params['search_mobile'] = $search; $params['search_destination'] = $search; }
foreach (['date_from', 'date_to'] as $key) {
    $date = $key === 'date_from' ? $dateFrom : $dateTo;
    if ($date === '') continue;
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date) { $filterError = 'Choose valid travel dates for filtering.'; if ($key === 'date_from') $dateFrom = ''; else $dateTo = ''; continue; }
    $where[] = $key === 'date_from' ? 'e.travel_date >= :date_from' : 'e.travel_date <= :date_to';
    $params[$key] = $date;
}
if ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo) { $filterError = 'The start date must be on or before the end date.'; $where = array_values(array_filter($where, static fn($clause) => $clause !== 'e.travel_date >= :date_from' && $clause !== 'e.travel_date <= :date_to')); unset($params['date_from'], $params['date_to']); }
$sql = "SELECT e.id, e.reference_code, e.customer_name, e.mobile, e.pickup_location, e.destination, e.travel_date, e.trip_type, e.status, e.created_at, (SELECT nd.status FROM notification_deliveries nd WHERE nd.enquiry_id = e.id AND nd.channel = 'email') AS email_status, (SELECT nd.status FROM notification_deliveries nd WHERE nd.enquiry_id = e.id AND nd.channel = 'whatsapp') AS whatsapp_status FROM enquiries e" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY e.created_at DESC LIMIT 250';
$stmt = db()->prepare($sql); $stmt->execute($params); $enquiries = $stmt->fetchAll();
$pageTitle = 'Manage enquiries | YourRide'; $pageDescription = 'Private YourRide enquiry management.'; $activePage = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Administration</p><h1>Trip enquiries.</h1><p class="hero-copy">Search and update requests sent through the booking form.</p></div></section>
<section class="content"><div class="container"><nav class="admin-nav" aria-label="Admin pages"><a href="<?= h(app_url('admin/dashboard.php')) ?>">Overview</a><a href="<?= h(app_url('admin/enquiries.php')) ?>">Enquiries</a><a href="<?= h(app_url('admin/vehicles.php')) ?>">Vehicles</a><a href="<?= h(app_url('admin/packages.php')) ?>">Tour packages</a><a href="<?= h(app_url('admin/content.php')) ?>">Website text</a><form method="post" action="<?= h(app_url('admin/logout.php')) ?>" style="display:inline"><?= csrf_field() ?><button type="submit" style="padding:9px 13px;background:#fff;border:1px solid var(--line);border-radius:999px;font-size:12px;font-weight:700;cursor:pointer">Sign out</button></form></nav>
<form class="filter-row" method="get"><div class="field"><label for="q">Search</label><input id="q" name="q" value="<?= h($query) ?>" placeholder="Name, phone, destination, reference"></div><div class="field"><label for="status">Status</label><select id="status" name="status"><option value="">All statuses</option><?php foreach ($allowedStatuses as $option): ?><option value="<?= h($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= h(format_status($option)) ?></option><?php endforeach; ?></select></div><div class="field"><label for="delivery">Message alerts</label><select id="delivery" name="delivery"><option value="">All alert states</option><option value="attention" <?= $deliveryFilter === 'attention' ? 'selected' : '' ?>>Needs attention</option><option value="sent" <?= $deliveryFilter === 'sent' ? 'selected' : '' ?>>Email and WhatsApp sent</option></select></div><div class="field"><label for="date_from">Travel from</label><input id="date_from" name="date_from" type="date" value="<?= h($dateFrom) ?>"></div><div class="field"><label for="date_to">Travel to</label><input id="date_to" name="date_to" type="date" value="<?= h($dateTo) ?>"></div><button class="button" type="submit">Filter</button><a class="button button-outline" href="<?= h(app_url('admin/enquiries.php')) ?>">Clear</a></form><?php if ($filterError): ?><div class="error-list" role="alert"><?= h($filterError) ?></div><?php endif; ?>
<?php if ($enquiries): ?><div class="table-wrap"><table class="data-table"><thead><tr><th>Reference</th><th>Customer</th><th>Mobile</th><th>Route</th><th>Date</th><th>Trip</th><th>Status</th><th>Email</th><th>WhatsApp</th><th></th></tr></thead><tbody><?php foreach ($enquiries as $item): ?><tr><td><?= h($item['reference_code']) ?></td><td><?= h($item['customer_name']) ?></td><td><?= h($item['mobile']) ?></td><td><?= h($item['pickup_location']) ?> → <?= h($item['destination']) ?></td><td><?= h($item['travel_date']) ?></td><td><?= h(str_replace('_', ' ', ucfirst($item['trip_type']))) ?></td><td><span class="status"><?= h(format_status($item['status'])) ?></span></td><td><span class="status <?= h(notification_status_class($item['email_status'])) ?>"><?= h(format_notification_status($item['email_status'])) ?></span></td><td><span class="status <?= h(notification_status_class($item['whatsapp_status'])) ?>"><?= h(format_notification_status($item['whatsapp_status'])) ?></span></td><td><a class="text-link" href="<?= h(app_url('admin/enquiry.php?id=' . (int)$item['id'])) ?>">View ↗</a></td></tr><?php endforeach; ?></tbody></table></div><p class="form-footnote" style="text-align:left">Showing up to 250 most recent matching enquiries.</p><?php else: ?><div class="empty-state">No enquiries match those filters.</div><?php endif; ?></div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
