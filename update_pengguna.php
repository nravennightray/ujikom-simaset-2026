<?php
/**
 * update_pengguna.php
 *
 * Halaman formulir ubah data Pengguna (Update — FR-U.3).
 * Memvalidasi parameter ID dan menangani kasus ID tidak ditemukan (mis. ?id=99999)
 * dengan redirect ke index.php beserta notifikasi SweetAlert2 Error.
 */

require_once __DIR__ . '/koneksi.php';

// Validasi parameter ID pada URL
$idRaw = (string) ($_GET['id'] ?? '');
if (!preg_match('/^[1-9]\d*$/', $idRaw)) {
    setFlash('error', 'Parameter Tidak Valid', 'ID pengguna pada URL tidak valid.');
    redirect('index.php');
}

$id       = (int) $idRaw;
$pengguna = $penggunaModel->getById($id);

// Tangani kasus data tidak ditemukan (Skenario E.3: update_pengguna.php?id=99999)
if ($pengguna === null) {
    setFlash('error', 'Data Tidak Ditemukan', 'Data pengguna dengan ID ' . $id . ' tidak ditemukan.');
    redirect('index.php');
}

$errors    = [];
$pageAlert = null;
$nama      = (string) $pengguna['nama'];
$email     = (string) $pengguna['email'];

// Proses pembaruan data saat formulir dikirim (HTTP POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = (string) ($_POST['nama'] ?? '');
    $email = (string) ($_POST['email'] ?? '');

    // Validasi input dengan mengecualikan ID milik pengguna ini sendiri
    $errors = $penggunaModel->validate($nama, $email, $id);

    if (empty($errors)) {
        if ($penggunaModel->update($id, $nama, $email)) {
            setFlash('success', 'Perubahan Disimpan', 'Data pengguna berhasil diperbarui.');
            redirect('index.php');
        }

        $errors['general'] = 'Gagal memperbarui data pengguna di database.';
    }

    $pageAlert = [
        'icon'  => 'error',
        'title' => 'Validasi Gagal',
        'text'  => implode(' ', array_values($errors)),
    ];
}

$pageTitle = 'Ubah Pengguna — SIMASET';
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

        <section class="simaset-form-card" aria-labelledby="heading-update-pengguna">
            <div class="simaset-card-header d-flex justify-content-between align-items-center">
                <h1 id="heading-update-pengguna" class="simaset-card-title">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>Ubah Data Pengguna
                </h1>
                <span class="simaset-id-chip tabular-nums">#<?= e($id) ?></span>
            </div>

            <div class="p-4">
                <?php if (!empty($errors)): ?>
                    <div class="simaset-alert-error mb-4" role="alert" aria-live="polite">
                        <strong>Periksa kembali input Anda:</strong> Pastikan semua kolom terisi sesuai ketentuan.
                    </div>
                <?php endif; ?>

                <form method="POST" action="update_pengguna.php?id=<?= e($id) ?>" data-track-dirty="true" novalidate>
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
                            placeholder="Contoh: Budi Santoso…"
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
                            placeholder="Contoh: budi@ipwija.ac.id…"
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
                            <i class="bi bi-check2-circle" aria-hidden="true"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
