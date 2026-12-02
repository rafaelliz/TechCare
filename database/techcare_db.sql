-- TechCare — skema database (MySQL / MariaDB, InnoDB) — 6 tabel
-- Impor lewat phpMyAdmin/HeidiSQL (Laragon) atau: mysql -u root < techcare_db.sql
CREATE DATABASE IF NOT EXISTS techcare_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techcare_db;

CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  no_telepon VARCHAR(20) NULL,
  role ENUM('admin','teknisi') NOT NULL,
  status_akun ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_telepon VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  alamat TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS perangkat (
  id_perangkat INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT NOT NULL,
  jenis_perangkat VARCHAR(50) NOT NULL,
  merek VARCHAR(50) NOT NULL,
  model VARCHAR(100) NOT NULL,
  nomor_seri VARCHAR(100) NULL,
  spesifikasi TEXT NULL,
  CONSTRAINT fk_perangkat_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori_kerusakan (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL UNIQUE,
  deskripsi TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS servis (
  id_servis INT AUTO_INCREMENT PRIMARY KEY,
  kode_servis VARCHAR(30) NOT NULL UNIQUE,
  id_perangkat INT NOT NULL,
  id_kategori INT NOT NULL,
  id_teknisi INT NOT NULL,
  tanggal_masuk DATE NOT NULL,
  keluhan TEXT NOT NULL,
  diagnosis TEXT NULL,
  tindakan TEXT NULL,
  estimasi_biaya DECIMAL(12,2) NOT NULL DEFAULT 0,
  biaya_akhir DECIMAL(12,2) NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Menunggu',
  tanggal_selesai DATE NULL,
  INDEX idx_servis_status (status),
  INDEX idx_servis_tanggal (tanggal_masuk),
  CONSTRAINT fk_servis_perangkat FOREIGN KEY (id_perangkat) REFERENCES perangkat(id_perangkat) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_servis_kategori FOREIGN KEY (id_kategori) REFERENCES kategori_kerusakan(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_servis_teknisi FOREIGN KEY (id_teknisi) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS riwayat_status (
  id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
  id_servis INT NOT NULL,
  id_user INT NOT NULL,
  status_sebelumnya VARCHAR(30) NULL,
  status_baru VARCHAR(30) NOT NULL,
  keterangan TEXT NULL,
  waktu_perubahan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_riwayat_servis FOREIGN KEY (id_servis) REFERENCES servis(id_servis) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_riwayat_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ===== Data master: 2 kategori kerusakan =====
INSERT IGNORE INTO kategori_kerusakan (id_kategori,nama_kategori,deskripsi) VALUES
 (1,'Kerusakan Hardware','Kerusakan pada komponen fisik: RAM, SSD/HDD, motherboard, layar, kipas, baterai, keyboard, dll.'),
 (2,'Kerusakan Software','Masalah sistem operasi, driver, aplikasi, virus/malware, atau konfigurasi.');

-- ===== Data awal (akun login + contoh data) =====
-- Login (username atau email): admin / admin123 | budi / teknisi123 | sari / teknisi123
INSERT IGNORE INTO users (id_user,nama,username,email,password,no_telepon,role,status_akun) VALUES
 (1,'Administrator','admin','admin@techcare.test','$2y$10$7PjIfAFvi6Y7xX2RVaujjOq3FtggKaAUkM8k59Gb1rf3xN2v637Vm','081100000001','admin','aktif'),
 (2,'Budi Santoso','budi','budi@techcare.test','$2y$10$cAisqEg918xdztEH/Erz..Hz6uxZVh1.Dc16bFIrGZdQzKQkp5CvC','081100000002','teknisi','aktif'),
 (3,'Sari Wulandari','sari','sari@techcare.test','$2y$10$cAisqEg918xdztEH/Erz..Hz6uxZVh1.Dc16bFIrGZdQzKQkp5CvC','081100000003','teknisi','aktif');

INSERT IGNORE INTO pelanggan (id_pelanggan,nama,no_telepon,email,alamat) VALUES
 (1,'Andi Pratama','081234567890','andi@example.com','Jl. Mawar No. 12, Kendari'),
 (2,'Dewi Lestari','082345678901','dewi@example.com','Jl. Melati No. 5, Kendari');

INSERT IGNORE INTO perangkat (id_perangkat,id_pelanggan,jenis_perangkat,merek,model,nomor_seri,spesifikasi) VALUES
 (1,1,'Laptop','ASUS','VivoBook A416','SN-ASU-001','Intel Core i3, RAM 8GB, SSD 256GB'),
 (2,2,'PC Desktop','Lenovo','ThinkCentre M70','SN-LEN-002','Intel Core i5, RAM 8GB, HDD 1TB');

INSERT IGNORE INTO servis (id_servis,kode_servis,id_perangkat,id_kategori,id_teknisi,tanggal_masuk,keluhan,diagnosis,tindakan,estimasi_biaya,biaya_akhir,status,tanggal_selesai) VALUES
 (1,'TC-20261128-001',1,1,2,'2026-11-28','Laptop sering mati sendiri saat dipakai','Kipas pendingin kotor dan pasta termal kering','Pembersihan kipas dan penggantian pasta termal',250000,230000,'Selesai','2026-11-29'),
 (2,'TC-20261130-001',2,1,3,'2026-11-30','Tidak bisa booting, layar hitam',NULL,NULL,400000,NULL,'Menunggu',NULL);

INSERT IGNORE INTO riwayat_status (id_riwayat,id_servis,id_user,status_sebelumnya,status_baru,keterangan,waktu_perubahan) VALUES
 (1,1,1,NULL,'Menunggu','Transaksi servis dibuat','2026-11-28 09:00:00'),
 (2,1,2,'Menunggu','Sedang Diperiksa','Mulai pemeriksaan perangkat','2026-11-28 10:15:00'),
 (3,1,2,'Sedang Diperiksa','Sedang Diperbaiki','Diagnosis selesai, perbaikan dimulai','2026-11-28 13:00:00'),
 (4,1,2,'Sedang Diperbaiki','Selesai','Perbaikan selesai dan diuji','2026-11-29 11:30:00'),
 (5,2,1,NULL,'Menunggu','Transaksi servis dibuat','2026-11-30 14:00:00');
