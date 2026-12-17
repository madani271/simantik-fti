<?php
// Dipakai oleh tambah.php dan edit.php. $id = 0 berarti tambah data.
if (!isset($id)) {
    http_response_code(403);
    exit;
}
$active = 'inventaris';
$fields = ['kode_inventaris', 'nama_perangkat', 'kategori', 'merek', 'model', 'nomor_seri', 'tanggal_pengadaan', 'id_lokasi', 'kondisi', 'keterangan'];
$data = $id ? find_or_404('SELECT * FROM inventaris WHERE id_inventaris = ?', $id) : array_fill_keys($fields, '');
$errors = [];
$lokasi = lokasi_options();

if (is_post()) {
    verify_csrf();
    foreach ($fields as $f) {
        $data[$f] = input($_POST, $f);
    }
    check_text($errors, $data, 'kode_inventaris', 30);
    check_text($errors, $data, 'nama_perangkat', 100);
    check_text($errors, $data, 'merek', 50);
    check_text($errors, $data, 'model', 100);
    check_text($errors, $data, 'nomor_seri', 100, false);
    check_text($errors, $data, 'keterangan', 2000, false);
    if (!in_array($data['kategori'], KATEGORI, true)) $errors['kategori'] = 'Kategori tidak valid.';
    if (!in_array($data['kondisi'], KONDISI, true)) $errors['kondisi'] = 'Kondisi tidak valid.';
    if (!isset($lokasi[$data['id_lokasi']])) $errors['id_lokasi'] = 'Lokasi tidak valid.';
    if (!valid_date($data['tanggal_pengadaan']) || $data['tanggal_pengadaan'] > date('Y-m-d')) {
        $errors['tanggal_pengadaan'] = 'Tanggal harus valid, sejak 1990 dan tidak melebihi hari ini.';
    }
    if (!isset($errors['kode_inventaris']) && is_taken('inventaris', 'kode_inventaris', $data['kode_inventaris'], 'id_inventaris', $id)) {
        $errors['kode_inventaris'] = 'Kode inventaris sudah digunakan.';
    }

    if (!$errors) {
        $values = array_map(fn($f) => $data[$f], $fields);
        $sql = $id
            ? 'UPDATE inventaris SET ' . implode(' = ?, ', $fields) . ' = ? WHERE id_inventaris = ?'
            : 'INSERT INTO inventaris (' . implode(', ', $fields) . ') VALUES (' . implode(', ', array_fill(0, count($fields), '?')) . ')';
        if ($id) $values[] = $id;
        if (save($sql, $values)) {
            flash('success', 'Data inventaris berhasil disimpan.');
            redirect('inventaris/index.php');
        }
    }
}

$title = $id ? 'Edit Inventaris' : 'Tambah Inventaris';
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4">
  <?php if (!$lokasi): ?><div class="alert alert-warning">Belum ada lokasi. Tambahkan lokasi terlebih dahulu.</div><?php endif; ?>
  <form method="post" class="row g-3 needs-validation" novalidate>
    <?= csrf_field() ?>
    <?= field('kode_inventaris', 'Kode Inventaris', $data, $errors, 'required maxlength="30"') ?>
    <?= field('nama_perangkat', 'Nama Perangkat', $data, $errors, 'required maxlength="100"') ?>
    <?= select_field('kategori', 'Kategori', KATEGORI, $data, $errors) ?>
    <?= field('merek', 'Merek', $data, $errors, 'required maxlength="50"') ?>
    <?= field('model', 'Model/Tipe', $data, $errors, 'required maxlength="100"') ?>
    <?= field('nomor_seri', 'Nomor Seri', $data, $errors, 'maxlength="100"') ?>
    <?= field('tanggal_pengadaan', 'Tanggal Pengadaan', $data, $errors, 'required min="1990-01-01" max="' . date('Y-m-d') . '"', 'date') ?>
    <?= select_field('id_lokasi', 'Lokasi', $lokasi, $data, $errors) ?>
    <?= select_field('kondisi', 'Kondisi', KONDISI, $data, $errors) ?>
    <?= field('keterangan', 'Keterangan', $data, $errors, 'maxlength="2000"', 'textarea', 'col-12') ?>
    <div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-outline-secondary" href="index.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
