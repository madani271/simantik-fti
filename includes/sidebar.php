<?php
$menu = [
    'dashboard'    => ['Dashboard', $user['role'] . '/dashboard.php'],
    'inventaris'   => ['Data Inventaris', 'inventaris/index.php'],
    'lokasi'       => ['Data Lokasi', 'lokasi/index.php'],
    'pemeliharaan' => ['Data Pemeliharaan', 'pemeliharaan/index.php'],
    'pengajuan'    => ['Pengajuan Perbaikan', 'pengajuan/index.php'],
    'profile'      => ['Profil Saya', 'profile/index.php'],
];
?>
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
  <div class="p-3 d-flex justify-content-between align-items-start">
    <div><div class="fs-5 fw-bold text-white">SIMANTIK FTI</div><small class="text-white-50">Inventaris Infrastruktur TI</small></div>
    <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
  </div>
  <ul class="nav flex-column px-2">
    <?php foreach ($menu as $key => [$label, $path]): ?>
      <li class="nav-item"><a class="nav-link<?= $active === $key ? ' active' : '' ?>" href="<?= e(url($path)) ?>"><?= e($label) ?></a></li>
    <?php endforeach; ?>
  </ul>
</aside>
