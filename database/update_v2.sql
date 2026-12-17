-- UPDATE untuk database yang SUDAH ADA. Jalankan SATU KALI. Data lama tidak dihapus.
-- (Pemasangan baru tidak perlu file ini, cukup database.sql lalu seed.sql.)
USE simantik_fti;

-- 1. Tahun pengadaan menjadi tanggal pengadaan (data lama menjadi 1 Januari tahun tersebut).
ALTER TABLE inventaris ADD COLUMN tanggal_pengadaan DATE NULL AFTER nomor_seri;
UPDATE inventaris SET tanggal_pengadaan = CONCAT(tahun_pengadaan, '-01-01'), updated_at = updated_at;
ALTER TABLE inventaris DROP CONSTRAINT chk_inv_tahun;
ALTER TABLE inventaris DROP COLUMN tahun_pengadaan, MODIFY tanggal_pengadaan DATE NOT NULL;

-- 2. Tabel pengajuan perbaikan.
CREATE TABLE pengajuan (
  id_pengajuan     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_inventaris    INT UNSIGNED NOT NULL,
  id_user          INT UNSIGNED NOT NULL,
  keluhan          TEXT NOT NULL,
  alasan_ditolak   TEXT NULL,
  id_pemeliharaan  INT UNSIGNED NULL UNIQUE,
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pgj_inventaris FOREIGN KEY (id_inventaris) REFERENCES inventaris(id_inventaris) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pgj_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pgj_pemeliharaan FOREIGN KEY (id_pemeliharaan) REFERENCES pemeliharaan(id_pemeliharaan) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;
