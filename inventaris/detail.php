<?php
require __DIR__ . '/../includes/auth_check.php';
require __DIR__ . '/../includes/kelayakan.php';
$active = 'inventaris';
$title = 'Detail Inventaris';
$id = (int) input($_GET, 'id');
$d = find_or_404('SELECT i.*, l.nama_ruangan, l.nama_gedung FROM inventaris i JOIN lokasi l USING (id_lokasi) WHERE i.id_inventaris = ?', $id);
$riwayat = query('SELECT * FROM pemeliharaan WHERE id_inventaris = ? ORDER BY tanggal_pemeliharaan DESC', [$id])->fetchAll();
$k = hitung_kelayakan((int) substr($d['tanggal_pengadaan'], 0, 4), $d['kondisi'], count(array_filter($riwayat, fn($r) => $r['jenis_pemeliharaan'] === 'Corrective')));
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4 mb-3">
  <h2 class="h6">Skor Kelayakan <?= badge_kelayakan($k) ?></h2>
  <div class="small text-muted">Dari 100, dikurangi: umur <?= (int) $k['potonganUmur'] ?>, kondisi <?= (int) $k['potonganKondisi'] ?>, riwayat perbaikan <?= (int) $k['potonganPerbaikan'] ?>.</div>
</div>
<div class="card p-3 p-md-4 mb-3">
  <dl class="row mb-0">
    <?php foreach ([
        'ID Inventaris' => $d['id_inventaris'], 'Kode Inventaris' => $d['kode_inventaris'], 'Nama Perangkat' => $d['nama_perangkat'],
        'Kategori' => $d['kategori'], 'Merek' => $d['merek'], 'Model/Tipe' => $d['model'], 'Nomor Seri' => $d['nomor_seri'] ?: '-',
        'Tanggal Pengadaan' => date('d-m-Y', strtotime($d['tanggal_pengadaan'])), 'Lokasi' => $d['nama_ruangan'] . ' - ' . $d['nama_gedung'],
        'Keterangan' => $d['keterangan'] ?: '-', 'Tanggal Dibuat' => $d['created_at'], 'Tanggal Diperbarui' => $d['updated_at'],
    ] as $label => $value): ?>
      <dt class="col-sm-3"><?= e($label) ?></dt><dd class="col-sm-9"><?= e($value) ?></dd>
    <?php endforeach; ?>
    <dt class="col-sm-3">Kondisi</dt><dd class="col-sm-9"><?= badge($d['kondisi']) ?></dd>
  </dl>
</div>
<div class="card p-3 mb-3">
  <h2 class="h6">Riwayat Pemeliharaan</h2>
  <div class="table-responsive"><table class="table table-sm mb-0">
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Jenis</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($riwayat as $r): ?>
      <tr><td><a href="<?= e(url('pemeliharaan/detail.php?id=' . $r['id_pemeliharaan'])) ?>"><?= e($r['kode_pemeliharaan']) ?></a></td>
        <td><?= e(date('d-m-Y', strtotime($r['tanggal_pemeliharaan']))) ?></td><td><?= badge($r['jenis_pemeliharaan']) ?></td><td><?= badge($r['status']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$riwayat): ?><tr><td colspan="4" class="text-muted text-center">Belum ada riwayat.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<a class="btn btn-outline-secondary" href="index.php">Kembali</a>
<?php if ($user['role'] === 'user'): ?><a class="btn btn-danger" href="<?= e(url('pengajuan/tambah.php?inventaris=' . $id)) ?>">Ajukan Perbaikan</a><?php endif; ?>
<?php if ($user['role'] === 'admin'): ?><a class="btn btn-warning" href="edit.php?id=<?= $id ?>">Edit</a> <a class="btn btn-primary" href="label.php?id=<?= $id ?>">Cetak Label QR</a><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
