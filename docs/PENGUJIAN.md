# Tahap 4 - Pengujian
Diuji otomatis di Linux dengan Apache, PHP 8.3, dan MariaDB 10.11 (157 pemeriksaan lulus).
**Belum diuji di Windows/Laragon**, jadi jalankan daftar di bawah pada komputer Anda.

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Login Admin dan User | Masuk ke dashboard masing-masing |
| 2 | Login dengan password salah | Pesan gagal |
| 3 | Buka halaman internal tanpa login | Diarahkan ke login |
| 4 | User membuka `inventaris/tambah.php` | 403 |
| 5 | Tambah, ubah, hapus di tiap modul | Notifikasi sukses |
| 6 | Hapus lokasi yang masih berisi perangkat | Ditolak |
| 7 | Hapus perangkat yang punya riwayat pemeliharaan | Ditolak |
| 8 | Kode ganda, tahun tidak valid, biaya negatif | Pesan validasi |
| 9 | Ubah password dengan password lama salah | Ditolak |
| 10 | Unggah file bukan gambar sebagai foto | Ditolak |
| 11 | Buka `database/seed.sql` lewat browser | 403 |
| 12 | Perkecil jendela / mode ponsel | Sidebar menjadi menu |
