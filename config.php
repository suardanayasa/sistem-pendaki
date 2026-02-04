<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "db_datapendaki";
    public $conn;

    // Method untuk koneksi otomatis saat objek dibuat (Unit J.620100.021.02)
    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    // Method untuk membersihkan input agar aman dari SQL Injection (Unit J.620100.016.01)
    public function clean_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $this->conn->real_escape_string($data);
    }

    // Method untuk menjalankan query database
    public function query($sql) {
        return $this->conn->query($sql);
    }
}

// Inisialisasi Objek Database
$dbObj = new Database();
// Variabel pendukung untuk kode lama yang masih pakai mysqli_ prosedural
$conn = $dbObj->conn; 
?>