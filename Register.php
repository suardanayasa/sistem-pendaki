<?php
session_start();
require_once 'config.php';
require_once 'ClassPendaki.php';

$pendakiObj = new Pendaki($dbObj);
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = $dbObj->clean_input($_POST['nik']);
    
    // Cek NIK duplikat menggunakan method query dari Database object
    $check = $dbObj->query("SELECT * FROM tbpendaki WHERE nik = '$nik'");
    
    if ($check->num_rows > 0) {
        $msg = "<p style='color:red'>NIK sudah terdaftar!</p>";
    } else {
        // Eksekusi registrasi OOP
        if ($pendakiObj->register($_POST)) {
            $msg = "<p style='color:green'>Pendaftaran Berhasil! Mengalihkan...</p>";
            header("refresh:2;url=index.php");
        } else {
            $msg = "<p style='color:red'>Gagal mendaftar, coba lagi.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pendaki</title>
    <style>
        body { font-family: sans-serif; background: #40916c; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .box { background: white; padding: 25px; border-radius: 10px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        input { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 10px; background: #1b4332; color: white; border: none; cursor: pointer; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="text-align:center; color: #1b4332;">Registrasi Pendaki</h2>
        <?= $msg ?>
        <form method="POST">
            <input type="text" name="nama_pendaki" placeholder="Nama Lengkap" required>
            <input type="text" name="nik" placeholder="NIK (16 Digit)" maxlength="16" required>
            <input type="text" name="alamat" placeholder="Alamat Lengkap" required>
            <div style="display: flex; gap: 10px;">
                <input type="number" name="umur" placeholder="Umur" required>
                <input type="number" name="tinggi" placeholder="Tinggi (cm)" required>
            </div>
            <input type="text" name="no_hp" placeholder="Nomor HP" required>
            <label style="font-size: 12px; color: #666;">Rencana Tanggal Naik:</label>
            <input type="date" name="tgl_naik" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">DAFTAR SEKARANG</button>
        </form>
        <p style="text-align:center; font-size: 14px;">Sudah punya akun? <a href="index.php" style="color: #1b4332; font-weight: bold;">Login</a></p>
    </div>
</body>
</html>