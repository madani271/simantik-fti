-- SIMANTIK FTI - DATA SIMULASI (bukan data resmi FTI). Import setelah database.sql.
USE simantik_fti;
SET NAMES utf8mb4;

INSERT INTO users (id_user,nama_lengkap,username,email,password,role) VALUES
(1,'Admin Simulasi','admin','admin@simantik.test','$2y$10$jcnHaCj07M555sm0KG/AduKXvPzmENmepEmThh6uUlwDoRVcbcZFq','admin'),
(2,'User Simulasi','user','user@simantik.test','$2y$10$r0BlyrU4V5GMUvM03iKcjOwbTDTufjSoY1vKVd1Q7oUyWpTkkn/ZK','user');

INSERT INTO lokasi (id_lokasi,kode_lokasi,nama_gedung,nama_ruangan,lantai,penanggung_jawab,deskripsi) VALUES
(1,'LOK-001','Gedung Simulasi A','Laboratorium Komputer 1',1,'Budi (Simulasi)','Data simulasi'),
(2,'LOK-002','Gedung Simulasi A','Laboratorium Jaringan',2,'Sari (Simulasi)','Data simulasi'),
(3,'LOK-003','Gedung Simulasi A','Ruang Server',2,'Andi (Simulasi)','Data simulasi'),
(4,'LOK-004','Gedung Simulasi B','Ruang Dosen',1,'Rina (Simulasi)','Data simulasi'),
(5,'LOK-005','Gedung Simulasi B','Ruang Administrasi',1,'Dedi (Simulasi)','Data simulasi'),
(6,'LOK-006','Gedung Simulasi B','Ruang Rapat',3,'Maya (Simulasi)','Data simulasi');

INSERT INTO inventaris (id_inventaris,kode_inventaris,nama_perangkat,kategori,merek,model,nomor_seri,tanggal_pengadaan,id_lokasi,kondisi,keterangan) VALUES
(1,'INV-0001','PC Lab 01','Komputer','Lenovo','ThinkCentre M70s','SIM-PC-001','2023-01-15',1,'Baik','Data simulasi'),
(2,'INV-0002','PC Lab 02','Komputer','Lenovo','ThinkCentre M70s','SIM-PC-002','2023-01-15',1,'Baik','Data simulasi'),
(3,'INV-0003','PC Lab 03','Komputer','Dell','OptiPlex 3000','SIM-PC-003','2022-01-15',1,'Rusak Ringan','Data simulasi'),
(4,'INV-0004','Monitor Lab 01','Monitor','LG','22MK430H','SIM-MN-001','2022-01-15',1,'Baik','Data simulasi'),
(5,'INV-0005','Laptop Dosen 01','Laptop','ASUS','ExpertBook B1','SIM-LP-001','2024-01-15',4,'Baik','Data simulasi'),
(6,'INV-0006','Laptop Rapat','Laptop','Acer','TravelMate P2','SIM-LP-002','2021-01-15',6,'Rusak Ringan','Data simulasi'),
(7,'INV-0007','Printer Administrasi','Printer','Epson','L3250','SIM-PR-001','2023-01-15',5,'Baik','Data simulasi'),
(8,'INV-0008','Printer Dosen','Printer','Canon','G2010','SIM-PR-002','2020-01-15',4,'Rusak Berat','Data simulasi'),
(9,'INV-0009','Server Akademik','Server','HPE','ProLiant DL360','SIM-SV-001','2022-01-15',3,'Baik','Data simulasi'),
(10,'INV-0010','Router Utama','Router','MikroTik','CCR2004','SIM-RT-001','2022-01-15',3,'Baik','Data simulasi'),
(11,'INV-0011','Switch Lab Jaringan','Switch','Cisco','Catalyst 2960','SIM-SW-001','2019-01-15',2,'Rusak Ringan','Data simulasi'),
(12,'INV-0012','Access Point Lantai 1','Access Point','Ubiquiti','UniFi U6 Lite','SIM-AP-001','2024-01-15',5,'Baik','Data simulasi');

INSERT INTO pemeliharaan (kode_pemeliharaan,id_inventaris,id_user,tanggal_pemeliharaan,jenis_pemeliharaan,deskripsi,teknisi,biaya,status) VALUES
('PML-0001',9,1,'2026-09-14','Preventive','Pembersihan dan pengecekan log server (simulasi)','Teknisi Simulasi 1',0,'Selesai'),
('PML-0002',3,1,'2026-10-05','Corrective','Penggantian RAM yang bermasalah (simulasi)','Teknisi Simulasi 2',450000,'Selesai'),
('PML-0003',8,1,'2026-11-02','Corrective','Pemeriksaan head printer (simulasi)','Teknisi Simulasi 1',250000,'Tertunda'),
('PML-0004',11,1,'2026-11-20','Corrective','Pengecekan port switch yang mati (simulasi)','Teknisi Simulasi 2',150000,'Dalam Proses'),
('PML-0005',10,1,'2026-12-01','Preventive','Backup konfigurasi dan pembaruan firmware (simulasi)','Teknisi Simulasi 1',0,'Selesai');
