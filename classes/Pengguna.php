<?php
/**
 * Class Pengguna
 *
 * Mengelola validasi, pencarian, dan operasi CRUD untuk tabel `pengguna`.
 * Seluruh query DML menggunakan Prepared Statements (NFR-I.6 / NFR-S.1)
 * untuk mencegah serangan SQL Injection.
 */
class Pengguna
{
    /** @var mysqli Koneksi aktif MySQLi */
    private mysqli $conn;

    /** @var string Nama tabel entitas pengguna */
    private string $table = 'pengguna';

    /**
     * Konstruktor Pengguna.
     *
     * @param mysqli $conn Koneksi aktif MySQLi
     */
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Mengambil seluruh data pengguna diurutkan dari ID terbaru (DESC)
     * menggunakan Prepared Statement.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->conn->prepare("SELECT id_pengguna, nama, email FROM {$this->table} ORDER BY id_pengguna DESC");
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
     * Mencari data pengguna berdasarkan kata kunci pada kolom nama atau email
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
            "SELECT id_pengguna, nama, email FROM {$this->table} WHERE nama LIKE ? OR email LIKE ? ORDER BY id_pengguna DESC"
        );
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('ss', $pattern, $pattern);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        return $rows;
    }

    /**
     * Mengambil satu data pengguna berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID pengguna
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id_pengguna, nama, email FROM {$this->table} WHERE id_pengguna = ? LIMIT 1");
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
     * Memeriksa apakah alamat email sudah terdaftar di tabel pengguna
     * untuk menjaga integritas constraint UNIQUE.
     *
     * @param string   $email     Alamat email yang diperiksa
     * @param int|null $excludeId ID pengguna yang dikecualikan saat mode ubah data
     * @return bool
     */
    public function isEmailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->conn->prepare("SELECT id_pengguna FROM {$this->table} WHERE email = ? AND id_pengguna != ? LIMIT 1");
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param('si', $email, $excludeId);
        } else {
            $stmt = $this->conn->prepare("SELECT id_pengguna FROM {$this->table} WHERE email = ? LIMIT 1");
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param('s', $email);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result && $result->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    /**
     * Memvalidasi input formulir pengguna di sisi server:
     * wajib isi, batas 100 karakter, format email valid, serta keunikan email.
     *
     * @param string   $nama      Nama pengguna
     * @param string   $email     Alamat email pengguna
     * @param int|null $excludeId ID pengguna saat mode edit
     * @return array<string, string> Daftar pesan error per field (kosong jika valid)
     */
    public function validate(string $nama, string $email, ?int $excludeId = null): array
    {
        $errors     = [];
        $namaClean  = trim($nama);
        $emailClean = trim($email);

        // Validasi kolom Nama
        if ($namaClean === '') {
            $errors['nama'] = 'Nama wajib diisi. Masukkan nama lengkap pengguna.';
        } elseif (mb_strlen($namaClean) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        }

        // Validasi kolom Email
        if ($emailClean === '') {
            $errors['email'] = 'Email wajib diisi. Masukkan alamat email aktif.';
        } elseif (mb_strlen($emailClean) > 100) {
            $errors['email'] = 'Email maksimal 100 karakter.';
        } elseif (!filter_var($emailClean, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid. Gunakan format seperti nama@domain.ac.id.';
        } elseif ($this->isEmailExists($emailClean, $excludeId)) {
            $errors['email'] = 'Email sudah terdaftar. Gunakan alamat email lain.';
        }

        return $errors;
    }

    /**
     * Menyimpan data pengguna baru menggunakan Prepared Statement.
     *
     * @param string $nama  Nama pengguna
     * @param string $email Email pengguna
     * @return bool
     */
    public function create(string $nama, string $email): bool
    {
        $namaClean  = trim($nama);
        $emailClean = trim($email);

        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nama, email) VALUES (?, ?)");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ss', $namaClean, $emailClean);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Memperbarui data pengguna berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int    $id    ID pengguna
     * @param string $nama  Nama baru
     * @param string $email Email baru
     * @return bool
     */
    public function update(int $id, string $nama, string $email): bool
    {
        $namaClean  = trim($nama);
        $emailClean = trim($email);

        $stmt = $this->conn->prepare("UPDATE {$this->table} SET nama = ?, email = ? WHERE id_pengguna = ?");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssi', $namaClean, $emailClean, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus data pengguna berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID pengguna
     * @return bool True jika minimal satu baris terhapus
     */
    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_pengguna = ?");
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
