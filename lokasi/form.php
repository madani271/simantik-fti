<?php
if (!isset($id)) {
    http_response_code(403);
    exit;
}
$active = 'lokasi';
$fields = ['kode_lokasi', 'nama_gedung', 'nama_ruangan', 'lantai', 'penanggung_jawab', 'deskripsi'];
$data = $id ? find_or_404('SELECT * FROM lokasi WHERE id_lokasi = ?', $id) : array_fill_keys($fields, '');
$errors = [];

if (is_post()) {
    verify_csrf();
    foreach ($fields as $f) {
        $data[$f] = input($_POST, $f);
    }
    check_text($errors, $data, 'kode_lokasi', 20);
    check_text($errors, $data, 'nama_gedung', 100);
    check_text($errors, $data, 'nama_ruangan', 100);
    check_text($errors, $data, 'penanggung_jawab', 100);
    check_text($errors, $data, 'deskripsi', 2000, false);
    if (filter_var($data['lantai'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -5, 'max_range' => 100]]) === false) {
        $errors['lantai'] = 'Lantai harus berupa angka antara -5 dan 100.';
    }
    if (!isset($errors['kode_lokasi']) && is_taken('lokasi', 'kode_lokasi', $data['kode_lokasi'], 'id_lokasi', $id)) {
        $errors['kode_lokasi'] = 'Kode lokasi sudah digunakan.';
    }

    if (!$errors) {
        $values = array_map(fn($f) => $data[$f], $fields);
        $sql = $id
            ? 'UPDATE lokasi SET ' . implode(' = ?, ', $fields) . ' = ? WHERE id_lokasi = ?'
            : 'INSERT INTO lokasi (' . implode(', ', $fields) . ') VALUES (?, ?, ?, ?, ?, ?)';
        if ($id) $values[] = $id;
        if (save($sql, $values)) {
            flash('success', 'Data lokasi berhasil disimpan.');
            redirect('lokasi/index.php');
        }
    }
}

$title = $id ? 'Edit Lokasi' : 'Tambah Lokasi';
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4">
  <form method="post" class="row g-3 needs-validation" novalidate>
    <?= csrf_field() ?>
    <?= field('kode_lokasi', 'Kode Lokasi', $data, $errors, 'required maxlength="20"') ?>
    <?= field('nama_gedung', 'Nama Gedung', $data, $errors, 'required maxlength="100"') ?>
    <?= field('nama_ruangan', 'Nama Ruangan', $data, $errors, 'required maxlength="100"') ?>
    <?= field('lantai', 'Lantai', $data, $errors, 'required min="-5" max="100"', 'number') ?>
    <?= field('penanggung_jawab', 'Penanggung Jawab', $data, $errors, 'required maxlength="100"') ?>
    <?= field('deskripsi', 'Deskripsi', $data, $errors, 'maxlength="2000"', 'textarea', 'col-12') ?>
    <div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-outline-secondary" href="index.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
