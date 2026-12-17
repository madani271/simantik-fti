<?php
require __DIR__ . '/includes/auth_check.php';
redirect($user['role'] . '/dashboard.php');
