<?php
require_once __DIR__ . '/includes/bootstrap.php';
// Administrator registration is intentionally unavailable on the public website.
redirect('admin/login.php');
