<nav class="navbar bg-white border-bottom px-3 sticky-top">
  <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu">&#9776;</button>
  <span class="d-none d-md-inline text-muted small">Sistem Informasi Manajemen Inventaris Infrastruktur TI Fakultas</span>
  <div class="dropdown ms-auto">
    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
      <?php if ($user['foto_profil']): ?>
        <img class="avatar" src="<?= e(url('uploads/profile/' . $user['foto_profil'])) ?>" alt="">
      <?php endif; ?>
      <span class="text-truncate name"><?= e($user['nama_lengkap']) ?></span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><span class="dropdown-item-text small text-muted">Role: <?= e(ucfirst($user['role'])) ?></span></li>
      <li><a class="dropdown-item" href="<?= e(url('profile/index.php')) ?>">Profil Saya</a></li>
      <li><hr class="dropdown-divider"></li>
      <li>
        <form method="post" action="<?= e(url('auth/logout.php')) ?>">
          <?= csrf_field() ?><button class="dropdown-item text-danger">Logout</button>
        </form>
      </li>
    </ul>
  </div>
</nav>
