<?php
// Isi dashboard untuk Admin dan User. Seluruh angka diambil dari database.
$isAdmin = $user['role'] === 'admin';
$active = 'dashboard';
$useChart = true;

$kondisi = array_fill_keys(KONDISI, 0);
foreach (query('SELECT kondisi, COUNT(*) jml FROM inventaris GROUP BY kondisi') as $r) {
    $kondisi[$r['kondisi']] = (int) $r['jml'];
}
$kategori = [];
foreach (query('SELECT kategori, COUNT(*) jml FROM inventaris GROUP BY kategori ORDER BY jml DESC, kategori') as $r) {
    $kategori[$r['kategori']] = (int) $r['jml'];
}

$daftar = 'inventaris/index.php';
$tautan = [
    'Total Perangkat' => $daftar, 'Total Lokasi' => 'lokasi/index.php',
    'Kondisi Baik' => $daftar . '?kondisi=Baik', 'Rusak Ringan' => $daftar . '?kondisi=Rusak+Ringan',
    'Rusak Berat' => $daftar . '?kondisi=Rusak+Berat', 'Total Pemeliharaan' => 'pemeliharaan/index.php',
];
$stats = [
    'Total Perangkat' => array_sum($kondisi),
    'Total Lokasi'    => query('SELECT COUNT(*) FROM lokasi')->fetchColumn(),
    'Kondisi Baik'    => $kondisi['Baik'],
    'Rusak Ringan'    => $kondisi['Rusak Ringan'],
    'Rusak Berat'     => $kondisi['Rusak Berat'],
];
$stats['Total Pemeliharaan'] = query('SELECT COUNT(*) FROM pemeliharaan')->fetchColumn();

// Admin melihat semua pengajuan, User hanya miliknya.
$sqlPengajuan = 'SELECT g.created_at, i.nama_perangkat, u.nama_lengkap, ' . SQL_STATUS_PENGAJUAN . ' AS status
    FROM pengajuan g JOIN inventaris i USING (id_inventaris) JOIN users u ON u.id_user = g.id_user
    LEFT JOIN pemeliharaan p ON p.id_pemeliharaan = g.id_pemeliharaan';
$pengajuan = query($sqlPengajuan . ($isAdmin ? '' : ' WHERE g.id_user = ?') . ' ORDER BY g.id_pengajuan DESC', $isAdmin ? [] : [$user['id_user']])->fetchAll();
$jumlahStatus = array_count_values(array_column($pengajuan, 'status'));

$terbaru = query('SELECT id_inventaris, kode_inventaris, nama_perangkat, kategori, kondisi FROM inventaris ORDER BY created_at DESC, id_inventaris DESC LIMIT 5')->fetchAll();

require __DIR__ . '/header.php';
require __DIR__ . '/kelayakan.php';
?>
<div class="row g-3 mb-3">
  <?php foreach ($stats as $label => $value): ?>
    <div class="col-6 col-md-4 col-xl-2">
      <a class="card stat stat-link p-3 h-100" href="<?= e(url($tautan[$label])) ?>"><div class="text-muted small"><?= e($label) ?></div><div class="value"><?= (int) $value ?></div></a>
    </div>
  <?php endforeach; ?>
</div>

<div class="card p-3 mb-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
    <h2 class="h6 mb-0"><?= $isAdmin ? 'Pengajuan Perbaikan' : 'Pengajuan Saya' ?></h2>
    <div class="d-flex flex-wrap gap-2">
      <?php if (!$isAdmin): ?><a class="btn btn-sm btn-danger" href="<?= e(url('pengajuan/tambah.php')) ?>">+ Ajukan Perbaikan</a><?php endif; ?>
      <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('pengajuan/index.php')) ?>">Lihat semua</a>
    </div>
  </div>
  <div class="d-flex flex-wrap gap-3 mb-2">
    <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $s): ?>
      <a class="text-decoration-none" href="<?= e(url('pengajuan/index.php?status=' . $s)) ?>"><?= badge($s) ?> <strong><?= (int) ($jumlahStatus[$s] ?? 0) ?></strong></a>
    <?php endforeach; ?>
  </div>
  <div class="table-responsive"><table class="table table-sm mb-0">
    <thead><tr><th>Tanggal</th><th>Perangkat</th><?php if ($isAdmin): ?><th>Pengaju</th><?php endif; ?><th>Status</th></tr></thead>
    <tbody>
    <?php foreach (array_slice($pengajuan, 0, 3) as $r): ?>
      <tr><td><?= e(date('d-m-Y', strtotime($r['created_at']))) ?></td><td><?= e($r['nama_perangkat']) ?></td>
        <?php if ($isAdmin): ?><td><?= e($r['nama_lengkap']) ?></td><?php endif; ?><td><?= badge($r['status']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$pengajuan): ?><tr><td colspan="4" class="text-center text-muted">Belum ada pengajuan.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-7">
    <div class="card p-3"><h2 class="h6">Inventaris per Kategori</h2><div class="chart-box"><canvas id="chartKategori"></canvas></div></div>
  </div>
  <div class="col-lg-5">
    <div class="card p-3"><h2 class="h6">Inventaris per Kondisi</h2><div class="chart-box"><canvas id="chartKondisi"></canvas></div></div>
  </div>
