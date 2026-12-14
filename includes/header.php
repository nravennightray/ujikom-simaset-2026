<?php
/**
 * includes/header.php
 *
 * Template header HTML5 responsif menggunakan Bootstrap 5.3.2, Bootstrap Icons,
 * SweetAlert2 11, dan custom stylesheet assets/css/style.css.
 * Variabel opsional sebelum include:
 * - $pageTitle  (string) Judul halaman pada tab browser
 * - $activeNav  (string) Penanda menu aktif: 'index' | 'pengguna' | 'produk'
 */

$pageTitle = $pageTitle ?? 'SIMASET — Sistem Manajemen Multi-Tabel';
$activeNav = $activeNav ?? 'index';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#713B4B">
    <title><?= e($pageTitle) ?></title>

    <!-- Preconnect untuk mempercepat pemuatan aset font dan CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <!-- Tipografi Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3.2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 1.11.1 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 11 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom Design System SIMASET -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <!-- Navigasi Utama Responsif -->
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg simaset-navbar" aria-label="Navigasi utama">
            <div class="container py-1">
                <a class="navbar-brand" href="index.php" translate="no">
                    <span class="simaset-brand-mark" aria-hidden="true">
                        <i class="bi bi-layers-fill"></i>
                    </span>
                    SIMASET
                </a>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSimaset"
                    aria-controls="navbarSimaset"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">
                    <i class="bi bi-list fs-4" aria-hidden="true"></i>
                </button>

                <div class="collapse navbar-collapse mt-2 mt-lg-0" id="navbarSimaset">
                    <ul class="navbar-nav ms-auto gap-1 gap-lg-2">
                        <li class="nav-item">
                            <a
                                class="nav-link <?= $activeNav === 'index' ? 'active' : '' ?>"
                                href="index.php"
                                <?= $activeNav === 'index' ? 'aria-current="page"' : '' ?>>
                                <i class="bi bi-grid-1x2 me-1" aria-hidden="true"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link <?= $activeNav === 'pengguna' ? 'active' : '' ?>"
                                href="create_pengguna.php"
                                <?= $activeNav === 'pengguna' ? 'aria-current="page"' : '' ?>>
                                <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Tambah Pengguna
                            </a>
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link <?= $activeNav === 'produk' ? 'active' : '' ?>"
                                href="create_produk.php"
                                <?= $activeNav === 'produk' ? 'aria-current="page"' : '' ?>>
                                <i class="bi bi-box-seam me-1" aria-hidden="true"></i>Tambah Produk
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content" class="container flex-grow-1 py-4 py-md-5">
