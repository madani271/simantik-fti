<?php
require __DIR__ . '/../includes/auth_check.php';
$title = 'Pengajuan Perbaikan';
$active = 'pengajuan';
$isAdmin = $user['role'] === 'admin';

$status = input($_GET, 'status');
$sql = 'SELECT g.*, i.kode_inventaris, i.nama_perangkat, l.nama_ruangan, u.nama_lengkap, ' . SQL_STATUS_PENGAJUAN . ' AS status
    FROM pengajuan g JOIN inventaris i USING (id_inventaris) JOIN lokasi l USING (id_lokasi)
    JOIN users u ON u.id_user = g.id_user LEFT JOIN pemeliharaan p ON p.id_pemeliharaan = g.id_pemeliharaan';
// User hanya boleh melihat pengajuannya sendiri.
$params = $isAdmin ? [] : [$user['id_user']];
$sql = "SELECT * FROM ($sql" . ($isAdmin ? '' : ' WHERE g.id_user = ?') . ') x';
if ($status !== '') {
    $sql .= ' WHERE status = ?';
    $params[] = $status;
}
$total = (int) query("SELECT COUNT(*) FROM ($sql) y", $params)->fetchColumn();
[$page, $pages, $offset] = paginate($total);
$rows = query("$sql ORDER BY id_pengajuan DESC LIMIT " . PER_PAGE . " OFFSET $offset", $params)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3">
  <form class="row g-2 mb-3">
    <div class="col-8 col-md-3"><select class="form-select" name="status"><?= options(['Menunggu', 'Diproses', 'Selesai', 'Ditolak'], $status, 'Semua status') ?></select></div>
    <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
  </form>
  <?php if (!$isAdmin): ?><div class="mb-2"><a class="btn btn-danger btn-sm" href="tambah.php">+ Ajukan Perbaikan</a></div><?php endif; ?>
  <div class="table-responsive"><table class="table table-hover">
    <thead class="table-light"><tr><th>Tanggal</th><th>Perangkat</th><th>Ruangan</th><?php if ($isAdmin): ?><th>Pengaju</th><?php endif; ?><th>Keluhan</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td class="text-nowrap"><?= e(date('d-m-Y', strtotime($r['created_at']))) ?></td>
        <td><?= e($r['kode_inventaris'] . ' - ' . $r['nama_perangkat']) ?></td><td><?= e($r['nama_ruangan']) ?></td>
        <?php if ($isAdmin): ?><td><?= e($r['nama_lengkap']) ?></td><?php endif; ?>
        <td><?= e($r['keluhan']) ?>
          <?php if ($r['alasan_ditolak'] !== null): ?><div class="small text-danger">Alasan ditolak: <?= e($r['alasan_ditolak']) ?></div><?php endif; ?></td>
        <td><?= badge($r['status']) ?></td>
        <td class="text-nowrap">
          <?php if ($isAdmin && $r['status'] === 'Menunggu'): ?>
            <a class="btn btn-sm btn-success" href="<?= e(url('pemeliharaan/tambah.php?pengajuan=' . $r['id_pengajuan'])) ?>">Terima</a>
            <a class="btn btn-sm btn-outline-danger" href="tolak.php?id=<?= (int) $r['id_pengajuan'] ?>">Tolak</a>
          <?php elseif ($isAdmin && $r['id_pemeliharaan']): ?>
            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('pemeliharaan/edit.php?id=' . $r['id_pemeliharaan'])) ?>">Perbarui Status</a>
          <?php elseif (!$isAdmin && $r['status'] === 'Menunggu'): ?>
            <?= delete_button('pengajuan/batal.php', $r['id_pengajuan'], 'Batalkan') ?>
          <?php else: ?>-<?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="text-center text-muted">Belum ada pengajuan.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <?= pagination_links($page, $pages, $total) ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
