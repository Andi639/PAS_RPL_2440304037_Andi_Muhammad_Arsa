CREATE DATABASE IF NOT EXISTS `kue_lokal_borneo`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `kue_lokal_borneo`;

-- ============================================================
-- 1. TABEL USERS (Autentikasi & RBAC)
-- ============================================================
CREATE TABLE `users` (
  `id_user` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('pelanggan', 'produksi', 'pemilik') NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB;

-- ============================================================
-- 2. TABEL PRODUK (Katalog Kue Lokal)
-- ============================================================
CREATE TABLE `produk` (
  `id_produk` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_produk` VARCHAR(120) NOT NULL,
  `harga` INT NOT NULL,
  `deskripsi` TEXT,
  `status_aktif` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ============================================================
-- 3. TABEL BAHAN_BAKU (Inventaris Bahan)
-- ============================================================
CREATE TABLE `bahan_baku` (
  `id_bahan` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_bahan` VARCHAR(100) NOT NULL,
  `satuan` VARCHAR(30) NOT NULL,
  `stok_saat_ini` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `batas_minimum` DECIMAL(12,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ============================================================
-- 4. TABEL RESEP_PRODUK (Takaran Bahan per 1 Unit Produk)
-- ============================================================
CREATE TABLE `resep_produk` (
  `id_resep` INT AUTO_INCREMENT PRIMARY KEY,
  `id_produk` INT NOT NULL,
  `id_bahan` INT NOT NULL,
  `jumlah_takaran` DECIMAL(12,2) NOT NULL,
  CONSTRAINT `fk_resep_produk` FOREIGN KEY (`id_produk`)
    REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  CONSTRAINT `fk_resep_bahan` FOREIGN KEY (`id_bahan`)
    REFERENCES `bahan_baku` (`id_bahan`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- 5. TABEL PESANAN (Header Transaksi & Status Produksi)
-- ============================================================
CREATE TABLE `pesanan` (
  `id_pesanan` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_pesanan` VARCHAR(40) NOT NULL UNIQUE,
  `id_user` INT NOT NULL,
  `tgl_pesan` DATE NOT NULL,
  `tgl_ambil` DATE NOT NULL,
  `total_harga` INT NOT NULL DEFAULT 0,
  `status` ENUM('Menunggu', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Menunggu',
  CONSTRAINT `fk_pesanan_user` FOREIGN KEY (`id_user`)
    REFERENCES `users` (`id_user`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- 6. TABEL DETAIL_PESANAN (Rincian Produk per Pesanan)
-- ============================================================
CREATE TABLE `detail_pesanan` (
  `id_detail` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pesanan` INT NOT NULL,
  `id_produk` INT NOT NULL,
  `jumlah` INT NOT NULL,
  `subtotal` INT NOT NULL,
  CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`)
    REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`)
    REFERENCES `produk` (`id_produk`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- 7. TABEL LOG_PRODUKSI (Riwayat Pemakaian Bahan Otomatis)
-- ============================================================
CREATE TABLE `log_produksi` (
  `id_log` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pesanan` INT NOT NULL,
  `id_bahan` INT NOT NULL,
  `jumlah_terpakai` DECIMAL(12,2) NOT NULL,
  `waktu_catat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_log_pesanan` FOREIGN KEY (`id_pesanan`)
    REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_log_bahan` FOREIGN KEY (`id_bahan`)
    REFERENCES `bahan_baku` (`id_bahan`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- DATA AWAL (SEED)
-- Semua akun contoh di bawah memakai password: password123
-- (hash bcrypt standar PHP password_hash('password123', PASSWORD_DEFAULT))
-- ============================================================
INSERT INTO `users` (`nama`, `email`, `password_hash`, `role`) VALUES
('Andi Pelanggan', 'pelanggan@kueborneo.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pelanggan'),
('Staf Dapur', 'produksi@kueborneo.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'produksi'),
('Pemilik Borneo', 'pemilik@kueborneo.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pemilik');

INSERT INTO `produk` (`nama_produk`, `harga`, `deskripsi`, `status_aktif`) VALUES
('Amparan Tatak Pisang', 45000, 'Kue tradisional lapis santan dan pisang manis khas Borneo (per loyang).', 1),
('Bingka Kentang', 50000, 'Kue bingka panggang tekstur lembut aroma pandan dan kentang (per loyang).', 1),
('Kue Sari Pengantin', 40000, 'Kue lapis pandan santan gurih manis khas Kalimantan (per loyang).', 1);

INSERT INTO `bahan_baku` (`nama_bahan`, `satuan`, `stok_saat_ini`, `batas_minimum`) VALUES
('Tepung Terigu', 'gram', 3000.00, 1000.00),
('Gula Pasir', 'gram', 4000.00, 1000.00),
('Santan Kental', 'ml', 5000.00, 1000.00),
('Telur Ayam', 'butir', 60.00, 15.00),
('Kentang Kukus', 'gram', 2500.00, 500.00),
('Pisang Raja', 'pcs', 40.00, 10.00);

-- Resep per 1 loyang
-- 1: Amparan Tatak Pisang
INSERT INTO `resep_produk` (`id_produk`, `id_bahan`, `jumlah_takaran`) VALUES
(1, 1, 500.00), -- Tepung Terigu 500 gram
(1, 2, 200.00), -- Gula Pasir 200 gram
(1, 3, 400.00), -- Santan Kental 400 ml
(1, 6, 4.00);   -- Pisang Raja 4 pcs

-- 2: Bingka Kentang
INSERT INTO `resep_produk` (`id_produk`, `id_bahan`, `jumlah_takaran`) VALUES
(2, 5, 500.00), -- Kentang Kukus 500 gram
(2, 2, 250.00), -- Gula Pasir 250 gram
(2, 3, 300.00), -- Santan Kental 300 ml
(2, 4, 4.00);   -- Telur Ayam 4 butir

-- 3: Kue Sari Pengantin
INSERT INTO `resep_produk` (`id_produk`, `id_bahan`, `jumlah_takaran`) VALUES
(3, 1, 400.00), -- Tepung Terigu 400 gram
(3, 2, 200.00), -- Gula Pasir 200 gram
(3, 3, 350.00), -- Santan Kental 350 ml
(3, 4, 3.00);   -- Telur Ayam 3 butir

-- Contoh 1 pesanan awal berstatus Menunggu
INSERT INTO `pesanan` (`kode_pesanan`, `id_user`, `tgl_pesan`, `tgl_ambil`, `total_harga`, `status`) VALUES
('KLB-20261217-001', 1, '2026-12-17', '2026-12-19', 90000, 'Menunggu');

INSERT INTO `detail_pesanan` (`id_pesanan`, `id_produk`, `jumlah`, `subtotal`) VALUES
(1, 1, 2, 90000);