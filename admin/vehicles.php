<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$categories = ['SUV','Sedan','Tempo Traveler','Hybrid','Electric','Luxury'];
$errors = [];
$editId = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$values = ['name'=>'','category'=>'SUV','description'=>'','passenger_capacity'=>'','luggage_capacity'=>'','specifications'=>'','price_note'=>'','image_path'=>'','is_available'=>'1','sort_order'=>'0'];
if ($editId) { $stmt = db()->prepare('SELECT * FROM vehicles WHERE id = :id'); $stmt->execute(['id'=>$editId]); $row = $stmt->fetch(); if ($row) $values = array_merge($values, $row); else $editId = null; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $values = array_merge($values, array_intersect_key($_POST, $values));
    $values = array_map(static fn($value) => is_string($value) ? trim($value) : '', $values);
    if ($values['name'] === '' || mb_strlen($values['name']) > 120) $errors[] = 'Vehicle name is required and must be 120 characters or fewer.';
    if (!in_array($values['category'], $categories, true)) $errors[] = 'Choose a valid vehicle category.';
    if (mb_strlen($values['description']) > 2000 || mb_strlen($values['specifications']) > 2000 || mb_strlen($values['price_note']) > 190 || mb_strlen($values['luggage_capacity']) > 100) $errors[] = 'Some vehicle information exceeds its allowed length.';
    $capacity = $values['passenger_capacity'] === '' ? null : filter_var($values['passenger_capacity'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>50]]);
    if ($values['passenger_capacity'] !== '' && $capacity === false) $errors[] = 'Passenger capacity must be between 1 and 50, or left blank.';
    $sortOrder = filter_var($values['sort_order'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>0,'max_range'=>999]]);
    if ($sortOrder === false) $errors[] = 'Sort order must be a number between 0 and 999.';
    $imagePath = $values['image_path'] ?: null;
    if (!$errors && isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['vehicle_image'];
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) $errors[] = 'Upload a vehicle image no larger than 5 MB.';
        else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            $extensions = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
            if (!isset($extensions[$mime]) || getimagesize($file['tmp_name']) === false) $errors[] = 'Vehicle image must be a valid JPG, PNG, or WebP image.';
            else {
                $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                $uploadDir = dirname(__DIR__) . '/uploads';
                if (!is_dir($uploadDir) || !is_writable($uploadDir)) $errors[] = 'The upload folder is not writable.';
                elseif (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) $imagePath = 'uploads/' . $filename;
                else $errors[] = 'The image could not be saved.';
            }
        }
    }
    if (!$errors && ($_POST['action'] ?? '') === 'delete') {
        $delete = db()->prepare('DELETE FROM vehicles WHERE id = :id'); $delete->execute(['id'=>$editId]); flash('success', 'Vehicle listing removed. Existing enquiries are retained.'); redirect('admin/vehicles.php');
    }
    if (!$errors && ($_POST['action'] ?? '') === 'save') {
        $data = ['name'=>$values['name'],'category'=>$values['category'],'description'=>$values['description'] ?: null,'image_path'=>$imagePath,'passenger_capacity'=>$capacity,'luggage_capacity'=>$values['luggage_capacity'] ?: null,'specifications'=>$values['specifications'] ?: null,'price_note'=>$values['price_note'] ?: null,'is_available'=>isset($_POST['is_available']) ? 1 : 0,'sort_order'=>$sortOrder];
        if ($editId) { $data['id']=$editId; $stmt=db()->prepare('UPDATE vehicles SET name=:name, category=:category, description=:description, image_path=:image_path, passenger_capacity=:passenger_capacity, luggage_capacity=:luggage_capacity, specifications=:specifications, price_note=:price_note, is_available=:is_available, sort_order=:sort_order WHERE id=:id'); $stmt->execute($data); }
        else { $stmt=db()->prepare('INSERT INTO vehicles (name,category,description,image_path,passenger_capacity,luggage_capacity,specifications,price_note,is_available,sort_order) VALUES (:name,:category,:description,:image_path,:passenger_capacity,:luggage_capacity,:specifications,:price_note,:is_available,:sort_order)'); $stmt->execute($data); }
        flash('success', 'Vehicle listing saved.'); redirect('admin/vehicles.php');
    }
}
$vehicles = db()->query('SELECT * FROM vehicles ORDER BY sort_order, category, name')->fetchAll();
$pageTitle = 'Manage vehicles | YourRide'; $pageDescription = 'Private YourRide vehicle management.'; $activePage = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Administration</p><h1>Vehicle listings.</h1><p class="hero-copy">Publish verified vehicle details only. Leave specifications, capacity, and price blank until confirmed.</p></div></section>
<section class="content"><div class="container"><nav class="admin-nav"><a href="<?= h(app_url('admin/dashboard.php')) ?>">Overview</a><a href="<?= h(app_url('admin/enquiries.php')) ?>">Enquiries</a><a href="<?= h(app_url('admin/vehicles.php')) ?>">Vehicles</a><a href="<?= h(app_url('admin/packages.php')) ?>">Tour packages</a><a href="<?= h(app_url('admin/content.php')) ?>">Website text</a><form method="post" action="<?= h(app_url('admin/logout.php')) ?>" style="display:inline"><?= csrf_field() ?><button type="submit" style="padding:9px 13px;background:#fff;border:1px solid var(--line);border-radius:999px;font-size:12px;font-weight:700;cursor:pointer">Sign out</button></form></nav>
<div class="content-grid"><section class="contact-panel"><h2><?= $editId ? 'Edit vehicle' : 'Add vehicle' ?></h2><?php if ($errors): ?><ul class="error-list" role="alert"><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul><?php endif; ?><form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($editId ?? 0) ?>"><input type="hidden" name="action" value="save"><div class="form-grid">
<div class="field"><label for="name">Vehicle name *</label><input id="name" name="name" maxlength="120" required value="<?= h((string)$values['name']) ?>"></div><div class="field"><label for="category">Category *</label><select id="category" name="category"><?php foreach ($categories as $category): ?><option <?= $values['category']===$category?'selected':'' ?> value="<?= h($category) ?>"><?= h($category) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="passenger_capacity">Passenger capacity</label><input id="passenger_capacity" name="passenger_capacity" type="number" min="1" max="50" value="<?= h((string)$values['passenger_capacity']) ?>"></div><div class="field"><label for="luggage_capacity">Luggage capacity</label><input id="luggage_capacity" name="luggage_capacity" maxlength="100" value="<?= h((string)$values['luggage_capacity']) ?>"></div>
<div class="field field-full"><label for="description">Description</label><textarea id="description" name="description" maxlength="2000"><?= h((string)$values['description']) ?></textarea></div><div class="field field-full"><label for="specifications">Specifications (verified details only)</label><textarea id="specifications" name="specifications" maxlength="2000"><?= h((string)$values['specifications']) ?></textarea></div>
<div class="field"><label for="price_note">Price or quotation note</label><input id="price_note" name="price_note" maxlength="190" placeholder="e.g. Price on request" value="<?= h((string)$values['price_note']) ?>"></div><div class="field"><label for="sort_order">Display order</label><input id="sort_order" name="sort_order" type="number" min="0" max="999" value="<?= h((string)$values['sort_order']) ?>"></div>
<div class="field field-full"><label for="vehicle_image">Vehicle image (JPG, PNG, WebP; max 5 MB)</label><input id="vehicle_image" name="vehicle_image" type="file" accept="image/jpeg,image/png,image/webp"><?php if ($values['image_path']): ?><small>Current image: <?= h((string)$values['image_path']) ?></small><?php endif; ?></div><div class="field field-full"><label><input type="checkbox" name="is_available" value="1" <?= (int)$values['is_available'] ? 'checked' : '' ?>> Available to display publicly</label></div></div><button class="button" style="margin-top:15px" type="submit">Save vehicle</button><a class="button button-outline" style="margin-top:15px" href="<?= h(app_url('admin/vehicles.php')) ?>">Clear</a></form>
<?php if ($editId): ?><form method="post" style="margin-top:13px" onsubmit="return confirm('Remove this vehicle listing? Existing enquiries will stay saved.');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$editId ?>"><input type="hidden" name="action" value="delete"><button class="button" style="background:#913c32" type="submit">Remove listing</button></form><?php endif; ?></section>
<aside><h2 style="font-family:Manrope,sans-serif;font-size:22px">Current listings</h2><?php if ($vehicles): ?><div class="table-wrap"><table class="data-table"><thead><tr><th>Vehicle</th><th>Visibility</th><th></th></tr></thead><tbody><?php foreach ($vehicles as $vehicle): ?><tr><td><?= h($vehicle['name']) ?><br><small><?= h($vehicle['category']) ?></small></td><td><?= $vehicle['is_available']?'Shown':'Hidden' ?></td><td><a class="text-link" href="<?= h(app_url('admin/vehicles.php?id='.(int)$vehicle['id'])) ?>">Edit</a></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="empty-state">No vehicle listings yet.</div><?php endif; ?></aside></div></div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
