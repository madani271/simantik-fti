<?php
require __DIR__ . '/../includes/auth_check.php';
$title = 'Profil Saya';
$active = 'profile';
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-4">
  <div class="mb-3">
    <?php if ($user['foto_profil']): ?>
      <img class="avatar-lg" src="<?= e(url('uploads/profile/' . $user['foto_profil'])) ?>" alt="Foto profil">
    <?php else: ?><span class="text-muted">Belum ada foto profil.</span><?php endif; ?>
  </div>
  <dl class="row">
    <dt class="col-sm-3">Nama Lengkap</dt><dd class="col-sm-9"><?= e($user['nama_lengkap']) ?></dd>
    <dt class="col-sm-3">Username</dt><dd class="col-sm-9"><?= e($user['username']) ?></dd>
    <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= e($user['email']) ?></dd>
    <dt class="col-sm-3">Role</dt><dd class="col-sm-9"><?= e(ucfirst($user['role'])) ?></dd>
  </dl>
  <div><a class="btn btn-primary" href="edit.php">Edit Profil</a> <a class="btn btn-outline-primary" href="change-password.php">Ubah Password</a></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
