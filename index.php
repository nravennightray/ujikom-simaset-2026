<?php
/**
 * index.php
 *
 * Halaman utama (Dashboard & Rekap Data) SIMASET.
 * Menampilkan ringkasan aktif, pencarian & filter sinkron URL (?q=&tab=),
 * daftar Pengguna dan Produk dalam tabel Bootstrap 5 responsif,
 * aksi Edit & Hapus (SweetAlert2), serta waktu eksekusi query (< 1 detik).
 */

require_once __DIR__ . '/koneksi.php';

// Baca parameter pencarian dan filter tab dari query string (URL state)
$keyword   = trim((string) ($_GET['q'] ?? ''));
$tabRaw    = (string) ($_GET['tab'] ?? 'semua');
$activeTab = in_array($tabRaw, ['semua', 'pengguna', 'produk'], true) ? $tabRaw : 'semua';

// Ukur waktu eksekusi query database untuk verifikasi NFR-I.9 (< 1 detik)
$startTime = microtime(true);

if ($keyword !== '') {
    $daftarPengguna = $penggunaModel->search($keyword);
    $daftarProduk   = $produkModel->search($keyword);
} else {
    $daftarPengguna = $penggunaModel->getAll();
    $daftarProduk   = $produkModel->getAll();
}

$queryTimeMs = round((microtime(true) - $startTime) * 1000, 2);

// Kirim durasi query via HTTP header (tersembunyi di UI, tetap bisa dicek di DevTools Network)
header('X-Query-Time-Ms: ' . $queryTimeMs);

// Hitung ringkasan total stok dari data produk yang tampil
$totalStokProduk = 0;
foreach ($daftarProduk as $itemProduk) {
    $totalStokProduk += (int) $itemProduk['stok'];
}

/**
 * Helper kecil menyusun URL tab sambil mempertahankan kata kunci pencarian aktif.
 *
 * @param string $tab     Nilai tab ('semua' | 'pengguna' | 'produk')
 * @param string $keyword Kata kunci pencarian saat ini
 * @return string
 */
function buildFilterUrl(string $tab, string $keyword): string
{
    $params = [];
    if ($keyword !== '') {
        $params['q'] = $keyword;
    }
    if ($tab !== 'semua') {
        $params['tab'] = $tab;
    }

    return $params ? 'index.php?' . http_build_query($params) : 'index.php';
}

$pageTitle = 'Dashboard — SIMASET';
$activeNav = 'index';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Judul Halaman -->
<section class="simaset-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
        <h1 class="simaset-page-title">Rekap Data Pengguna &amp; Produk</h1>
        <p class="simaset-page-subtitle">
            Kelola data pengguna dan stok produk dari satu halaman kerja yang ringkas dan aman.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="create_pengguna.php" class="btn btn-plum">
            <i class="bi bi-person-plus" aria-hidden="true"></i>Tambah Pengguna
        </a>
        <a href="create_produk.php" class="btn btn-mauve">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Produk
        </a>
    </div>
</section>

