<?php
require __DIR__ . '/../includes/auth_check.php';
$title = 'Data Pemeliharaan';
$active = 'pemeliharaan';
$isAdmin = $user['role'] === 'admin';

$q = input($_GET, 'q');
$jenis = input($_GET, 'jenis');
$status = input($_GET, 'status');
$dari = input($_GET, 'dari');
$sampai = input($_GET, 'sampai');

$where = ' WHERE 1=1';
$params = [];
if ($q !== '') {
    $where .= ' AND (p.kode_pemeliharaan LIKE ? OR i.nama_perangkat LIKE ?)';
    array_push($params, like($q), like($q));
}
foreach ([
    'p.jenis_pemeliharaan = ?' => $jenis, 'p.status = ?' => $status,
    'p.tanggal_pemeliharaan >= ?' => $dari, 'p.tanggal_pemeliharaan <= ?' => $sampai,
] as $clause => $value) {
    if ($value !== '') {
        $where .= " AND $clause";
        $params[] = $value;
    }
}

$from = ' FROM pemeliharaan p JOIN inventaris i USING (id_inventaris)';
$total = (int) query("SELECT COUNT(*)$from$where", $params)->fetchColumn();
[$page, $pages, $offset] = paginate($total);
$rows = query("SELECT p.*, i.nama_perangkat$from$where ORDER BY p.tanggal_pemeliharaan DESC, p.id_pemeliharaan DESC
    LIMIT " . PER_PAGE . " OFFSET $offset", $params)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3">
  <form class="row g-2 mb-3 align-items-end">
    <div class="col-md-3"><label class="form-label small">Pencarian</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Kode / nama perangkat"></div>
    <div class="col-6 col-md-2"><label class="form-label small">Jenis</label><select class="form-select" name="jenis"><?= options(JENIS, $jenis, 'Semua') ?></select></div>
    <div class="col-6 col-md-2"><label class="form-label small">Status</label><select class="form-select" name="status"><?= options(STATUS, $status, 'Semua') ?></select></div>
    <div class="col-6 col-md-2"><label class="form-label small">Dari tanggal</label><input type="date" class="form-control" name="dari" value="<?= e($dari) ?>"></div>
    <div class="col-6 col-md-2"><label class="form-label small">Sampai tanggal</label><input type="date" class="form-control" name="sampai" value="<?= e($sampai) ?>"></div>
    <div class="col-12 col-md-auto"><button class="btn btn-primary">Cari</button> <a class="btn btn-outline-secondary" href="index.php">Reset</a></div>
  </form>
  <?php if ($isAdmin): ?><div class="mb-2"><a class="btn btn-success btn-sm" href="tambah.php">+ Tambah Pemeliharaan</a></div><?php endif; ?>
  <div class="table-responsive"><table class="table table-hover">
    <thead class="table-light"><tr><th>Kode</th><th>Tanggal</th><th>Perangkat</th><th>Jenis</th><th>Teknisi</th><th>Biaya</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td class="text-nowrap"><?= e($r['kode_pemeliharaan']) ?></td><td class="text-nowrap"><?= e(date('d-m-Y', strtotime($r['tanggal_pemeliharaan']))) ?></td>
        <td><?= e($r['nama_perangkat']) ?></td><td><?= badge($r['jenis_pemeliharaan']) ?></td><td><?= e($r['teknisi']) ?></td>
        <td class="text-nowrap">Rp <?= number_format((float) $r['biaya'], 0, ',', '.') ?></td><td><?= badge($r['status']) ?></td>
        <td class="text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $r['id_pemeliharaan'] ?>">Detail</a>
          <?php if ($isAdmin): ?>
            <a class="btn btn-sm btn-outline-warning" href="edit.php?id=<?= (int) $r['id_pemeliharaan'] ?>">Edit</a>
            <?= delete_button('pemeliharaan/hapus.php', $r['id_pemeliharaan']) ?>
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
