<?php
require __DIR__ . '/../includes/auth_check.php';
$title = 'Data Lokasi';
$active = 'lokasi';
$isAdmin = $user['role'] === 'admin';

$q = input($_GET, 'q');
$where = '';
$params = [];
if ($q !== '') {
    $where = ' WHERE l.kode_lokasi LIKE ? OR l.nama_gedung LIKE ? OR l.nama_ruangan LIKE ? OR l.penanggung_jawab LIKE ?';
    $params = array_fill(0, 4, like($q));
}
$total = (int) query("SELECT COUNT(*) FROM lokasi l$where", $params)->fetchColumn();
[$page, $pages, $offset] = paginate($total);
$rows = query("SELECT l.*, (SELECT COUNT(*) FROM inventaris i WHERE i.id_lokasi = l.id_lokasi) AS jumlah
    FROM lokasi l$where ORDER BY l.kode_lokasi LIMIT " . PER_PAGE . " OFFSET $offset", $params)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3">
  <form class="row g-2 mb-3">
    <div class="col-md-6"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari kode, gedung, ruangan, penanggung jawab"></div>
    <div class="col-auto"><button class="btn btn-primary">Cari</button> <a class="btn btn-outline-secondary" href="index.php">Reset</a></div>
  </form>
  <?php if ($isAdmin): ?><div class="mb-2"><a class="btn btn-success btn-sm" href="tambah.php">+ Tambah Lokasi</a></div><?php endif; ?>
  <div class="table-responsive"><table class="table table-hover">
    <thead class="table-light"><tr><th>Kode</th><th>Gedung</th><th>Ruangan</th><th>Lantai</th><th>Penanggung Jawab</th><th>Jumlah Perangkat</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['kode_lokasi']) ?></td><td><?= e($r['nama_gedung']) ?></td><td><?= e($r['nama_ruangan']) ?></td>
        <td><?= (int) $r['lantai'] ?></td><td><?= e($r['penanggung_jawab']) ?></td><td><?= (int) $r['jumlah'] ?></td>
        <td class="text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $r['id_lokasi'] ?>">Detail</a>
          <?php if ($isAdmin): ?>
            <a class="btn btn-sm btn-outline-warning" href="edit.php?id=<?= (int) $r['id_lokasi'] ?>">Edit</a>
            <?= delete_button('lokasi/hapus.php', $r['id_lokasi']) ?>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="text-center text-muted">Data tidak ditemukan.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <?= pagination_links($page, $pages, $total) ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