<!-- Kartu Ringkasan Interaktif (Usable Cards) -->
<section class="row g-3 mb-4" aria-label="Ringkasan data">
    <div class="col-12 col-md-6">
        <div class="simaset-stat-card">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="simaset-stat-label">Total Pengguna</div>
                    <div class="simaset-stat-value tabular-nums"><?= count($daftarPengguna) ?></div>
                    <div class="simaset-stat-meta mt-1">
                        <?= $keyword !== '' ? 'Cocok dengan pencarian “' . e($keyword) . '”' : 'Terdaftar pada tabel pengguna' ?>
                    </div>
                </div>
                <div class="simaset-stat-icon" aria-hidden="true">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="simaset-stat-actions">
                <a href="#section-pengguna" class="btn btn-sm btn-blush-outline">
                    <i class="bi bi-arrow-down-circle" aria-hidden="true"></i>Lihat Tabel Pengguna
                </a>
                <a href="create_pengguna.php" class="btn btn-sm btn-plum">
                    <i class="bi bi-person-plus" aria-hidden="true"></i>Tambah Pengguna
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="simaset-stat-card">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="simaset-stat-label">Total Produk</div>
                    <div class="simaset-stat-value tabular-nums"><?= count($daftarProduk) ?></div>
                    <div class="simaset-stat-meta mt-1 tabular-nums">
                        Total stok tersedia: <strong><?= number_format($totalStokProduk, 0, ',', '.') ?></strong> unit
                    </div>
                </div>
                <div class="simaset-stat-icon is-mauve" aria-hidden="true">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
            <div class="simaset-stat-actions">
                <a href="#section-produk" class="btn btn-sm btn-blush-outline">
                    <i class="bi bi-arrow-down-circle" aria-hidden="true"></i>Lihat Tabel Produk
                </a>
                <a href="create_produk.php" class="btn btn-sm btn-mauve">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Produk
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Toolbar Pencarian & Filter Entitas -->
<section class="simaset-toolbar" aria-label="Pencarian dan filter data">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-7">
            <form method="GET" action="index.php" class="d-flex flex-column flex-sm-row gap-2" role="search">
                <?php if ($activeTab !== 'semua'): ?>
                    <input type="hidden" name="tab" value="<?= e($activeTab) ?>">
                <?php endif; ?>

                <div class="simaset-search-group flex-grow-1">
                    <label for="search-keyword" class="visually-hidden">Cari data pengguna atau produk</label>
                    <i class="bi bi-search text-muted" aria-hidden="true"></i>
                    <input
                        type="search"
                        id="search-keyword"
                        name="q"
                        class="form-control"
                        autocomplete="off"
                        placeholder="Cari nama, email, atau nama produk…"
                        value="<?= e($keyword) ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-plum px-3">
                        <i class="bi bi-search" aria-hidden="true"></i>Cari
                    </button>
                    <?php if ($keyword !== '' || $activeTab !== 'semua'): ?>
                        <a href="index.php" class="btn btn-blush-outline px-3">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="col-12 col-lg-5 d-flex justify-content-lg-end">
            <nav class="simaset-filter-tabs" aria-label="Filter tampilan tabel">
                <a
                    href="<?= e(buildFilterUrl('semua', $keyword)) ?>"
                    class="simaset-tab-pill <?= $activeTab === 'semua' ? 'is-active' : '' ?>"
                    <?= $activeTab === 'semua' ? 'aria-current="true"' : '' ?>>
                    Semua
                </a>
                <a
                    href="<?= e(buildFilterUrl('pengguna', $keyword)) ?>"
                    class="simaset-tab-pill <?= $activeTab === 'pengguna' ? 'is-active' : '' ?>"
                    <?= $activeTab === 'pengguna' ? 'aria-current="true"' : '' ?>>
                    Pengguna (<?= count($daftarPengguna) ?>)
                </a>
                <a
                    href="<?= e(buildFilterUrl('produk', $keyword)) ?>"
                    class="simaset-tab-pill <?= $activeTab === 'produk' ? 'is-active' : '' ?>"
                    <?= $activeTab === 'produk' ? 'aria-current="true"' : '' ?>>
                    Produk (<?= count($daftarProduk) ?>)
                </a>
            </nav>
        </div>
    </div>
</section>

<?php if ($activeTab === 'semua' || $activeTab === 'pengguna'): ?>
<!-- Kartu Tabel 1: Daftar Pengguna -->
<section id="section-pengguna" class="simaset-card simaset-section-anchor mb-4" aria-labelledby="heading-pengguna">
    <div class="simaset-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h2 id="heading-pengguna" class="simaset-card-title">
                <i class="bi bi-people" aria-hidden="true"></i>Daftar Pengguna
            </h2>
            <span class="simaset-count-pill tabular-nums"><?= count($daftarPengguna) ?></span>
        </div>
        <a href="create_pengguna.php" class="btn btn-sm btn-plum">
            <i class="bi bi-person-plus" aria-hidden="true"></i>Tambah Pengguna
        </a>
    </div>

    <div class="table-responsive">
        <table class="table simaset-table align-middle">
            <thead>
                <tr>
                    <th scope="col" class="text-center" style="width: 80px;">ID</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col" class="text-center" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daftarPengguna) > 0): ?>
                    <?php foreach ($daftarPengguna as $row): ?>
                        <tr>
                            <td class="text-center tabular-nums">
                                <span class="simaset-id-chip"><?= e($row['id_pengguna']) ?></span>
                            </td>
                            <td class="fw-semibold text-break"><?= e($row['nama']) ?></td>
                            <td class="text-break"><?= e($row['email']) ?></td>
                            <td class="text-center text-nowrap">
                                <a
                                    href="update_pengguna.php?id=<?= e($row['id_pengguna']) ?>"
                                    class="btn btn-edit-soft me-1"
                                    aria-label="Edit pengguna <?= e($row['nama']) ?>">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>Edit
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-delete-soft btn-hapus"
                                    data-url="delete.php?table=pengguna&amp;id=<?= e($row['id_pengguna']) ?>"
                                    data-label="pengguna &quot;<?= e($row['nama']) ?>&quot;"
                                    aria-label="Hapus pengguna <?= e($row['nama']) ?>">
                                    <i class="bi bi-trash" aria-hidden="true"></i>Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="p-0">
                            <div class="simaset-empty-state">
                                <div class="simaset-empty-icon" aria-hidden="true">
                                    <i class="bi bi-person-x"></i>
                                </div>
                                <p class="fw-semibold mb-1">
                                    <?= $keyword !== '' ? 'Tidak ada data pengguna yang cocok dengan “' . e($keyword) . '”…' : 'Tidak ada data pengguna…' ?>
                                </p>
                                <p class="small mb-3">
                                    <?= $keyword !== '' ? 'Coba kata kunci lain atau reset pencarian.' : 'Tambahkan pengguna pertama untuk mulai mengelola daftar.' ?>
                                </p>
                                <?php if ($keyword !== ''): ?>
                                    <a href="index.php" class="btn btn-sm btn-blush-outline">Reset Pencarian</a>
                                <?php else: ?>
                                    <a href="create_pengguna.php" class="btn btn-sm btn-plum">
                                        <i class="bi bi-person-plus" aria-hidden="true"></i>Tambah Pengguna
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

