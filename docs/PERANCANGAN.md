# Tahap 1 - Analisis dan Perancangan SIMANTIK FTI
Diagram memakai Mermaid. Di VS Code pasang ekstensi "Markdown Preview Mermaid Support", lalu tekan Ctrl+Shift+V.

## 1. Ringkasan Kebutuhan
- Ruang lingkup: perangkat infrastruktur TI di lingkungan FTI saja, berbasis web.
- Aktor: **Admin** (mengelola data) dan **User** (hanya melihat). Keduanya mengelola profil sendiri.
- Modul: Inventaris, Lokasi, Pemeliharaan, Profile.
- Nonfungsional: keamanan (hashing, session, CSRF, prepared statement, escaping), responsif, bahasa Indonesia, berjalan di Laragon.
- Di luar lingkup: peminjaman, pengadaan, QR Code, API eksternal, GPS, notifikasi eksternal, ML, integrasi sistem lain.

## 2. Arsitektur Aplikasi
```mermaid
flowchart LR
  B[Browser] -->|HTTP| A[Apache - Laragon]
  A --> P[Halaman PHP]
  P --> G[Guard: auth_check dan role_check]
  G --> L[Validasi, CSRF, logika]
  L -->|PDO prepared| D[(MySQL simantik_fti)]
  L --> V[Tampilan Bootstrap 5 + Chart.js]
```

## 3. Use Case Diagram
```mermaid
flowchart LR
  Admin((Admin))
  User((User))
  subgraph SIMANTIK FTI
    U1([Login / Logout])
    U2([Lihat Dashboard])
    U3([Lihat Inventaris, Lokasi, Pemeliharaan])
    U4([Kelola Profil Sendiri])
    U5([Kelola Inventaris])
    U6([Kelola Lokasi])
    U7([Kelola Pemeliharaan])
  end
  Admin --- U1 & U2 & U3 & U4 & U5 & U6 & U7
  User --- U1 & U2 & U3 & U4
```

## 4. Flowchart
### Login
```mermaid
flowchart TD
  S([Mulai]) --> F[Isi username dan password]
  F --> C{Token CSRF valid?}
  C -- Tidak --> X[Tolak]
  C -- Ya --> V{password_verify cocok?}
  V -- Tidak --> E[Pesan gagal] --> F
  V -- Ya --> R[session_regenerate_id] --> Q{Role}
  Q -- admin --> DA[Dashboard Admin]
  Q -- user --> DU[Dashboard User]
```
### Proses utama (CRUD)
```mermaid
flowchart TD
  A[Permintaan halaman] --> L{Sudah login?}
  L -- Tidak --> LG[Ke halaman login]
  L -- Ya --> W{Aksi ubah data?}
  W -- Tidak --> T[Tampilkan data]
  W -- Ya --> R{Role admin?}
  R -- Tidak --> F[403]
  R -- Ya --> C{CSRF dan input valid?}
  C -- Tidak --> E[Pesan galat]
  C -- Ya --> D[Simpan atau hapus via PDO]
  D --> N[Notifikasi sukses atau gagal]
```
Profil: semua role boleh mengubah, tetapi hanya akun miliknya (ID dari session).

## 5. ERD
```mermaid
erDiagram
  lokasi ||--o{ inventaris : menempati
  inventaris ||--o{ pemeliharaan : memiliki
  users ||--o{ pemeliharaan : mencatat
  users { int id_user PK
    string nama_lengkap
    string username UK
    string email UK
    string password
    enum role
    string foto_profil
    timestamp created_at
    timestamp updated_at }
  lokasi { int id_lokasi PK
    string kode_lokasi UK
    string nama_gedung
    string nama_ruangan
    int lantai
    string penanggung_jawab
    text deskripsi
    timestamp created_at
    timestamp updated_at }
  inventaris { int id_inventaris PK
    string kode_inventaris UK
    string nama_perangkat
    string kategori
    string merek
    string model
    string nomor_seri
    int tahun_pengadaan
    int id_lokasi FK
    enum kondisi
    text keterangan
    timestamp created_at
    timestamp updated_at }
  pemeliharaan { int id_pemeliharaan PK
    string kode_pemeliharaan UK
    int id_inventaris FK
    int id_user FK
    date tanggal_pemeliharaan
    enum jenis_pemeliharaan
    text deskripsi
    string teknisi
    decimal biaya
    enum status
    timestamp created_at
    timestamp updated_at }
```

