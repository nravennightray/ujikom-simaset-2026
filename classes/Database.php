<?php
/**
 * Class Database
 *
 * Mengelola koneksi ke basis data MySQL/MariaDB menggunakan ekstensi MySQLi (OOP).
 * Memenuhi unit kompetensi J.620100.018.02 (Pemrograman Berorientasi Objek)
 * dan J.620100.021.02 (Menerapkan Akses Basis Data).
 */
class Database
{
    /** @var string Alamat host server database */
    private string $host;

    /** @var string Username server database */
    private string $user;

    /** @var string Password server database */
    private string $pass;

    /** @var string Nama database yang digunakan */
    private string $dbName;

    /** @var int Nomor port TCP server database */
    private int $port;

    /** @var mysqli Objek koneksi aktif MySQLi */
    private mysqli $conn;

    /**
     * Konstruktor Database.
     * Menggunakan kredensial default Laragon (localhost, root, tanpa password, db_simaset)
     * dan mendukung override lewat environment variable SIMASET_DB_* atau argumen konstruktor.
     *
     * @param string|null $host   Host database
     * @param string|null $user   Username database
     * @param string|null $pass   Password database
     * @param string|null $dbName Nama database
     * @param int|null    $port   Port TCP database
     */
    public function __construct(
        ?string $host = null,
        ?string $user = null,
        ?string $pass = null,
        ?string $dbName = null,
        ?int $port = null
    ) {
        $this->host   = $host   ?? (getenv('SIMASET_DB_HOST') ?: 'localhost');
        $this->user   = $user   ?? (getenv('SIMASET_DB_USER') ?: 'root');
        $this->pass   = $pass   ?? (getenv('SIMASET_DB_PASS') !== false ? (string) getenv('SIMASET_DB_PASS') : '');
        $this->dbName = $dbName ?? (getenv('SIMASET_DB_NAME') ?: 'db_simaset');
        $this->port   = $port   ?? (int) (getenv('SIMASET_DB_PORT') ?: 3306);

        // Matikan pelaporan exception mentah agar pesan kegagalan koneksi dapat dikendalikan
        mysqli_report(MYSQLI_REPORT_OFF);

        // Buka koneksi MySQLi ke server database
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbName, $this->port);

        if ($this->conn->connect_error) {
            http_response_code(500);
            die('Koneksi database gagal: ' . htmlspecialchars($this->conn->connect_error, ENT_QUOTES, 'UTF-8'));
        }

        // Gunakan charset utf8mb4 agar karakter khusus dan Unicode tersimpan aman
        $this->conn->set_charset('utf8mb4');
    }

    /**
     * Mengembalikan objek koneksi MySQLi yang sedang aktif.
     *
     * @return mysqli
     */
    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    /**
     * Menutup koneksi database secara eksplisit.
     *
     * @return void
     */
    public function close(): void
    {
        if (isset($this->conn)) {
            $this->conn->close();
        }
    }
}
