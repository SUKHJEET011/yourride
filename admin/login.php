<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if (is_admin()) redirect('admin/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $pdo = db();
    $ipHash = request_ip_hash();
    $limit = $pdo->prepare('SELECT locked_until FROM administrator_login_limits WHERE ip_hash = :ip_hash');
    $limit->execute(['ip_hash' => $ipHash]);
    $lockedUntil = $limit->fetchColumn();
    if ($lockedUntil && strtotime((string)$lockedUntil) > time()) {
        $error = 'Too many sign-in attempts. Wait before trying again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM administrators WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $clearLimit = $pdo->prepare('DELETE FROM administrator_login_limits WHERE ip_hash = :ip_hash');
            $clearLimit->execute(['ip_hash' => $ipHash]);
            $update = $pdo->prepare('UPDATE administrators SET last_login_at = NOW() WHERE id = :id');
            $update->execute(['id' => $admin['id']]);
            redirect('admin/dashboard.php');
        }
        $error = 'Email or password is incorrect.';
        $recordAttempt = $pdo->prepare("INSERT INTO administrator_login_limits (ip_hash, attempts, window_started, locked_until) VALUES (:ip_hash, 1, NOW(), NULL) ON DUPLICATE KEY UPDATE attempts = IF(window_started < DATE_SUB(NOW(), INTERVAL 15 MINUTE), 1, attempts + 1), locked_until = IF(attempts >= 8, DATE_ADD(NOW(), INTERVAL 15 MINUTE), NULL), window_started = IF(window_started < DATE_SUB(NOW(), INTERVAL 15 MINUTE), NOW(), window_started)");
        $recordAttempt->execute(['ip_hash' => $ipHash]);
        usleep(250000);
    }
}
$pageTitle = 'Admin sign in | YourRide'; $pageDescription = 'Secure YourRide administration sign in.'; $activePage = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">YourRide administration</p><h1>Sign in.</h1><p class="hero-copy">Access to enquiries and business settings is restricted to administrators.</p></div></section>
<section class="content"><div class="container" style="max-width:520px"><div class="contact-panel"><h2>Administrator account</h2><?php if ($error): ?><div class="error-list" role="alert"><?= h($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="form-grid"><div class="field field-full"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" maxlength="190" required></div><div class="field field-full"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div></div><button class="button" style="margin-top:16px" type="submit">Sign in ↗</button></form><p class="form-footnote" style="text-align:left">Admin accounts are created locally with the setup script. There is no public administrator registration.</p></div></div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
