<?php
// Wajib login. Data pengguna dibaca ulang dari database setiap request.
require_once __DIR__ . '/bootstrap.php';

$user = null;
if (!empty($_SESSION['id_user'])) {
    $user = query('SELECT id_user, nama_lengkap, username, email, role, foto_profil FROM users WHERE id_user = ?', [$_SESSION['id_user']])->fetch();
}
if (!$user) {
    unset($_SESSION['id_user']);
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $_SESSION['tujuan'] = $_SERVER['REQUEST_URI'];
    }
    flash('warning', 'Silakan login terlebih dahulu.');
    redirect('auth/login.php');
}
header('Cache-Control: no-store');