## 6. Relasi Database
| Relasi | Kardinalitas | Aturan |
|---|---|---|
| lokasi - inventaris | 1:N | ON DELETE RESTRICT: lokasi terpakai tidak bisa dihapus |
| inventaris - pemeliharaan | 1:N | ON DELETE RESTRICT: perangkat berriwayat tidak bisa dihapus |
| users - pemeliharaan | 1:N | ON DELETE RESTRICT: pencatat tetap tercatat |

## 7. Struktur Folder
```
simantik-fti/
  config/        koneksi database
  auth/          login, logout
  admin/  user/  dashboard per role
  inventaris/  lokasi/  pemeliharaan/   modul CRUD
  profile/       profil, edit, ubah password
  includes/      fungsi bantu, guard, layout
  assets/        css, js, vendor (Bootstrap, Chart.js)
  uploads/profile/
  database/      database.sql, seed.sql
  docs/
```
Modul CRUD diletakkan di luar folder `admin/` (penyesuaian dari contoh struktur) agar halaman daftar dan detail dipakai Admin dan User tanpa duplikasi. `tambah`, `edit`, dan `hapus` tetap dikunci `require_role('admin')`.

## 8. Rancangan Navigasi
| Menu | Admin | User |
|---|---|---|
| Dashboard | Ya | Ya (ringkas) |
| Data Inventaris / Lokasi / Pemeliharaan | CRUD | Lihat saja |
| Profil Saya, Edit, Ubah Password | Ya | Ya |
| Logout (navbar) | Ya | Ya |

## 9. Wireframe
```
LOGIN                          DASHBOARD
+----------------------+       +---------+--------------------------------+
|     SIMANTIK FTI     |       | SIMANTIK| navbar              [Nama v]   |
|  Username [_______]  |       | Dashb.  | [Total][Lokasi][Baik][RR][RB]  |
|  Password [_______]  |       | Invent. | [Grafik kategori][Grafik kond.]|
|      [  Masuk  ]     |       | Lokasi  | [Inventaris baru][Pemeliharaan]|
+----------------------+       | Pemelih.|                                |
                               +---------+--------------------------------+
DAFTAR DATA                                FORM TAMBAH / EDIT
+---------+---------------------------+    +---------+------------------------+
| sidebar | Judul                     |    | sidebar | Judul                  |
|         | [Cari][Filter..][Cari]    |    |         | [Field ]   [Field ]    |
|         | [+ Tambah] (Admin)        |    |         | [Field ]   [Field ]    |
|         | Tabel      [Detail|Edit|X]|    |         | [Keterangan          ] |
|         | Total      < 1 2 3 >      |    |         | [Simpan] [Batal]       |
+---------+---------------------------+    +---------+------------------------+
```

## 10. Modul Pengajuan Perbaikan
Tabel `pengajuan`: id_pengajuan (PK), id_inventaris (FK), id_user (FK pengaju), keluhan, alasan_ditolak, id_pemeliharaan (FK, unik, boleh kosong), created_at, updated_at.
Status tidak disimpan, melainkan dihitung: ada alasan = Ditolak; belum ada pemeliharaan = Menunggu; pemeliharaan Selesai = Selesai; selain itu Diproses.
```mermaid
flowchart LR
  A[User ajukan] --> M[Menunggu]
  M -->|Admin tolak| T[Ditolak]
  M -->|Admin terima dan catat pemeliharaan| P[Diproses]
  P -->|Status pemeliharaan Selesai| S[Selesai]
```
Inventaris memakai `tanggal_pengadaan` (DATE) menggantikan tahun pengadaan.