</div>
<script type="application/json" id="chart-data"><?= json_encode(['kategori' => (object) $kategori, 'kondisi' => $kondisi, 'daftar' => url($daftar)], JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

<div class="row g-3">
  <div class="col-xl-6">
    <div class="card p-3 h-100">
      <h2 class="h6">Inventaris Terbaru</h2>
      <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Kondisi</th></tr></thead>
        <tbody>
        <?php foreach ($terbaru as $r): ?>
          <tr>
            <td><a href="<?= e(url('inventaris/detail.php?id=' . $r['id_inventaris'])) ?>"><?= e($r['kode_inventaris']) ?></a></td>
            <td><?= e($r['nama_perangkat']) ?></td><td><?= e($r['kategori']) ?></td><td><?= badge($r['kondisi']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$terbaru): ?><tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <?php
      $riwayat = query('SELECT p.id_pemeliharaan, p.tanggal_pemeliharaan, p.status, i.nama_perangkat
          FROM pemeliharaan p JOIN inventaris i USING (id_inventaris)
          ORDER BY p.tanggal_pemeliharaan DESC, p.id_pemeliharaan DESC LIMIT 5')->fetchAll(); ?>
    <div class="col-xl-6">
      <div class="card p-3 h-100">
        <h2 class="h6">Riwayat Pemeliharaan Terbaru</h2>
        <div class="table-responsive"><table class="table table-sm mb-0">
          <thead><tr><th>Tanggal</th><th>Perangkat</th><th>Status</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($riwayat as $r): ?>
            <tr>
              <td><?= e(date('d-m-Y', strtotime($r['tanggal_pemeliharaan']))) ?></td>
              <td><?= e($r['nama_perangkat']) ?></td><td><?= badge($r['status']) ?></td>
              <td><a href="<?= e(url('pemeliharaan/detail.php?id=' . $r['id_pemeliharaan'])) ?>">Detail</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$riwayat): ?><tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr><?php endif; ?>
          </tbody>
        </table></div>
      </div>
    </div>
</div>
<?php if ($isAdmin):
    $rawat = perlu_dirawat();
    $ganti = [];
    foreach (query('SELECT i.id_inventaris, i.kode_inventaris, i.nama_perangkat, i.tanggal_pengadaan, i.kondisi, ' . SQL_CORRECTIVE . ' AS perbaikan FROM inventaris i') as $r) {
        $r['k'] = hitung_kelayakan((int) substr($r['tanggal_pengadaan'], 0, 4), $r['kondisi'], (int) $r['perbaikan']);
        if ($r['k']['skor'] < 70) $ganti[] = $r;
    }
    usort($ganti, fn($a, $b) => $a['k']['skor'] <=> $b['k']['skor']); ?>
<div class="row g-3 mt-0">
  <div class="col-xl-6">
    <div class="card p-3 h-100">
      <h2 class="h6">Pengingat Pemeliharaan (<?= count($rawat) ?>)</h2>
      <p class="small text-muted">Belum ada pemeliharaan preventif selesai dalam <?= BATAS_RAWAT_BULAN ?> bulan terakhir.</p>
      <ul class="list-group list-group-flush">
        <?php foreach (array_slice($rawat, 0, 5) as $r): ?>
          <li class="list-group-item d-flex justify-content-between px-0 gap-2">
            <a href="<?= e(url('inventaris/detail.php?id=' . $r['id_inventaris'])) ?>"><?= e($r['kode_inventaris'] . ' - ' . $r['nama_perangkat']) ?></a>
            <small class="text-muted text-nowrap"><?= $r['terakhir'] ? e(date('d-m-Y', strtotime($r['terakhir']))) : 'Belum pernah' ?></small>
          </li>
        <?php endforeach; ?>
        <?php if (!$rawat): ?><li class="list-group-item px-0 text-muted">Semua perangkat terawat.</li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="col-xl-6">
    <div class="card p-3 h-100">
      <h2 class="h6">Perangkat Perlu Perhatian (<?= count($ganti) ?>)</h2>
      <p class="small text-muted">Skor kelayakan di bawah 70.</p>
      <ul class="list-group list-group-flush">
        <?php foreach (array_slice($ganti, 0, 5) as $r): ?>
          <li class="list-group-item d-flex justify-content-between px-0 gap-2">
            <a href="<?= e(url('inventaris/detail.php?id=' . $r['id_inventaris'])) ?>"><?= e($r['kode_inventaris'] . ' - ' . $r['nama_perangkat']) ?></a>
            <span><?= badge_kelayakan($r['k']) ?></span>
          </li>
        <?php endforeach; ?>
        <?php if (!$ganti): ?><li class="list-group-item px-0 text-muted">Tidak ada.</li><?php endif; ?>
      </ul>
    </div>
  </div>
</div>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
