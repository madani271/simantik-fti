<?php
require __DIR__ . '/../includes/bootstrap.php';

if (!is_post()) {
    redirect('index.php');
}
verify_csrf();
$_SESSION = [];
session_regenerate_id(true);
flash('success', 'Anda berhasil logout.');
redirect('auth/login.php');
