<?php
// Skor kelayakan perangkat (aturan sederhana, bukan machine learning).
const BATAS_RAWAT_BULAN = 6;

function hitung_kelayakan(int $tahun, string $kondisi, int $jumlahCorrective): array
{
    $potonganUmur = min(40, max(0, (int) date('Y') - $tahun) * 6);
    $potonganKondisi = ['Baik' => 0, 'Rusak Ringan' => 25, 'Rusak Berat' => 60][$kondisi] ?? 0;
    $potonganPerbaikan = min(30, $jumlahCorrective * 10);
    $skor = max(0, 100 - $potonganUmur - $potonganKondisi - $potonganPerbaikan);
    [$label, $warna] = $skor >= 70 ? ['Layak', 'success'] : ($skor >= 40 ? ['Pantau', 'warning'] : ['Usulkan Ganti', 'danger']);

    return compact('skor', 'label', 'warna', 'potonganUmur', 'potonganKondisi', 'potonganPerbaikan');
}

function badge_kelayakan(array $k): string
{
    return '<span class="badge text-bg-' . $k['warna'] . '">' . (int) $k['skor'] . ' - ' . e($k['label']) . '</span>';
}

/** Potongan SQL: jumlah perbaikan (Corrective) per perangkat dengan alias i. */
const SQL_CORRECTIVE = "(SELECT COUNT(*) FROM pemeliharaan c WHERE c.id_inventaris = i.id_inventaris AND c.jenis_pemeliharaan = 'Corrective')";

/** Perangkat yang belum dirawat (Preventive selesai) dalam BATAS_RAWAT_BULAN terakhir. */
function perlu_dirawat(): array
{
    $batas = date('Y-m-d', strtotime('-' . BATAS_RAWAT_BULAN . ' months'));
    return query("SELECT i.id_inventaris, i.kode_inventaris, i.nama_perangkat, MAX(p.tanggal_pemeliharaan) AS terakhir
        FROM inventaris i
        LEFT JOIN pemeliharaan p ON p.id_inventaris = i.id_inventaris AND p.jenis_pemeliharaan = 'Preventive' AND p.status = 'Selesai'
        WHERE YEAR(i.tanggal_pengadaan) < ?
        GROUP BY i.id_inventaris, i.kode_inventaris, i.nama_perangkat
        HAVING terakhir IS NULL OR terakhir < ?
        ORDER BY terakhir, i.kode_inventaris", [(int) date('Y'), $batas])->fetchAll();
}
