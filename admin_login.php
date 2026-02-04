<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $query = "SELECT * FROM tb_admin WHERE username = '$user'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($pass, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin_panel.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <style>
        body { font-family: sans-serif; background: #1b4332; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 35px; border-radius: 12px; width: 320px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .err { color: #d00000; background: #ffdfdf; padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 13px; border: 1px solid #ffb3b3; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #081c15; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .btn-reg { display: block; width: 100%; padding: 10px; background: #ffffff; color: #1b4332; border: 2px solid #1b4332; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 10px; text-decoration: none; font-size: 14px; box-sizing: border-box; }
        .btn-reg:hover { background: #f0f0f0; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🔐 Login Admin</h2>
        <?php if($error) echo "<div class='err'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">MASUK PANEL</button>
        </form>
        
        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
        
        <p style="font-size: 12px; color: #666;">Belum punya akun admin?</p>
        <a href="admin_register.php" class="btn-reg">BUAT AKUN ADMIN</a>
    </div>
</body>
</html>