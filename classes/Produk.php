<?php
/**
 * Class Produk
 *
 * Mengelola validasi, pencarian, dan operasi CRUD untuk tabel `produk`.
 * Seluruh query DML menggunakan Prepared Statements (NFR-I.6 / NFR-S.1)
 * untuk mencegah serangan SQL Injection.
 */
class Produk
{
    /** @var int Batas maksimum nilai signed INT(11) MySQL */
    private const MAX_INT_MYSQL = 2147483647;

    /** @var mysqli Koneksi aktif MySQLi */
    private mysqli $conn;

    /** @var string Nama tabel entitas produk */
    private string $table = 'produk';

    /**
     * Konstruktor Produk.
     *
     * @param mysqli $conn Koneksi aktif MySQLi
     */
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Mengambil seluruh data produk diurutkan dari ID terbaru (DESC)
     * menggunakan Prepared Statement.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->conn->prepare("SELECT id_produk, nama_produk, harga, stok FROM {$this->table} ORDER BY id_produk DESC");
        if (!$stmt) {
            return [];
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        return $rows;
    }

    /**
     * Mencari data produk berdasarkan kata kunci pada nama_produk
     * menggunakan Prepared Statement (LIKE ?).
     *
     * @param string $keyword Kata kunci pencarian
     * @return array<int, array<string, mixed>>
     */
    public function search(string $keyword): array
    {
        $clean = trim($keyword);
        if ($clean === '') {
            return $this->getAll();
        }

        $pattern = '%' . $clean . '%';
        $stmt = $this->conn->prepare(
            "SELECT id_produk, nama_produk, harga, stok FROM {$this->table} WHERE nama_produk LIKE ? ORDER BY id_produk DESC"
        );
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('s', $pattern);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        return $rows;
    }

    /**
     * Mengambil satu data produk berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID produk
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id_produk, nama_produk, harga, stok FROM {$this->table} WHERE id_produk = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $data ?: null;
    }

    /**
     * Memvalidasi input formulir produk di sisi server:
     * nama wajib (maks. 100 karakter), harga & stok wajib angka bulat >= 0 dan <= 2147483647.
     *
     * @param string $namaProduk Nama produk
     * @param string $harga      Input harga mentah dari formulir
     * @param string $stok       Input stok mentah dari formulir
     * @return array<string, string> Daftar pesan error per field (kosong jika valid)
     */
    public function validate(string $namaProduk, string $harga, string $stok): array
    {
        $errors     = [];
        $namaClean  = trim($namaProduk);
        $hargaClean = trim($harga);
        $stokClean  = trim($stok);

        // Validasi kolom Nama Produk
        if ($namaClean === '') {
            $errors['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaClean) > 100) {
            $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        // Validasi kolom Harga (bilangan bulat 0..MAX_INT_MYSQL)
        if ($hargaClean === '') {
            $errors['harga'] = 'Harga wajib diisi.';
        } elseif (!preg_match('/^-?\d+$/', $hargaClean)) {
            $errors['harga'] = 'Harga harus berupa angka bulat tanpa huruf atau simbol.';
        } elseif ((int) $hargaClean < 0) {
            $errors['harga'] = 'Harga tidak boleh negatif (minimal 0).';
        } elseif (strlen(ltrim($hargaClean, '0')) > 10 || (int) $hargaClean > self::MAX_INT_MYSQL) {
            $errors['harga'] = 'Harga melebihi batas maksimal 2.147.483.647.';
        }

        // Validasi kolom Stok (bilangan bulat 0..MAX_INT_MYSQL)
        if ($stokClean === '') {
            $errors['stok'] = 'Stok wajib diisi.';
        } elseif (!preg_match('/^-?\d+$/', $stokClean)) {
            $errors['stok'] = 'Stok harus berupa angka bulat tanpa huruf atau simbol.';
        } elseif ((int) $stokClean < 0) {
            $errors['stok'] = 'Stok tidak boleh negatif (minimal 0).';
        } elseif (strlen(ltrim($stokClean, '0')) > 10 || (int) $stokClean > self::MAX_INT_MYSQL) {
            $errors['stok'] = 'Stok melebihi batas maksimal 2.147.483.647.';
        }

        return $errors;
    }

    /**
     * Menyimpan data produk baru menggunakan Prepared Statement.
     *
     * @param string $namaProduk Nama produk
     * @param int    $harga      Harga produk dalam Rupiah
     * @param int    $stok       Jumlah stok tersedia
     * @return bool
     */
    public function create(string $namaProduk, int $harga, int $stok): bool
    {
        $namaClean = trim($namaProduk);

        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nama_produk, harga, stok) VALUES (?, ?, ?)");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('sii', $namaClean, $harga, $stok);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Memperbarui data produk berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int    $id         ID produk
     * @param string $namaProduk Nama produk baru
     * @param int    $harga      Harga baru
     * @param int    $stok       Stok baru
     * @return bool
     */
    public function update(int $id, string $namaProduk, int $harga, int $stok): bool
    {
        $namaClean = trim($namaProduk);

        $stmt = $this->conn->prepare("UPDATE {$this->table} SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('siii', $namaClean, $harga, $stok, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus data produk berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID produk
     * @return bool True jika minimal satu baris terhapus
     */
    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_produk = ?");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $id);
        $success  = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $success && $affected > 0;
    }
}