<?php if ($activeTab === 'semua' || $activeTab === 'produk'): ?>
<!-- Kartu Tabel 2: Daftar Produk -->
<section id="section-produk" class="simaset-card simaset-section-anchor mb-4" aria-labelledby="heading-produk">
    <div class="simaset-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h2 id="heading-produk" class="simaset-card-title">
                <i class="bi bi-box-seam" aria-hidden="true"></i>Daftar Produk
            </h2>
            <span class="simaset-count-pill tabular-nums"><?= count($daftarProduk) ?></span>
        </div>
        <a href="create_produk.php" class="btn btn-sm btn-mauve">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table simaset-table align-middle">
            <thead>
                <tr>
                    <th scope="col" class="text-center" style="width: 80px;">ID</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col" class="text-end" style="width: 170px;">Harga</th>
                    <th scope="col" class="text-center" style="width: 110px;">Stok</th>
                    <th scope="col" class="text-center" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daftarProduk) > 0): ?>
                    <?php foreach ($daftarProduk as $row): ?>
                        <tr>
                            <td class="text-center tabular-nums">
                                <span class="simaset-id-chip"><?= e($row['id_produk']) ?></span>
                            </td>
                            <td class="fw-semibold text-break"><?= e($row['nama_produk']) ?></td>
                            <td class="text-end fw-semibold tabular-nums text-nowrap">
                                <?= e(formatRupiah((int) $row['harga'])) ?>
                            </td>
                            <td class="text-center tabular-nums">
                                <span class="simaset-stock-badge <?= (int) $row['stok'] > 0 ? 'is-available' : 'is-empty' ?>">
                                    <?= e($row['stok']) ?>
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a
                                    href="update_produk.php?id=<?= e($row['id_produk']) ?>"
                                    class="btn btn-edit-soft me-1"
                                    aria-label="Edit produk <?= e($row['nama_produk']) ?>">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>Edit
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-delete-soft btn-hapus"
                                    data-url="delete.php?table=produk&amp;id=<?= e($row['id_produk']) ?>"
                                    data-label="produk &quot;<?= e($row['nama_produk']) ?>&quot;"
                                    aria-label="Hapus produk <?= e($row['nama_produk']) ?>">
                                    <i class="bi bi-trash" aria-hidden="true"></i>Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="p-0">
                            <div class="simaset-empty-state">
                                <div class="simaset-empty-icon" aria-hidden="true">
                                    <i class="bi bi-box"></i>
                                </div>
                                <p class="fw-semibold mb-1">
                                    <?= $keyword !== '' ? 'Tidak ada data produk yang cocok dengan “' . e($keyword) . '”…' : 'Tidak ada data produk…' ?>
                                </p>
                                <p class="small mb-3">
                                    <?= $keyword !== '' ? 'Coba kata kunci lain atau reset pencarian.' : 'Tambahkan produk pertama untuk mengisi katalog.' ?>
                                </p>
                                <?php if ($keyword !== ''): ?>
                                    <a href="index.php" class="btn btn-sm btn-blush-outline">Reset Pencarian</a>
                                <?php else: ?>
                                    <a href="create_produk.php" class="btn btn-sm btn-mauve">
                                        <i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Produk
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
