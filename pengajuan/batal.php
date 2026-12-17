<?php
// User membatalkan pengajuannya sendiri selama belum diproses.
require __DIR__ . '/../includes/role_check.php';
require_role('user');
if (!is_post()) {
    abort(405, 'Metode tidak diizinkan.');
}
verify_csrf();
$count = query('DELETE FROM pengajuan WHERE id_pengajuan = ? AND id_user = ? AND id_pemeliharaan IS NULL AND alasan_ditolak IS NULL',
    [(int) input($_POST, 'id'), $user['id_user']])->rowCount();
flash($count ? 'success' : 'danger', $count ? 'Pengajuan dibatalkan.' : 'Pengajuan tidak dapat dibatalkan.');
redirect('pengajuan/index.php');
