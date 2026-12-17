<?php
require __DIR__ . '/../includes/auth_check.php';
$active = 'lokasi';
$title = 'Detail Lokasi';
$id = (int) input($_GET, 'id');
$d = find_or_404('SELECT * FROM lokasi WHERE id_lokasi = ?', $id);
$perangkat = query('SELECT id_inventaris, kode_inventaris, nama_perangkat, kategori, kondisi FROM inventaris WHERE id_lokasi = ? ORDER BY kode_inventaris', [$id])->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4 mb-3">
  <dl class="row mb-0">
    <?php foreach ([
        'ID Lokasi' => $d['id_lokasi'], 'Kode Lokasi' => $d['kode_lokasi'], 'Nama Gedung' => $d['nama_gedung'], 'Nama Ruangan' => $d['nama_ruangan'],
        'Lantai' => $d['lantai'], 'Penanggung Jawab' => $d['penanggung_jawab'], 'Deskripsi' => $d['deskripsi'] ?: '-',
        'Jumlah Perangkat' => count($perangkat), 'Tanggal Dibuat' => $d['created_at'], 'Tanggal Diperbarui' => $d['updated_at'],
    ] as $label => $value): ?>
      <dt class="col-sm-3"><?= e($label) ?></dt><dd class="col-sm-9"><?= e($value) ?></dd>
    <?php endforeach; ?>
  </dl>
</div>
<div class="card p-3 mb-3">
  <h2 class="h6">Perangkat di Lokasi Ini</h2>
  <div class="table-responsive"><table class="table table-sm mb-0">
    <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Kondisi</th></tr></thead>
    <tbody>
    <?php foreach ($perangkat as $r): ?>
      <tr><td><a href="<?= e(url('inventaris/detail.php?id=' . $r['id_inventaris'])) ?>"><?= e($r['kode_inventaris']) ?></a></td>
        <td><?= e($r['nama_perangkat']) ?></td><td><?= e($r['kategori']) ?></td><td><?= badge($r['kondisi']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$perangkat): ?><tr><td colspan="4" class="text-muted text-center">Belum ada perangkat.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<a class="btn btn-outline-secondary" href="index.php">Kembali</a>
<?php if ($user['role'] === 'admin'): ?><a class="btn btn-warning" href="edit.php?id=<?= $id ?>">Edit</a><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
