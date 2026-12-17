<?php
// Inisialisasi umum: session, koneksi, dan fungsi bantu.
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_name('SIMANTIKSESS');
    session_start();
}

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

const KATEGORI = ['Komputer', 'Laptop', 'Printer', 'Monitor', 'Server', 'Router', 'Switch', 'Access Point', 'Perangkat Jaringan Lainnya'];
const KONDISI  = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
const JENIS    = ['Preventive', 'Corrective'];
const STATUS   = ['Selesai', 'Dalam Proses', 'Tertunda'];
const PER_PAGE = 10;

/** URL dasar aplikasi, otomatis (localhost/simantik-fti, simantik-fti.test, atau php -S). */
function url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $root   = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
        $file   = str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME']));
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $rel    = substr($file, strlen($root));
        $base   = rtrim(substr($script, 0, max(0, strlen($script) - strlen($rel))), '/');
    }
    return $base . '/' . ltrim($path, '/');
}

function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Ambil input sebagai string (array dari manipulasi URL/form diabaikan). */
function input(array $source, string $key): string
{
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : '';
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (!hash_equals(csrf_token(), input($_POST, 'csrf_token'))) {
        abort(403, 'Sesi formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [$type, $message];
}

function abort(int $code, string $message): never
{
    http_response_code($code);
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>SIMANTIK FTI</title><link rel="stylesheet" href="' . e(url('assets/vendor/bootstrap.min.css')) . '">'
        . '<div class="container py-5 text-center"><h1>' . $code . '</h1><p>' . e($message) . '</p>'
        . '<a class="btn btn-primary" href="' . e(url('index.php')) . '">Kembali</a></div></html>';
    exit;
}

function query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function find_or_404(string $sql, int $id): array
{
    $row = query($sql, [$id])->fetch();
    if (!$row) {
        abort(404, 'Data tidak ditemukan.');
    }
    return $row;
}

function like(string $keyword): string
{
    return '%' . addcslashes($keyword, '%_\\') . '%';
}

/** Hitung data untuk pagination: [halaman, total halaman, offset]. */
function paginate(int $total): array
{
    $pages = max(1, (int) ceil($total / PER_PAGE));
    $page  = min($pages, max(1, (int) input($_GET, 'page')));
    return [$page, $pages, ($page - 1) * PER_PAGE];
}

function pagination_links(int $page, int $pages, int $total): string
{
    $html = '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2"><small class="text-muted">Total ' . $total . ' data</small>';
    if ($pages > 1) {
        $html .= '<ul class="pagination pagination-sm mb-0 flex-wrap">';
        for ($i = 1; $i <= $pages; $i++) {
            $html .= '<li class="page-item' . ($i === $page ? ' active' : '') . '"><a class="page-link" href="?'
                . e(http_build_query(array_merge($_GET, ['page' => $i]))) . '">' . $i . '</a></li>';
        }
        $html .= '</ul>';
    }
    return $html . '</div>';
}

function badge(string $value): string
{
    $color = [
        'Baik' => 'success', 'Selesai' => 'success',
        'Rusak Ringan' => 'warning', 'Dalam Proses' => 'warning',
        'Rusak Berat' => 'danger', 'Tertunda' => 'secondary',
        'Menunggu' => 'secondary', 'Diproses' => 'warning', 'Ditolak' => 'danger',
        'Preventive' => 'info', 'Corrective' => 'primary',
    ][$value] ?? 'secondary';
    return '<span class="badge text-bg-' . $color . '">' . e($value) . '</span>';
}

function options(array $items, string $selected, string $placeholder = ''): string
{
    $html = $placeholder === '' ? '' : '<option value="">' . e($placeholder) . '</option>';
    foreach ($items as $value => $label) {
        if (is_int($value) && array_is_list($items)) {
            $value = $label;
        }
        $html .= '<option value="' . e($value) . '"' . ((string) $value === $selected ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $html;
}

function lokasi_options(): array
{
    $out = [];
    foreach (query('SELECT id_lokasi, nama_gedung, nama_ruangan FROM lokasi ORDER BY nama_gedung, nama_ruangan') as $r) {
        $out[$r['id_lokasi']] = $r['nama_ruangan'] . ' - ' . $r['nama_gedung'];
    }
    return $out;
}

/** Input teks/angka/tanggal beserta pesan galat. */
function field(string $name, string $label, array $data, array $errors, string $attr = 'required', string $type = 'text', string $col = 'col-md-6'): string
{
    $invalid = isset($errors[$name]) ? ' is-invalid' : '';
    $value   = $type === 'password' ? '' : ($data[$name] ?? '');
    $control = $type === 'textarea'
        ? '<textarea class="form-control' . $invalid . '" id="' . $name . '" name="' . $name . '" rows="3" ' . $attr . '>' . e($value) . '</textarea>'
        : '<input type="' . $type . '" class="form-control' . $invalid . '" id="' . $name . '" name="' . $name . '" value="' . e($value) . '" ' . $attr . '>';
    return '<div class="' . $col . '"><label class="form-label" for="' . $name . '">' . e($label) . '</label>' . $control
        . '<div class="invalid-feedback">' . e($errors[$name] ?? 'Isian ini wajib diisi dengan benar.') . '</div></div>';
}

function select_field(string $name, string $label, array $items, array $data, array $errors, string $col = 'col-md-6'): string
{
    $invalid = isset($errors[$name]) ? ' is-invalid' : '';
    return '<div class="' . $col . '"><label class="form-label" for="' . $name . '">' . e($label) . '</label>'
        . '<select class="form-select' . $invalid . '" id="' . $name . '" name="' . $name . '" required>'
        . options($items, (string) ($data[$name] ?? ''), '-- Pilih --') . '</select>'
        . '<div class="invalid-feedback">' . e($errors[$name] ?? 'Silakan pilih salah satu.') . '</div></div>';
}

/** Validasi panjang teks dan kewajiban isi. */
function check_text(array &$errors, array $data, string $name, int $max, bool $required = true): void
{
    if ($data[$name] === '') {
        if ($required) {
            $errors[$name] = 'Wajib diisi.';
        }
    } elseif (mb_strlen($data[$name]) > $max) {
        $errors[$name] = "Maksimal $max karakter.";
    }
}

function valid_date(string $value): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value && $value >= '1990-01-01';
}

/** Status pengajuan dihitung dari data, sehingga selalu sinkron dengan pemeliharaan. */
const SQL_STATUS_PENGAJUAN = "CASE WHEN g.alasan_ditolak IS NOT NULL THEN 'Ditolak' WHEN g.id_pemeliharaan IS NULL THEN 'Menunggu'
    WHEN p.status = 'Selesai' THEN 'Selesai' ELSE 'Diproses' END";

/** Cek keunikan nilai. $table/$column/$pk hanya boleh berasal dari kode, bukan input. */
function is_taken(string $table, string $column, string $value, string $pk, int $ignoreId = 0): bool
{
    return (bool) query("SELECT 1 FROM $table WHERE $column = ? AND $pk <> ?", [$value, $ignoreId])->fetch();
}

/** Jalankan penyimpanan; tangani pelanggaran constraint (misal input bersamaan). */
function save(string $sql, array $params): bool
{
    try {
        query($sql, $params);
        return true;
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            flash('danger', 'Data gagal disimpan: kode sudah dipakai atau relasi tidak valid.');
            return false;
        }
        throw $e;
    }
}

/** Proses hapus yang aman (POST + CSRF, relasi dijaga foreign key). */
function delete_row(string $sql, string $backTo, string $blockedMessage): never
{
    if (!is_post()) {
        abort(405, 'Metode tidak diizinkan.');
    }
    verify_csrf();
    try {
        $count = query($sql, [(int) input($_POST, 'id')])->rowCount();
        flash($count ? 'success' : 'danger', $count ? 'Data berhasil dihapus.' : 'Data tidak ditemukan.');
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        flash('danger', $blockedMessage);
    }
    redirect($backTo);
}

function delete_button(string $action, int|string $id, string $label = 'Hapus'): string
{
    return '<form method="post" action="' . e(url($action)) . '" class="d-inline" data-confirm="Yakin ingin menghapus data ini?">'
        . csrf_field() . '<input type="hidden" name="id" value="' . (int) $id . '">'
        . '<button class="btn btn-sm btn-outline-danger">' . e($label) . '</button></form>';
}
