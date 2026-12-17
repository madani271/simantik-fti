# SIMANTIK FTI
Sistem Informasi Manajemen Inventaris Infrastruktur Teknologi Informasi Fakultas.
PHP Native, PDO, MySQL, Bootstrap 5, Chart.js. Aset sudah disertakan (bisa tanpa internet).

> Semua data contoh adalah **data simulasi**, bukan data resmi FTI.

## Yang dibutuhkan
Laragon (Apache, MySQL, PHP 8.1 atau lebih baru) dan VS Code.

## Cara menjalankan
1. Ekstrak ZIP, letakkan folder `simantik-fti` di `C:\laragon\www\` sehingga ada file `C:\laragon\www\simantik-fti\index.php` (jangan sampai folder dobel).
2. Buka Laragon, klik **Start All**.
3. Import database (pilih salah satu):
   - **HeidiSQL**: Laragon > *Database* > buka koneksi > *File > Run SQL file...* > `database/database.sql`, lalu ulangi untuk `database/seed.sql`. Tekan F5.
   - **phpMyAdmin** (jika terpasang): tab *Import* > `database.sql`, lalu *Import* > `seed.sql`.

   Urutan harus `database.sql` dulu. Mengimpor ulang `database.sql` akan **menghapus** tabel lama.
4. Sesuaikan `config/database.php` bila host, port, username, atau password MySQL Anda berbeda (port bisa dicek di Laragon > Menu > MySQL).
5. Buka folder di VS Code: *File > Open Folder* > `C:\laragon\www\simantik-fti`.
6. Buka di Chrome: `http://localhost/simantik-fti/` atau `http://simantik-fti.test/` (setelah Laragon di-reload).

### Alternatif: server bawaan PHP dari VS Code
MySQL Laragon tetap harus aktif. Di VS Code: *Terminal > Run Task > Jalankan SIMANTIK FTI*, lalu buka `http://localhost:8000`.
Jika `php` tidak dikenali, tambahkan folder PHP Laragon (`C:\laragon\bin\php\php-x.x.x`) ke PATH, atau jalankan dari Terminal Laragon.

## Akun demo
| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin@123` |
| User | `user` | `User@123` |

Ganti password demo jika aplikasi dipakai di luar demonstrasi.

## Masalah umum
- **Koneksi database gagal**: MySQL belum Start, SQL belum diimpor, atau `config/database.php` belum sesuai.
- **could not find driver**: aktifkan ekstensi `pdo_mysql` (Laragon > PHP > Extensions). Pastikan juga `mbstring` aktif.
- **403 saat membuka .sql atau config**: memang diblokir demi keamanan.

Dokumen analisis dan perancangan (Tahap 1) serta daftar uji ada di folder `docs/`.

## Fitur tambahan
- **Label QR** (Admin): Data Inventaris > *Cetak Semua Label QR*, atau dari halaman detail. Hasil pindai membuka detail perangkat (tetap wajib login).
- **Skor kelayakan**: 100 dikurangi umur (6 per tahun, maks. 40), kondisi (Rusak Ringan 25, Rusak Berat 60), dan perbaikan (10 per Corrective, maks. 30). 70+ Layak, 40-69 Pantau, di bawah 40 Usulkan Ganti.
- **Pengingat pemeliharaan** (dashboard Admin): perangkat tanpa Preventive selesai dalam 6 bulan (perangkat pengadaan tahun berjalan dikecualikan).

### Agar QR bisa dipindai dari HP
1. HP dan laptop tersambung ke Wi-Fi yang sama.
2. Di CMD laptop jalankan `ipconfig`, catat *IPv4 Address*.
3. Isi `config/app.php`, misalnya `const APP_URL = 'http://192.168.1.10/simantik-fti';`
4. Jika HP tidak bisa membuka, izinkan Apache di Windows Firewall (jaringan Private).

## Pembaruan: pengajuan perbaikan, tanggal pengadaan, pilihan login
**Sudah punya database dari versi sebelumnya?** Backup dulu (phpMyAdmin > Export), lalu jalankan `database/update_v2.sql` **satu kali**.
Jangan impor ulang `database.sql` karena data akan terhapus.

Alur pengajuan: User *Ajukan Perbaikan* (Menunggu) > Admin *Terima* dan menyimpan catatan pemeliharaan (Diproses) atau *Tolak* (Ditolak) >
Admin mengubah status pemeliharaan menjadi Selesai (Selesai).
