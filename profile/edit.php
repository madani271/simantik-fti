<?php
// Hanya mengubah akun yang sedang login (ID dari session). Role tidak pernah diubah.
require __DIR__ . '/../includes/auth_check.php';
$title = 'Edit Profil';
$active = 'profile';
$id = (int) $user['id_user'];
$data = $user;
$errors = [];

if (is_post()) {
    verify_csrf();
    foreach (['nama_lengkap', 'username', 'email'] as $f) {
        $data[$f] = input($_POST, $f);
    }
    check_text($errors, $data, 'nama_lengkap', 100);
    if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $data['username'])) {
        $errors['username'] = 'Username 3-50 karakter: huruf, angka, titik, atau garis bawah.';
    } elseif (is_taken('users', 'username', $data['username'], 'id_user', $id)) {
        $errors['username'] = 'Username sudah digunakan.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 100) {
        $errors['email'] = 'Email tidak valid.';
    } elseif (is_taken('users', 'email', $data['email'], 'id_user', $id)) {
        $errors['email'] = 'Email sudah digunakan.';
    }

    // Validasi foto: ukuran, isi file benar-benar gambar, nama file diacak.
    $foto = $user['foto_profil'];
    $file = $_FILES['foto'] ?? null;
    $ext = null;
    if ($file && !is_array($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
        $ext = $info ? (['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime']] ?? null) : null;
        if (!$ext || $file['size'] > 2 * 1024 * 1024) {
            $errors['foto'] = 'Foto harus JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.';
        }
    }

    if (!$errors) {
        $dir = __DIR__ . '/../uploads/profile/';
        if ($ext) {
            $foto = bin2hex(random_bytes(16)) . '.' . $ext;
            if (!move_uploaded_file($file['tmp_name'], $dir . $foto)) {
                $foto = $user['foto_profil'];
                flash('warning', 'Foto gagal disimpan. Periksa izin folder uploads/profile.');
            }
        }
        if (save('UPDATE users SET nama_lengkap = ?, username = ?, email = ?, foto_profil = ? WHERE id_user = ?',
            [$data['nama_lengkap'], $data['username'], $data['email'], $foto, $id])) {
            if ($user['foto_profil'] && $user['foto_profil'] !== $foto) {
                @unlink($dir . basename($user['foto_profil']));
            }
            flash('success', 'Profil berhasil diperbarui.');
            redirect('profile/index.php');
        }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-4">
  <form method="post" enctype="multipart/form-data" class="row g-3 needs-validation" novalidate>
    <?= csrf_field() ?>
    <?= field('nama_lengkap', 'Nama Lengkap', $data, $errors, 'required maxlength="100"') ?>
    <?= field('username', 'Username', $data, $errors, 'required minlength="3" maxlength="50" pattern="[A-Za-z0-9_.]+"') ?>
    <?= field('email', 'Email', $data, $errors, 'required maxlength="100"', 'email') ?>
    <div class="col-md-6"><label class="form-label">Role</label><input class="form-control" value="<?= e(ucfirst($user['role'])) ?>" disabled></div>
    <div class="col-md-6">
      <label class="form-label" for="foto">Foto Profil (opsional, maks. 2 MB)</label>
      <input type="file" class="form-control<?= isset($errors['foto']) ? ' is-invalid' : '' ?>" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
      <div class="invalid-feedback"><?= e($errors['foto'] ?? '') ?></div>
    </div>
    <div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-outline-secondary" href="index.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
