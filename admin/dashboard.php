<?php
require __DIR__ . '/../includes/role_check.php';
require_role('admin');
$title = 'Dashboard Admin';
require __DIR__ . '/../includes/dashboard.php';
