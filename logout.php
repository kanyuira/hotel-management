<?php
require_once __DIR__ . '/../../src/inc/admin_auth.php';
admin_logout();
header('Location: ' . app_url('admin/login.php'));
exit;



