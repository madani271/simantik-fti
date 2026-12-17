<?php
require __DIR__ . '/../includes/role_check.php';
require_role('user');
$title = 'Dashboard User';
require __DIR__ . '/../includes/dashboard.php';
