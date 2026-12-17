<?php
require __DIR__ . '/../includes/role_check.php';
require_role('admin');
$title = 'Tolak Pengajuan';
$active = 'pengajuan';
$id = (int) input($_GET, 'id');
$d = find_or_404('SELECT g.*, i.nama_perangkat FROM pengajuan g JOIN inventaris i USING (id_inventaris) WHERE g.id_pengajuan = ?', $id);
if ($d['alasan_ditolak'] !== null || $d['id_pemeliharaan'] !== null) {
    flash('warning', 'Pengajuan ini sudah diproses.');
    redirect('pengajuan/index.php');
}
$data = ['alasan_ditolak' => ''];
$errors = [];
if (is_post()) {
    verify_csrf();
    $data['alasan_ditolak'] = input($_POST, 'alasan_ditolak');
    check_text($errors, $data, 'alasan_ditolak', 500);
    if (!$errors) {
        query('UPDATE pengajuan SET alasan_ditolak = ? WHERE id_pengajuan = ? AND id_pemeliharaan IS NULL', [$data['alasan_ditolak'], $id]);
        flash('success', 'Pengajuan ditolak.');
        redirect('pengajuan/index.php');
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4">
  <p><strong><?= e($d['nama_perangkat']) ?></strong>: <?= e($d['keluhan']) ?></p>
  <form method="post" class="row g-3 needs-validation" novalidate>
    <?= csrf_field() ?>
    <?= field('alasan_ditolak', 'Alasan penolakan', $data, $errors, 'required maxlength="500"', 'textarea', 'col-12') ?>
    <div class="col-12"><button class="btn btn-danger">Tolak Pengajuan</button> <a class="btn btn-outline-secondary" href="index.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
