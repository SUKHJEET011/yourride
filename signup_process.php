<?php
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(410);
redirect('admin/login.php');
