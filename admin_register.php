<?php
session_start();
require_once 'config.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];
    
    // Enkripsi password agar aman dan sesuai dengan password_verify()
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    // Cek apakah username sudah ada
    $check = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username = '$user'");
    
    if (mysqli_num_rows($check) > 0) {
        $msg = "<div class='err'>Username sudah terdaftar!</div>";
    } else {
        // Simpan ke database
        $sql = "INSERT INTO tb_admin (username, password) VALUES ('$user', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            $msg = "<div class='success'>Admin berhasil dibuat! Silakan <a href='admin_login.php'>Login</a></div>";
        } else {
            $msg = "<div class='err'>Gagal mendaftar: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Admin Baru</title>
    <style>
        body { font-family: sans-serif; background: #081c15; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 10px; width: 320px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #1b4332; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        .err { color: red; margin-bottom: 10px; font-size: 14px; }
        .success { color: green; margin-bottom: 10px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>📝 Daftar Admin Baru</h2>
        <?= $msg ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Buat Username Admin" required>
            <input type="password" name="password" placeholder="Buat Password Admin" required>
            <button type="submit">DAFTAR ADMIN</button>
        </form>
        <p style="font-size: 13px;"><a href="admin_login.php">Kembali ke Login</a></p>
    </div>
</body>
</html>