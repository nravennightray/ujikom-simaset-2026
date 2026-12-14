<?php
/**
 * create_produk.php
 *
 * Halaman formulir tambah data Produk (Create — FR-P.2).
 * Memvalidasi nama produk, harga (bilangan bulat >= 0), dan stok (bilangan bulat >= 0)
 * lalu menyimpan ke database via Prepared Statement.
 */

require_once __DIR__ . '/koneksi.php';

$errors     = [];
$pageAlert  = null;
$namaProduk = '';
$harga      = '';
$stok       = '';

// Proses penyimpanan saat formulir dikirim (HTTP POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = (string) ($_POST['nama_produk'] ?? '');
    $harga      = (string) ($_POST['harga'] ?? '');
    $stok       = (string) ($_POST['stok'] ?? '');

    // Validasi input produk melalui model OOP Produk
    $errors = $produkModel->validate($namaProduk, $harga, $stok);

    if (empty($errors)) {
        if ($produkModel->create($namaProduk, (int) trim($harga), (int) trim($stok))) {
            setFlash('success', 'Produk Ditambahkan', 'Data produk berhasil disimpan ke database.');
            redirect('index.php');
        }

        $errors['general'] = 'Gagal menyimpan data produk ke database. Coba beberapa saat lagi.';
    }

    $pageAlert = [
        'icon'  => 'error',
        'title' => 'Validasi Gagal',
        'text'  => implode(' ', array_values($errors)),
    ];
}

$pageTitle = 'Tambah Produk — SIMASET';
$activeNav = 'produk';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-9 col-lg-6">
        <div class="mb-3">
            <a href="index.php" class="btn btn-sm btn-blush-outline" data-cancel-action="true">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke Dashboard
            </a>
        </div>

        <section class="simaset-form-card" aria-labelledby="heading-create-produk">
            <div class="simaset-card-header">
                <h1 id="heading-create-produk" class="simaset-card-title">
                    <i class="bi bi-box-seam" aria-hidden="true"></i>Tambah Produk Baru
                </h1>
            </div>

            <div class="p-4">
                <?php if (!empty($errors)): ?>
                    <div class="simaset-alert-error mb-4" role="alert" aria-live="polite">
                        <strong>Periksa kembali input Anda:</strong> Harga dan stok harus berupa angka bulat minimal 0.
                    </div>
                <?php endif; ?>

                <form method="POST" action="create_produk.php" data-track-dirty="true" novalidate>
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label simaset-form-label">
                            Nama Produk <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control simaset-input <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                            id="nama_produk"
                            name="nama_produk"
                            maxlength="100"
                            autocomplete="off"
                            placeholder="Contoh: Macbook Pro 1 Tb…"
                            value="<?= e($namaProduk) ?>"
                            <?= isset($errors['nama_produk']) ? 'aria-invalid="true" aria-describedby="nama-produk-error"' : '' ?>>
                        <?php if (isset($errors['nama_produk'])): ?>
                            <div id="nama-produk-error" class="invalid-feedback"><?= e($errors['nama_produk']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label simaset-form-label">
                            Harga (Rp) <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            inputmode="numeric"
                            class="form-control simaset-input tabular-nums <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                            id="harga"
                            name="harga"
                            autocomplete="off"
                            placeholder="Contoh: 10000000…"
                            value="<?= e($harga) ?>"
                            <?= isset($errors['harga']) ? 'aria-invalid="true" aria-describedby="harga-error"' : '' ?>>
                        <?php if (isset($errors['harga'])): ?>
                            <div id="harga-error" class="invalid-feedback"><?= e($errors['harga']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="form-label simaset-form-label">
                            Stok <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            inputmode="numeric"
                            class="form-control simaset-input tabular-nums <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                            id="stok"
                            name="stok"
                            autocomplete="off"
                            placeholder="Contoh: 5…"
                            value="<?= e($stok) ?>"
                            <?= isset($errors['stok']) ? 'aria-invalid="true" aria-describedby="stok-error"' : '' ?>>
                        <?php if (isset($errors['stok'])): ?>
                            <div id="stok-error" class="invalid-feedback"><?= e($errors['stok']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between gap-2 pt-2 border-top">
                        <a href="index.php" class="btn btn-blush-outline" data-cancel-action="true">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-mauve px-4">
                            <i class="bi bi-check2-circle" aria-hidden="true"></i>Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
