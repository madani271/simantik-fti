<?php
require __DIR__ . '/../includes/auth_check.php';
$active = 'pemeliharaan';
$title = 'Detail Pemeliharaan';
$id = (int) input($_GET, 'id');
$d = find_or_404('SELECT p.*, i.kode_inventaris, i.nama_perangkat, u.nama_lengkap AS pencatat
    FROM pemeliharaan p JOIN inventaris i USING (id_inventaris) JOIN users u USING (id_user) WHERE p.id_pemeliharaan = ?', $id);
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4 mb-3">
  <dl class="row mb-0">
    <?php foreach ([
        'ID Pemeliharaan' => $d['id_pemeliharaan'], 'Kode Pemeliharaan' => $d['kode_pemeliharaan'],
        'Perangkat' => $d['kode_inventaris'] . ' - ' . $d['nama_perangkat'], 'Pencatat' => $d['pencatat'],
        'Tanggal Pemeliharaan' => date('d-m-Y', strtotime($d['tanggal_pemeliharaan'])), 'Teknisi' => $d['teknisi'],
        'Biaya' => 'Rp ' . number_format((float) $d['biaya'], 0, ',', '.'), 'Deskripsi' => $d['deskripsi'],
        'Tanggal Dibuat' => $d['created_at'], 'Tanggal Diperbarui' => $d['updated_at'],
    ] as $label => $value): ?>
      <dt class="col-sm-3"><?= e($label) ?></dt><dd class="col-sm-9"><?= e($value) ?></dd>
    <?php endforeach; ?>
    <dt class="col-sm-3">Jenis</dt><dd class="col-sm-9"><?= badge($d['jenis_pemeliharaan']) ?></dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><?= badge($d['status']) ?></dd>
  </dl>
</div>
<a class="btn btn-outline-secondary" href="index.php">Kembali</a>
<?php if ($user['role'] === 'admin'): ?><a class="btn btn-warning" href="edit.php?id=<?= $id ?>">Edit</a><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
