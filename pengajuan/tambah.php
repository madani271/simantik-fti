<?php
// Khusus User: mengajukan perbaikan perangkat.
require __DIR__ . '/../includes/role_check.php';
require_role('user');
$title = 'Ajukan Perbaikan';
$active = 'pengajuan';
$data = ['id_inventaris' => input($_GET, 'inventaris'), 'keluhan' => ''];
$errors = [];

$inventaris = [];
foreach (query('SELECT i.id_inventaris, i.kode_inventaris, i.nama_perangkat, l.nama_ruangan FROM inventaris i JOIN lokasi l USING (id_lokasi) ORDER BY i.kode_inventaris') as $r) {
    $inventaris[$r['id_inventaris']] = $r['kode_inventaris'] . ' - ' . $r['nama_perangkat'] . ' (' . $r['nama_ruangan'] . ')';
}

if (is_post()) {
    verify_csrf();
    $data = ['id_inventaris' => input($_POST, 'id_inventaris'), 'keluhan' => input($_POST, 'keluhan')];
    check_text($errors, $data, 'keluhan', 1000);
    if (!isset($inventaris[$data['id_inventaris']])) {
        $errors['id_inventaris'] = 'Perangkat tidak valid.';
    } elseif (query('SELECT 1 FROM pengajuan g LEFT JOIN pemeliharaan p ON p.id_pemeliharaan = g.id_pemeliharaan
            WHERE g.id_inventaris = ? AND ' . SQL_STATUS_PENGAJUAN . " IN ('Menunggu', 'Diproses')", [$data['id_inventaris']])->fetch()) {
        $errors['id_inventaris'] = 'Perangkat ini sudah diajukan dan belum selesai ditangani.';
    }
    // Pengaju diambil dari session, bukan dari form.
    if (!$errors && save('INSERT INTO pengajuan (id_inventaris, id_user, keluhan) VALUES (?, ?, ?)', [$data['id_inventaris'], $user['id_user'], $data['keluhan']])) {
        flash('success', 'Pengajuan perbaikan berhasil dikirim.');
        redirect('pengajuan/index.php');
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4">
  <form method="post" class="row g-3 needs-validation" novalidate>
    <?= csrf_field() ?>
    <?= select_field('id_inventaris', 'Perangkat', $inventaris, $data, $errors, 'col-12') ?>
    <?= field('keluhan', 'Keluhan / Kerusakan', $data, $errors, 'required maxlength="1000"', 'textarea', 'col-12') ?>
    <div class="col-12"><button class="btn btn-primary">Kirim Pengajuan</button> <a class="btn btn-outline-secondary" href="index.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
