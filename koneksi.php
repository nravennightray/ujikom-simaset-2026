<?php
/**
 * koneksi.php
 *
 * File bootstrap utama aplikasi SIMASET:
 * - Memulai sesi PHP untuk flash notification (SweetAlert2)
 * - Memuat kelas OOP Database, Pengguna, dan Produk (J.620100.018.02)
 * - Menyediakan fungsi helper terstruktur (J.620100.017.02):
 *   e(), setFlash(), getFlash(), formatRupiah(), redirect()
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Muat kelas-kelas OOP
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

// Inisialisasi koneksi database dan model entitas
$database      = new Database();
$conn          = $database->getConnection();
$penggunaModel = new Pengguna($conn);
$produkModel   = new Produk($conn);

/**
 * Menyanitasi output HTML untuk mencegah serangan Cross-Site Scripting (XSS).
 *
 * @param mixed $string Nilai yang akan ditampilkan di HTML
 * @return string
 */
function e(mixed $string): string
{
    return htmlspecialchars((string) ($string ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Menyimpan pesan notifikasi sementara (flash message) ke session
 * untuk ditampilkan melalui SweetAlert2 pada halaman berikutnya.
 *
 * @param string $icon  Tipe ikon SweetAlert2 ('success', 'error', 'warning', 'info')
 * @param string $title Judul notifikasi
 * @param string $text  Isi pesan notifikasi
 * @return void
 */
function setFlash(string $icon, string $title, string $text): void
{
    $_SESSION['flash'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

/**
 * Mengambil lalu menghapus flash message dari session agar hanya tampil sekali.
 *
 * @return array<string, string>|null
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Memformat angka integer menjadi string mata uang Rupiah (Rp 10.000.000).
 *
 * @param int $nominal Nilai nominal dalam Rupiah
 * @return string
 */
function formatRupiah(int $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

/**
 * Mengalihkan halaman melalui HTTP Location header dan menghentikan eksekusi skrip.
 *
 * @param string $url URL tujuan redirect
 * @return void
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
