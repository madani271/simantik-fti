<?php
require __DIR__ . '/../includes/role_check.php';
require_role('admin');
$id = (int) input($_GET, 'id');
if ($id < 1) {
    abort(404, 'Data tidak ditemukan.');
}
require __DIR__ . '/form.php';
