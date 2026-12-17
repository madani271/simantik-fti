<?php
require __DIR__ . '/../includes/auth_check.php';
$title = 'Ubah Password';
$active = 'profile';
$errors = [];

if (is_post()) {
    verify_csrf();
    $get = fn(string $k): string => isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '';
    $hash = query('SELECT password FROM users WHERE id_user = ?', [$user['id_user']])->fetchColumn();
    $new = $get('password_baru');

    if (!password_verify($get('password_lama'), $hash)) {
        $errors['password_lama'] = 'Password lama salah.';
    }
    if (strlen($new) < 8 || strlen($new) > 72) {
        $errors['password_baru'] = 'Password baru harus 8-72 karakter.';
    }
    if ($new !== $get('konfirmasi')) {
        $errors['konfirmasi'] = 'Konfirmasi password tidak sama.';
    }
    if (!$errors) {
        query('UPDATE users SET password = ? WHERE id_user = ?', [password_hash($new, PASSWORD_DEFAULT), $user['id_user']]);
        session_regenerate_id(true);
        flash('success', 'Password berhasil diubah.');
        redirect('profile/index.php');
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-4" style="max-width:520px">
  <form method="post" class="row g-3 needs-validation" novalidate>
    <?= csrf_field() ?>
    <?= field('password_lama', 'Password Lama', [], $errors, 'required autocomplete="current-password"', 'password', 'col-12') ?>
    <?= field('password_baru', 'Password Baru (min. 8 karakter)', [], $errors, 'required minlength="8" maxlength="72" autocomplete="new-password"', 'password', 'col-12') ?>
    <?= field('konfirmasi', 'Konfirmasi Password Baru', [], $errors, 'required minlength="8" maxlength="72" autocomplete="new-password"', 'password', 'col-12') ?>
    <div class="col-12"><button class="btn btn-primary">Ubah Password</button> <a class="btn btn-outline-secondary" href="index.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
