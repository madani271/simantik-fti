<?php
if (!isset($id)) {
    http_response_code(403);
    exit;
}
$active = 'pemeliharaan';
$fields = ['kode_pemeliharaan', 'id_inventaris', 'tanggal_pemeliharaan', 'jenis_pemeliharaan', 'deskripsi', 'teknisi', 'biaya', 'status'];
$data = $id ? find_or_404('SELECT * FROM pemeliharaan WHERE id_pemeliharaan = ?', $id) : array_fill_keys($fields, '');
$errors = [];

$inventaris = [];
foreach (query('SELECT id_inventaris, kode_inventaris, nama_perangkat FROM inventaris ORDER BY kode_inventaris') as $r) {
    $inventaris[$r['id_inventaris']] = $r['kode_inventaris'] . ' - ' . $r['nama_perangkat'];
}

// Dibuat dari pengajuan User: perangkat dan keluhan terisi otomatis.
$idPengajuan = $id ? 0 : (int) input($_GET, 'pengajuan');
$asal = null;
if ($idPengajuan) {
    $asal = find_or_404('SELECT * FROM pengajuan WHERE id_pengajuan = ?', $idPengajuan);
    if ($asal['id_pemeliharaan'] !== null || $asal['alasan_ditolak'] !== null) {
        flash('warning', 'Pengajuan ini sudah diproses.');
        redirect('pengajuan/index.php');
    }
    $data = array_merge($data, ['id_inventaris' => $asal['id_inventaris'], 'jenis_pemeliharaan' => 'Corrective',
        'deskripsi' => $asal['keluhan'], 'status' => 'Dalam Proses', 'tanggal_pemeliharaan' => date('Y-m-d'), 'biaya' => '0']);
}
// Perangkat tidak boleh berbeda dengan pengajuan yang terhubung.
$terkunci = $asal['id_inventaris'] ?? ($id ? query('SELECT id_inventaris FROM pengajuan WHERE id_pemeliharaan = ?', [$id])->fetchColumn() : false);

if (is_post()) {
    verify_csrf();
    foreach ($fields as $f) {
        $data[$f] = input($_POST, $f);
    }
    check_text($errors, $data, 'kode_pemeliharaan', 30);
    check_text($errors, $data, 'deskripsi', 2000);
    check_text($errors, $data, 'teknisi', 100);
    if (!isset($inventaris[$data['id_inventaris']])) $errors['id_inventaris'] = 'Inventaris tidak valid.';
    if ($terkunci && (int) $data['id_inventaris'] !== (int) $terkunci) $errors['id_inventaris'] = 'Perangkat harus sama dengan pengajuan perbaikannya.';
    if (!in_array($data['jenis_pemeliharaan'], JENIS, true)) $errors['jenis_pemeliharaan'] = 'Jenis tidak valid.';
    if (!in_array($data['status'], STATUS, true)) $errors['status'] = 'Status tidak valid.';
    $date = DateTime::createFromFormat('!Y-m-d', $data['tanggal_pemeliharaan']);
    if (!$date || $date->format('Y-m-d') !== $data['tanggal_pemeliharaan'] || $date->format('Y') < 1990) {
        $errors['tanggal_pemeliharaan'] = 'Tanggal tidak valid.';
    }
    if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $data['biaya'])) {
        $errors['biaya'] = 'Biaya harus angka, tidak boleh negatif.';
    }
    if (!isset($errors['kode_pemeliharaan']) && is_taken('pemeliharaan', 'kode_pemeliharaan', $data['kode_pemeliharaan'], 'id_pemeliharaan', $id)) {
        $errors['kode_pemeliharaan'] = 'Kode pemeliharaan sudah digunakan.';
    }

    if (!$errors) {
        $values = array_map(fn($f) => $data[$f], $fields);
        if ($id) {
            // Pencatat awal (id_user) tidak diubah saat edit.
            $sql = 'UPDATE pemeliharaan SET ' . implode(' = ?, ', $fields) . ' = ? WHERE id_pemeliharaan = ?';
            $values[] = $id;
        } else {
            // Pencatat diambil dari session, bukan dari form.
            $sql = 'INSERT INTO pemeliharaan (' . implode(', ', $fields) . ', id_user) VALUES (' . implode(', ', array_fill(0, count($fields) + 1, '?')) . ')';
            $values[] = $user['id_user'];
        }
        db()->beginTransaction();
        if (save($sql, $values)) {
            if ($asal) {
                $linked = query('UPDATE pengajuan SET id_pemeliharaan = ? WHERE id_pengajuan = ? AND id_pemeliharaan IS NULL AND alasan_ditolak IS NULL',
                    [db()->lastInsertId(), $idPengajuan])->rowCount();
                if (!$linked) {
                    db()->rollBack();
                    flash('warning', 'Pengajuan ini sudah diproses.');
                    redirect('pengajuan/index.php');
                }
            }
            db()->commit();
            flash('success', 'Data pemeliharaan berhasil disimpan.');
            redirect($asal ? 'pengajuan/index.php' : 'pemeliharaan/index.php');
        }
        db()->rollBack();
    }
}

$title = $id ? 'Edit Pemeliharaan' : 'Tambah Pemeliharaan';
require __DIR__ . '/../includes/header.php';
?>
<div class="card p-3 p-md-4">
  <form method="post" class="row g-3 needs-validation" novalidate>
    <?= csrf_field() ?>
    <?= field('kode_pemeliharaan', 'Kode Pemeliharaan', $data, $errors, 'required maxlength="30"') ?>
    <?= select_field('id_inventaris', 'Perangkat', $inventaris, $data, $errors) ?>
    <?= field('tanggal_pemeliharaan', 'Tanggal Pemeliharaan', $data, $errors, 'required', 'date') ?>
    <?= select_field('jenis_pemeliharaan', 'Jenis', JENIS, $data, $errors) ?>
    <?= field('teknisi', 'Teknisi', $data, $errors, 'required maxlength="100"') ?>
    <?= field('biaya', 'Biaya (Rp)', $data, $errors, 'required min="0" step="0.01"', 'number') ?>
    <?= select_field('status', 'Status', STATUS, $data, $errors) ?>
    <?= field('deskripsi', 'Deskripsi', $data, $errors, 'required maxlength="2000"', 'textarea', 'col-12') ?>
    <div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-outline-secondary" href="index.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
