<?php
// Memanggil file induk agar bisa diwarisi fungsinya
require_once 'ClassPendaki.php';

// Class Admin mewarisi (extends) Class Pendaki
class Admin extends Pendaki {

    /**
     * Fitur Khusus Admin: Menghapus semua data pendaki (Reset)
     * Ini adalah contoh penambahan fungsi di class anak (Inheritance)
     */
    public function hapusSemuaData() {
        // Kita menggunakan properti $db yang diwarisi dari induk
        // Catatan: Pastikan di ClassPendaki properti $db diubah menjadi 'protected'
        $sql = "TRUNCATE TABLE tbpendaki";
        return $this->db->query($sql);
    }
}
?>