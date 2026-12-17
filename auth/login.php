<?php
require __DIR__ . '/../includes/bootstrap.php';

if (!empty($_SESSION['id_user'])) {
    redirect('index.php');
}

$error = '';
$username = '';
$sebagai = 'user';
if (is_post()) {
    verify_csrf();
    $username = input($_POST, 'username');
    $sebagai = input($_POST, 'sebagai') === 'admin' ? 'admin' : 'user';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $row = query('SELECT id_user, password, role FROM users WHERE username = ?', [$username])->fetch();

    // Pilihan role harus cocok dengan role di database; hak akses tetap dari database.
    if ($row && password_verify($password, $row['password']) && $row['role'] === $sebagai) {
        $tujuan = $_SESSION['tujuan'] ?? '';
        session_regenerate_id(true);
        $_SESSION = ['id_user' => (int) $row['id_user']];
        flash('success', 'Login berhasil. Selamat datang!');
        // Hanya halaman detail inventaris di aplikasi ini yang boleh jadi tujuan.
        if (preg_match('#^' . preg_quote(url('inventaris/detail.php'), '#') . '\?id=\d+$#', $tujuan)) {
            header('Location: ' . $tujuan);
            exit;
        }
        redirect($row['role'] . '/dashboard.php');
    }
    $error = 'Username atau password salah untuk login sebagai ' . ucfirst($sebagai) . '.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - SIMANTIK FTI</title>
  <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body>
<div class="login-page">
  <div class="card login-card p-4">
    <h1 class="h3 text-center fw-bold mb-1">SIMANTIK FTI</h1>
    <p class="text-center text-muted small mb-4">Sistem Informasi Manajemen Inventaris Infrastruktur TI Fakultas</p>
    <?php require __DIR__ . '/../includes/alerts.php'; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="needs-validation" novalidate>
      <?= csrf_field() ?>
      <span class="form-label d-block">Login sebagai</span>
      <div class="btn-group w-100 mb-3" role="group" aria-label="Login sebagai">
        <?php foreach (['user' => 'User', 'admin' => 'Admin'] as $value => $label): ?>
          <input type="radio" class="btn-check" name="sebagai" id="sebagai-<?= $value ?>" value="<?= $value ?>"<?= $sebagai === $value ? ' checked' : '' ?>>
          <label class="btn btn-outline-primary" for="sebagai-<?= $value ?>"><?= $label ?></label>
        <?php endforeach; ?>
      </div>
      <label class="form-label" for="username">Username</label>
      <input class="form-control mb-3" id="username" name="username" value="<?= e($username) ?>" required autofocus autocomplete="username">
      <label class="form-label" for="password">Password</label>
      <input class="form-control mb-4" type="password" id="password" name="password" required autocomplete="current-password">
      <button class="btn btn-primary w-100">Masuk</button>
    </form>
  </div>
</div>
<script src="<?= e(url('assets/vendor/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
