<?php
require __DIR__ . '/../includes/auth_check.php';
require __DIR__ . '/../includes/kelayakan.php';
$title = 'Data Inventaris';
$active = 'inventaris';
$isAdmin = $user['role'] === 'admin';

$q = input($_GET, 'q');
$fKategori = input($_GET, 'kategori');
$fLokasi = input($_GET, 'lokasi');
$fKondisi = input($_GET, 'kondisi');

$where = ' WHERE 1=1';
$params = [];
if ($q !== '') {
    $where .= ' AND (i.nama_perangkat LIKE ? OR i.kode_inventaris LIKE ?)';
    array_push($params, like($q), like($q));
}
foreach (['i.kategori' => $fKategori, 'i.id_lokasi' => $fLokasi, 'i.kondisi' => $fKondisi] as $column => $value) {
    if ($value !== '') {
        $where .= " AND $column = ?";
        $params[] = $value;
    }
}

$total = (int) query("SELECT COUNT(*) FROM inventaris i$where", $params)->fetchColumn();
[$page, $pages, $offset] = paginate($total);
$rows = query("SELECT i.*, l.nama_ruangan, " . SQL_CORRECTIVE . " AS perbaikan FROM inventaris i JOIN lokasi l USING (id_lokasi)$where
    ORDER BY i.kode_inventaris LIMIT " . PER_PAGE . " OFFSET $offset", $params)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3">
  <form class="row g-2 mb-3">
    <div class="col-md-3"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama / kode"></div>
    <div class="col-6 col-md-2"><select class="form-select" name="kategori"><?= options(KATEGORI, $fKategori, 'Semua kategori') ?></select></div>
    <div class="col-6 col-md-3"><select class="form-select" name="lokasi"><?= options(lokasi_options(), $fLokasi, 'Semua lokasi') ?></select></div>
    <div class="col-6 col-md-2"><select class="form-select" name="kondisi"><?= options(KONDISI, $fKondisi, 'Semua kondisi') ?></select></div>
    <div class="col-6 col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Cari</button><a class="btn btn-outline-secondary" href="index.php">Reset</a></div>
  </form>
  <?php if ($isAdmin): ?><div class="mb-2"><a class="btn btn-success btn-sm" href="tambah.php">+ Tambah Inventaris</a> <a class="btn btn-outline-secondary btn-sm" href="label.php">Cetak Semua Label QR</a></div><?php endif; ?>
  <div class="table-responsive"><table class="table table-hover">
    <thead class="table-light"><tr><th>Kode</th><th>Nama Perangkat</th><th>Kategori</th><th>Merek / Model</th><th>Lokasi</th><th>Kondisi</th><th>Kelayakan</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td class="text-nowrap"><?= e($r['kode_inventaris']) ?></td><td><?= e($r['nama_perangkat']) ?></td><td><?= e($r['kategori']) ?></td>
        <td><?= e($r['merek'] . ' ' . $r['model']) ?></td><td><?= e($r['nama_ruangan']) ?></td><td><?= badge($r['kondisi']) ?></td>
        <td><?= badge_kelayakan(hitung_kelayakan((int) substr($r['tanggal_pengadaan'], 0, 4), $r['kondisi'], (int) $r['perbaikan'])) ?></td>
        <td class="text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $r['id_inventaris'] ?>">Detail</a>
          <?php if (!$isAdmin): ?><a class="btn btn-sm btn-outline-danger" href="<?= e(url('pengajuan/tambah.php?inventaris=' . $r['id_inventaris'])) ?>">Ajukan Perbaikan</a><?php endif; ?>
          <?php if ($isAdmin): ?>
            <a class="btn btn-sm btn-outline-warning" href="edit.php?id=<?= (int) $r['id_inventaris'] ?>">Edit</a>
            <?= delete_button('inventaris/hapus.php', $r['id_inventaris']) ?>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="text-center text-muted">Data tidak ditemukan.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <?= pagination_links($page, $pages, $total) ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
