-- Marketplace UNP - database
-- Import lewat phpMyAdmin (tab Import). Mengimpor ulang file ini
-- akan menghapus semua tabel lama dan membuatnya dari awal.

CREATE DATABASE IF NOT EXISTS `marketplace_unp` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `marketplace_unp`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `pesanan`;
DROP TABLE IF EXISTS `produk`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- Akun pengguna (mahasiswa dan admin)
CREATE TABLE `users` (
  `username` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fakultas` varchar(50) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kategori barang
CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) NOT NULL,
  `icon` varchar(10) DEFAULT '📦',
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Produk yang dijual
CREATE TABLE `produk` (
  `id_produk` int NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(150) NOT NULL,
  `id_kategori` int NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `kondisi` enum('baru','bekas','mulus','minus') NOT NULL DEFAULT 'bekas',
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `username_penjual` varchar(30) NOT NULL,
  `status` enum('tersedia','terjual','dihapus') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_produk`),
  KEY `id_kategori` (`id_kategori`),
  KEY `username_penjual` (`username_penjual`),
  CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  CONSTRAINT `produk_ibfk_2` FOREIGN KEY (`username_penjual`) REFERENCES `users` (`username`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pesanan
CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL AUTO_INCREMENT,
  `id_produk` int NOT NULL,
  `username_pembeli` varchar(30) NOT NULL,
  `jumlah` int NOT NULL DEFAULT 1,
  `total_harga` decimal(12,2) NOT NULL,
  `metode_bayar` enum('cod','transfer') NOT NULL DEFAULT 'cod',
  `catatan` text,
  `status` enum('pending','dikonfirmasi','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pesanan`),
  KEY `id_produk` (`id_produk`),
  KEY `username_pembeli` (`username_pembeli`),
  CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`username_pembeli`) REFERENCES `users` (`username`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data awal
-- Akun admin: username "admin", password "admin" (ganti lewat menu Profil Saya)
INSERT INTO `users` (`username`, `nama`, `no_hp`, `email`, `fakultas`, `role`, `password`) VALUES
('admin', 'Administrator', '081234567890', 'admin@unp.ac.id', 'Sistem', 'admin', '$2y$10$/bvqRGn40pEHhTjWVOch3eFHOXIy2SpW0K5bh2ohkE0SgK20oROE.');

INSERT INTO `kategori` (`nama_kategori`, `icon`) VALUES
('Elektronik', '💻'),
('Buku & Alat Tulis', '📚'),
('Pakaian', '👕'),
('Furniture', '🪑'),
('Kosmetik', '💄'),
('Olahraga', '⚽'),
('Lainnya', '📦');

INSERT INTO `produk` (`nama_produk`, `id_kategori`, `harga`, `kondisi`, `deskripsi`, `username_penjual`) VALUES
('Laptop Asus X441BA', 1, 3500000, 'bekas', 'Laptop second kondisi baik, RAM 4GB, HDD 500GB, minus baterai drop. Cocok buat kuliah.', 'admin'),
('Buku Kalkulus Purcell', 2, 75000, 'mulus', 'Buku Kalkulus edisi 9, kondisi mulus, tidak ada coretan.', 'admin');
