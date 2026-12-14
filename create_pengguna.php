<?php
/**
 * create_pengguna.php
 *
 * Halaman formulir tambah data Pengguna (Create — FR-U.2).
 * Menjalankan validasi sisi server, sanitasi input, dan penyimpanan via Prepared Statement.
 */

require_once __DIR__ . '/koneksi.php';

$errors    = [];
$pageAlert = null;
$nama      = '';
$email     = '';

// Proses penyimpanan saat formulir dikirim (HTTP POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = (string) ($_POST['nama'] ?? '');
    $email = (string) ($_POST['email'] ?? '');

    // Validasi input pengguna pada model OOP Pengguna
    $errors = $penggunaModel->validate($nama, $email);

    if (empty($errors)) {
        if ($penggunaModel->create($nama, $email)) {
            setFlash('success', 'Pengguna Ditambahkan', 'Data pengguna berhasil disimpan ke database.');
            redirect('index.php');
        }

        $errors['general'] = 'Gagal menyimpan data pengguna ke database. Coba beberapa saat lagi.';
    }

    $pageAlert = [
        'icon'  => 'error',
        'title' => 'Validasi Gagal',
        'text'  => implode(' ', array_values($errors)),
    ];
}

$pageTitle = 'Tambah Pengguna — SIMASET';
$activeNav = 'pengguna';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-9 col-lg-6">
        <div class="mb-3">
            <a href="index.php" class="btn btn-sm btn-blush-outline" data-cancel-action="true">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke Dashboard
            </a>
        </div>

        <section class="simaset-form-card" aria-labelledby="heading-create-pengguna">
            <div class="simaset-card-header">
                <h1 id="heading-create-pengguna" class="simaset-card-title">
                    <i class="bi bi-person-plus" aria-hidden="true"></i>Tambah Pengguna Baru
                </h1>
            </div>

            <div class="p-4">
                <?php if (!empty($errors)): ?>
                    <div class="simaset-alert-error mb-4" role="alert" aria-live="polite">
                        <strong>Periksa kembali input Anda:</strong> Pastikan semua kolom terisi sesuai ketentuan.
                    </div>
                <?php endif; ?>

                <form method="POST" action="create_pengguna.php" data-track-dirty="true" novalidate>
                    <div class="mb-3">
                        <label for="nama" class="form-label simaset-form-label">
                            Nama Lengkap <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control simaset-input <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                            id="nama"
                            name="nama"
                            maxlength="100"
                            autocomplete="off"
                            placeholder="Contoh: Wawan Setiawan…"
                            value="<?= e($nama) ?>"
                            <?= isset($errors['nama']) ? 'aria-invalid="true" aria-describedby="nama-error"' : '' ?>>
                        <?php if (isset($errors['nama'])): ?>
                            <div id="nama-error" class="invalid-feedback"><?= e($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label simaset-form-label">
                            Alamat Email <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="email"
                            class="form-control simaset-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            id="email"
                            name="email"
                            maxlength="100"
                            autocomplete="off"
                            spellcheck="false"
                            placeholder="Contoh: wawan@ipwija.ac.id…"
                            value="<?= e($email) ?>"
                            <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
                        <?php if (isset($errors['email'])): ?>
                            <div id="email-error" class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between gap-2 pt-2 border-top">
                        <a href="index.php" class="btn btn-blush-outline" data-cancel-action="true">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-plum px-4">
                            <i class="bi bi-check2-circle" aria-hidden="true"></i>Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
