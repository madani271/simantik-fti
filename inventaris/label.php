<?php
// Cetak label QR: satu perangkat (?id=) atau seluruh perangkat.
require __DIR__ . '/../includes/role_check.php';
require_role('admin');
require __DIR__ . '/../config/app.php';

$id = (int) input($_GET, 'id');
$rows = query('SELECT i.id_inventaris, i.kode_inventaris, i.nama_perangkat, l.nama_ruangan FROM inventaris i JOIN lokasi l USING (id_lokasi)'
    . ($id ? ' WHERE i.id_inventaris = ?' : '') . ' ORDER BY i.kode_inventaris', $id ? [$id] : [])->fetchAll();
if (!$rows) {
    abort(404, 'Data tidak ditemukan.');
}
// Host dari browser hanya dipakai bila berformat wajar.
$host = preg_match('/^[A-Za-z0-9.\-\[\]:]+$/', $_SERVER['HTTP_HOST'] ?? '') ? $_SERVER['HTTP_HOST'] : 'localhost';
$base = APP_URL !== '' ? rtrim(APP_URL, '/') : (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $host . rtrim(url(''), '/');

$title = 'Label QR Inventaris';
$active = 'inventaris';
$useQr = true;
require __DIR__ . '/../includes/header.php';
?>
<?php if (preg_match('#//(localhost|127\.|[^/]*\.test)#', $base)): ?>
  <div class="alert alert-warning no-print">QR ini mengarah ke alamat lokal sehingga belum bisa dibuka dari HP. Isi <code>APP_URL</code> di <code>config/app.php</code> dengan IP laptop.</div>
<?php endif; ?>
<div class="mb-3 no-print">
  <button type="button" class="btn btn-primary" id="cetak">Cetak</button>
  <a class="btn btn-outline-secondary" href="index.php">Kembali</a>
</div>
<div class="labels">
  <?php foreach ($rows as $r): ?>
    <div class="qr-label">
      <div class="qr" data-url="<?= e($base . '/inventaris/detail.php?id=' . $r['id_inventaris']) ?>"></div>
      <div class="fw-bold"><?= e($r['kode_inventaris']) ?></div>
      <div class="small"><?= e($r['nama_perangkat']) ?></div>
      <div class="small text-muted"><?= e($r['nama_ruangan']) ?></div>
      <div class="small text-muted">SIMANTIK FTI</div>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
