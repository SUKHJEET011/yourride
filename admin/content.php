<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$fields = [
    'home_headline' => ['Homepage headline', 180, 'Good journeys start right here.'],
    'home_intro' => ['Homepage introduction', 500, 'Plan local travel, a Punjab city transfer, a Delhi or airport ride, or a trip farther away. Tell us where you’re going and we’ll follow up with the details.'],
    'home_cta_title' => ['Homepage call-to-action title', 120, 'Have a route in mind?'],
    'home_cta_copy' => ['Homepage call-to-action text', 300, 'Tell us your dates and trip details. YourRide will follow up about the next steps.'],
    'about_intro' => ['About page introduction', 1000, 'YourRide helps customers enquire about local rides, airport transfers, one-way trips and round trips. Send the pickup, destination, dates, passenger count and vehicle preference so the team can check the route.'],
];
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_valid_csrf();
    $pdo=db(); $pdo->beginTransaction();
    try {
        $save=$pdo->prepare('INSERT INTO site_content (content_key,content_value,updated_by) VALUES (:key,:value,:admin) ON DUPLICATE KEY UPDATE content_value=VALUES(content_value),updated_by=VALUES(updated_by)');
        foreach($fields as $key=>[$label,$limit,$default]) {
            $value=trim((string)($_POST[$key]??''));
            if(mb_strlen($value)>$limit) {$errors[]=$label.' must be '.$limit.' characters or fewer.';continue;}
            $save->execute(['key'=>$key,'value'=>$value,'admin'=>(int)$_SESSION['admin_id']]);
        }
        if($errors) {$pdo->rollBack();}
        else {$pdo->commit();flash('success','Website text saved.');redirect('admin/content.php');}
    } catch(Throwable $exception) { if($pdo->inTransaction())$pdo->rollBack();error_log('[YourRide] Content update failed: '.$exception->getMessage());$errors[]='The text could not be saved. Please try again.'; }
}
$saved=[];foreach(db()->query('SELECT content_key,content_value FROM site_content')->fetchAll() as $row)$saved[$row['content_key']]=$row['content_value'];
$pageTitle='Manage website text | YourRide';$pageDescription='Private YourRide website content management.';$activePage='';require dirname(__DIR__).'/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">Administration</p><h1>Website text.</h1><p class="hero-copy">Edit selected homepage and about-page copy. Business contact details are managed in the private configuration file.</p></div></section>
<section class="content"><div class="container"><nav class="admin-nav"><a href="<?= h(app_url('admin/dashboard.php')) ?>">Overview</a><a href="<?= h(app_url('admin/enquiries.php')) ?>">Enquiries</a><a href="<?= h(app_url('admin/vehicles.php')) ?>">Vehicles</a><a href="<?= h(app_url('admin/packages.php')) ?>">Tour packages</a><a href="<?= h(app_url('admin/content.php')) ?>">Website text</a><form method="post" action="<?= h(app_url('admin/logout.php')) ?>" style="display:inline"><?= csrf_field() ?><button type="submit" style="padding:9px 13px;background:#fff;border:1px solid var(--line);border-radius:999px;font-size:12px;font-weight:700;cursor:pointer">Sign out</button></form></nav><div class="contact-panel"><h2>Public page copy</h2><p>Text is safely escaped when displayed. Leave a field blank to use the built-in default text.</p><?php if($errors):?><ul class="error-list" role="alert"><?php foreach($errors as $error):?><li><?= h($error) ?></li><?php endforeach;?></ul><?php endif;?><form method="post"><?= csrf_field() ?><?php foreach($fields as $key=>[$label,$limit,$default]):$value=(string)($_POST[$key]??$saved[$key]??'');?><div class="field" style="margin:15px 0"><label for="<?= h($key) ?>"><?= h($label) ?></label><textarea id="<?= h($key) ?>" name="<?= h($key) ?>" maxlength="<?= (int)$limit ?>" style="min-height:<?= $key==='home_headline'?'70':'100' ?>px"><?= h($value) ?></textarea><small><?= (int)$limit ?> characters max · Default: <?= h($default) ?></small></div><?php endforeach;?><button class="button" type="submit">Save website text ↗</button></form></div></div></section>
<?php require dirname(__DIR__).'/includes/footer.php'; ?>
