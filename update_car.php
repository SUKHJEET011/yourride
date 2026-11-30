<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();
$name = trim((string)($_GET['car'] ?? ''));
if ($name !== '') {
    $stmt = db()->prepare('SELECT id FROM vehicles WHERE name = :name LIMIT 1');
    $stmt->execute(['name' => $name]);
    $id = $stmt->fetchColumn();
    if ($id) redirect('admin/vehicles.php?id=' . (int)$id);
}
redirect('admin/vehicles.php');
