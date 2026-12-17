-- SIMANTIK FTI - struktur database (MySQL 8 / MariaDB 10.4+)
CREATE DATABASE IF NOT EXISTS simantik_fti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simantik_fti;

-- PERHATIAN: bagian ini menghapus tabel lama agar import bisa diulang.
DROP TABLE IF EXISTS pengajuan;
DROP TABLE IF EXISTS pemeliharaan;
DROP TABLE IF EXISTS inventaris;
DROP TABLE IF EXISTS lokasi;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id_user       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap  VARCHAR(100) NOT NULL,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(100) NOT NULL UNIQUE,
  password      VARCHAR(255) NOT NULL,
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  foto_profil   VARCHAR(255) NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE lokasi (
  id_lokasi         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_lokasi       VARCHAR(20)  NOT NULL UNIQUE,
  nama_gedung       VARCHAR(100) NOT NULL,
  nama_ruangan      VARCHAR(100) NOT NULL,
  lantai            TINYINT NOT NULL,
  penanggung_jawab  VARCHAR(100) NOT NULL,
  deskripsi         TEXT NULL,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_lokasi_nama (nama_gedung, nama_ruangan)
) ENGINE=InnoDB;

CREATE TABLE inventaris (
  id_inventaris    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_inventaris  VARCHAR(30)  NOT NULL UNIQUE,
  nama_perangkat   VARCHAR(100) NOT NULL,
  kategori         VARCHAR(50)  NOT NULL,
  merek            VARCHAR(50)  NOT NULL,
  model            VARCHAR(100) NOT NULL,
  nomor_seri       VARCHAR(100) NULL,
  tanggal_pengadaan DATE NOT NULL,
  id_lokasi        INT UNSIGNED NOT NULL,
  kondisi          ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  keterangan       TEXT NULL,
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_inv_nama (nama_perangkat),
  INDEX idx_inv_kategori (kategori),
  INDEX idx_inv_kondisi (kondisi),
  CONSTRAINT fk_inv_lokasi FOREIGN KEY (id_lokasi) REFERENCES lokasi(id_lokasi)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pemeliharaan (
  id_pemeliharaan       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_pemeliharaan     VARCHAR(30)  NOT NULL UNIQUE,
  id_inventaris         INT UNSIGNED NOT NULL,
  id_user               INT UNSIGNED NOT NULL,
  tanggal_pemeliharaan  DATE NOT NULL,
  jenis_pemeliharaan    ENUM('Preventive','Corrective') NOT NULL,
  deskripsi             TEXT NOT NULL,
  teknisi               VARCHAR(100) NOT NULL,
  biaya                 DECIMAL(12,2) NOT NULL DEFAULT 0,
  status                ENUM('Selesai','Dalam Proses','Tertunda') NOT NULL,
  created_at            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pml_tanggal (tanggal_pemeliharaan),
  INDEX idx_pml_filter (jenis_pemeliharaan, status),
  CONSTRAINT chk_pml_biaya CHECK (biaya >= 0),
  CONSTRAINT fk_pml_inventaris FOREIGN KEY (id_inventaris) REFERENCES inventaris(id_inventaris)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pml_user FOREIGN KEY (id_user) REFERENCES users(id_user)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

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
