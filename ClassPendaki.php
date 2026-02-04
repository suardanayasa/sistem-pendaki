<?php
/**
 * Class Pendaki
 * Berfungsi sebagai Superclass (Induk) untuk mengelola data pendakian.
 * Menerapkan prinsip OOP: Encapsulation dan Protected Properties.
 */
class Pendaki {
    // Diubah menjadi protected agar bisa diakses oleh Class Anak (Inheritance)
    protected $db; 

    // Dependency Injection: Menghubungkan class dengan objek Database
    public function __construct($databaseObject) {
        $this->db = $databaseObject;
    }

    /**
     * Mengambil semua data pendaki ke dalam Array
     * Dilengkapi fitur Searching dan Sorting menggunakan Array Manipulation
     * Memenuhi unit kompetensi implementasi pemrograman terstruktur & array.
     */
    public function getAll($keyword = '', $sort = '') {
        $sql = "SELECT * FROM tbpendaki";
        $result = $this->db->query($sql);
        $data_array = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data_array[] = $row;
            }
        }

        // --- Logika Searching di dalam Array ---
        if ($keyword != '') {
            $data_array = array_filter($data_array, function($item) use ($keyword) {
                return stripos($item['nama_pendaki'], $keyword) !== false || 
                       stripos($item['nik'], $keyword) !== false;
            });
        }

        // --- Logika Sorting di dalam Array ---
        if ($sort == 'nama') {
            usort($data_array, function($a, $b) {
                // MENGGUNAKAN strcasecmp agar "A" dan "a" dianggap sama saat diurutkan
                return strcasecmp($a['nama_pendaki'], $b['nama_pendaki']);
            });
        } elseif ($sort == 'umur') {
            usort($data_array, function($a, $b) {
                return $a['umur'] - $b['umur'];
            });
        }

        return $data_array;
    }

    /**
     * Method Registrasi User
     * Menerapkan keamanan password_hash (Best Practices)
     */
    public function register($data) {
        $nama    = $this->db->clean_input($data['nama_pendaki']);
        $nik     = $this->db->clean_input($data['nik']);
        $alamat  = $this->db->clean_input($data['alamat']);
        $umur    = $this->db->clean_input($data['umur']);
        $tinggi  = $this->db->clean_input($data['tinggi']);
        $hp      = $this->db->clean_input($data['no_hp']);
        $tgl     = $this->db->clean_input($data['tgl_naik']);
        $pass    = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO tbpendaki (nama_pendaki, nik, alamat, umur, tinggi, no_hp, tgl_naik, password) 
                VALUES ('$nama', '$nik', '$alamat', '$umur', '$tinggi', '$hp', '$tgl', '$pass')";
        return $this->db->query($sql);
    }

    /**
     * Method Login User
     * Verifikasi kredensial menggunakan password_verify
     */
    public function login($nama, $password) {
        $nama_bersih = $this->db->clean_input($nama);
        $result = $this->db->query("SELECT * FROM tbpendaki WHERE nama_pendaki = '$nama_bersih'");
        
        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                return $row;
            }
        }
        return false;
    }

    /**
     * Method Checkout / Turun Gunung
     * Berfungsi sebagai Prosedur (Aksi langsung ke DB)
     */
    public function checkout($id) {
        $id_bersih = $this->db->clean_input($id);
        $tgl_sekarang = date('Y-m-d H:i:s');
        return $this->db->query("UPDATE tbpendaki SET tgl_checkout = '$tgl_sekarang' WHERE id = '$id_bersih'");
    }

    /**
     * Method Hapus Data
     */
    public function delete($id) {
        $id_bersih = $this->db->clean_input($id);
        return $this->db->query("DELETE FROM tbpendaki WHERE id = '$id_bersih'");
    }

    /**
     * Method Start Ulang Pendakian (Check-in Baru)
     */
    public function startUlang($id) {
        $id_bersih = $this->db->clean_input($id);
        $tgl_sekarang = date('Y-m-d H:i:s');
        return $this->db->query("UPDATE tbpendaki SET tgl_naik = '$tgl_sekarang', tgl_checkout = NULL WHERE id = '$id_bersih'");
    }
}
?>