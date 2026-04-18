<?php
session_start();

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "db_kolaborasa";
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_error) {
            die("Koneksi Gagal: " . $this->conn->connect_error);
        }
    }

    public static function login($user, $pass) {
        $db = new self();
        $stmt = $db->conn->prepare("SELECT * FROM users WHERE nama = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        if ($res && password_verify($pass, $res['password'])) {
            $_SESSION['admin'] = $res['nama'];
            return true;
        }
        return false;
    }
}

class Proyek extends Database {
    public function tampilSemua() {
        return $this->conn->query("SELECT * FROM proyek ORDER BY id DESC");
    }

    public function simpan($nama, $desc, $file) {
        $folder = "uploads/";
        // Buat folder otomatis jika belum ada
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $namaFile = time() . "_" . basename($file['name']);
        $targetFilePath = $folder . $namaFile;

        if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
            $stmt = $this->conn->prepare("INSERT INTO proyek (nama_proyek, deskripsi, nama_file) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nama, $desc, $namaFile);
            return $stmt->execute();
        }
        return false;
    }

    public function hapus($id) {
        // Ambil nama file dulu untuk dihapus dari folder
        $stmtFile = $this->conn->prepare("SELECT nama_file FROM proyek WHERE id = ?");
        $stmtFile->bind_param("i", $id);
        $stmtFile->execute();
        $res = $stmtFile->get_result()->fetch_assoc();
        
        if ($res && file_exists("uploads/" . $res['nama_file'])) {
            unlink("uploads/" . $res['nama_file']);
        }

        $stmt = $this->conn->prepare("DELETE FROM proyek WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}