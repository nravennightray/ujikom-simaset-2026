-- ============================================================
-- Database : db_simaset
-- Aplikasi : SIMASET (Sistem Manajemen Multi-Tabel Sederhana)
-- Skema    : Ujikom BNSP Pemrogram Muda - LSP Universitas IPWIJA
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_simaset`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_simaset`;

-- ------------------------------------------------------------
-- Tabel 1: pengguna (SRS Bab 5)
-- Menyimpan data pengguna (ID, Nama, Email unik)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pengguna` (
    `id_pengguna` INT(11) NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uq_pengguna_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel 2: produk (SRS Bab 5)
-- Menyimpan data produk (ID, Nama Produk, Harga, Stok)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT(11) NOT NULL DEFAULT 0,
    `stok` INT(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Data Awal Contoh (untuk verifikasi awal saat instalasi)
-- ------------------------------------------------------------
INSERT IGNORE INTO `pengguna` (`id_pengguna`, `nama`, `email`) VALUES
    (1, 'Bruce Wayne', 'bruce.wayne@waynecorp.id'),
    (2, 'Diana Prince', 'diana.prince@themyscira.id'),
    (3, 'Clark Kent', 'clark.kent@dailyplanet.id'),
    (4, 'Barry Allen', 'barry.allen@starlabs.id');

INSERT IGNORE INTO `produk` (`id_produk`, `nama_produk`, `harga`, `stok`) VALUES
    (1, 'Batman: The Dark Knight Returns (Hardcover)', 285000, 12),
    (2, 'Watchmen (Deluxe Edition)', 420000, 7),
    (3, 'All-Star Superman (Absolute Edition)', 350000, 15),
    (4, 'The Flash: Flashpoint (Essential Edition)', 240000, 9),
    (5, 'Wonder Woman: Year One (Paperback)', 215000, 11);
