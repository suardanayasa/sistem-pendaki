<?php
session_start();
require_once 'config.php';
require_once 'ClassPendaki.php';

$pendakiObj = new Pendaki($dbObj); // Inisialisasi Objek Pendaki
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_pendaki'];
    $password = $_POST['password'];

    // Memanggil logika login dari class
    $user = $pendakiObj->login($nama, $password);

    if ($user) {
        $_SESSION['nik'] = $user['nik'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Nama atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Pendaki</title>
    <style>
        body { font-family: sans-serif; background: #2d6a4f; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 10px; width: 320px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: rgb(45, 106, 79); color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .error { color: #e63946; margin-bottom: 10px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🏔️ Login Pendaki</h2>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="nama_pendaki" placeholder="Nama Lengkap" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">MASUK</button>
        </form>
        <p style="font-size: 14px; margin-top: 15px;">Belum punya akun? <a href="register.php" style="color: #2d6a4f; font-weight: bold;">Daftar</a></p>
    </div>
</body>
</html>