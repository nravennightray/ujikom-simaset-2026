<?php
/**
 * delete.php
 *
 * Handler penghapusan data Pengguna dan Produk (Delete — FR-U.4 & FR-P.4).
 * Memvalidasi whitelist nama tabel ('pengguna' | 'produk') dan ID numerik positif
 * untuk menangani akses URL langsung tanpa parameter (Skenario E.2) dan mencegah SQL Injection.
 */

require_once __DIR__ . '/koneksi.php';

// Ambil parameter dari query string
$table = (string) ($_GET['table'] ?? '');
$idRaw = (string) ($_GET['id'] ?? '');

// Daftar putih (whitelist) tabel yang diizinkan untuk operasi hapus
$allowedTables = ['pengguna', 'produk'];

// Tangani akses langsung tanpa parameter atau parameter tidak valid
if (!in_array($table, $allowedTables, true) || !preg_match('/^[1-9]\d*$/', $idRaw)) {
    setFlash('error', 'Akses Tidak Valid', 'Parameter table atau id tidak lengkap atau tidak valid.');
    redirect('index.php');
}

$id = (int) $idRaw;

// Eksekusi penghapusan melalui model OOP sesuai tabel tujuan
if ($table === 'pengguna') {
    if ($penggunaModel->delete($id)) {
        setFlash('success', 'Data Terhapus', 'Data pengguna berhasil dihapus dari database.');
    } else {
        setFlash('error', 'Gagal Menghapus', 'Data pengguna tidak ditemukan atau sudah terhapus.');
    }
} elseif ($table === 'produk') {
    if ($produkModel->delete($id)) {
        setFlash('success', 'Data Terhapus', 'Data produk berhasil dihapus dari database.');
    } else {
        setFlash('error', 'Gagal Menghapus', 'Data produk tidak ditemukan atau sudah terhapus.');
    }
}

redirect('index.php');
