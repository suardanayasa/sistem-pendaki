<?php
session_start();
// Tetap gunakan WITA sesuai lokasi Anda
date_default_timezone_set('Asia/Makassar'); 

require_once 'config.php';

if (!isset($_SESSION['nik'])) {
    header("Location: index.php");
    exit();
}

$nik_session = $_SESSION['nik'];

// --- LOGIKA UPLOAD FOTO ---
if (isset($_POST['upload_foto']) && isset($_FILES['foto_pendaki'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $ext = pathinfo($_FILES["foto_pendaki"]["name"], PATHINFO_EXTENSION);
    $nama_file_baru = "foto_" . $nik_session . "_" . time() . "." . $ext;
    $target_file = $target_dir . $nama_file_baru;

    if (move_uploaded_file($_FILES["foto_pendaki"]["tmp_name"], $target_file)) {
        mysqli_query($conn, "UPDATE tbpendaki SET foto = '$nama_file_baru' WHERE nik = '$nik_session'");
        header("Location: dashboard.php");
        exit();
    }
}

$query = "SELECT * FROM tbpendaki WHERE nik = '$nik_session'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// --- LOGIKA PENCAPAIAN ---
$total_mendaki = isset($data['total_mendaki']) ? $data['total_mendaki'] : 1;
$jam_tercepat = "Belum ada rekor"; 

if (!empty($data['tgl_naik']) && !empty($data['tgl_checkout'])) {
    $awal  = new DateTime($data['tgl_naik']);
    $akhir = new DateTime($data['tgl_checkout']);
    $diff  = $awal->diff($akhir);
    
    $total_jam_angka = ($diff->days * 24) + $diff->h;
    $jam_tercepat = $total_jam_angka . " Jam " . $diff->i . " Menit";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pendaki</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; }
        .navbar { background: #2d6a4f; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 800px; margin: 30px auto; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #2d6a4f; }
        .achievement-container { display: flex; gap: 15px; margin-bottom: 25px; }
        .achievement-box { flex: 1; background: linear-gradient(135deg, #1b4332, #2d6a4f); color: white; padding: 15px; border-radius: 10px; text-align: center; }
        .achievement-box div { font-size: 18px; font-weight: bold; margin-top: 5px; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .info-table th, .info-table td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        .badge { padding: 5px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; }
        .status-naik { background: #fff3cd; color: #856404; }
        .status-selesai { background: #d1e7dd; color: #0f5132; }
        .btn-logout { background: #e63946; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; font-weight: bold; }
        .foto-container { text-align: center; margin-bottom: 20px; }
        .img-profil { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #2d6a4f; margin-bottom: 10px; }
        .btn-kamera { background: #2d6a4f; color: white; padding: 8px 20px; border-radius: 5px; cursor: pointer; font-size: 14px; display: inline-block; font-weight: bold; transition: 0.3s; }
        .btn-kamera:hover { background: #1b4332; }
    </style>
</head>
<body>

    <div class="navbar">
        <span style="font-size: 20px; font-weight: bold;">🏔️ Sistem Pendaki</span>
        <div class="nav-links">
            <a href="about_us.php" style="color: white; text-decoration: none; margin-right: 20px;">Tentang Kami</a>
            <a href="logout.php" class="btn-logout" onclick="return confirm('Keluar?')">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="achievement-container">
            <div class="achievement-box">
                <small>🏆 Total Mendaki</small>
                <div><?php echo $total_mendaki; ?> Kali</div>
            </div>
            <div class="achievement-box" style="background: linear-gradient(135deg, #40916c, #52b788);">
                <small>⚡ Rekor Tercepat</small>
                <div><?php echo $jam_tercepat; ?></div>
            </div>
        </div>

        <div class="card">
            <div class="foto-container">
                <?php 
                $gambar = (!empty($data['foto'])) ? 'uploads/'.$data['foto'] : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                ?>
                <img src="<?php echo $gambar; ?>" class="img-profil">
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <label class="btn-kamera">
                        Upload Foto <input type="file" name="foto_pendaki" accept="image/*" capture="environment" style="display:none;" onchange="this.form.submit()">
                    </label>
                    <input type="hidden" name="upload_foto" value="1">
                </form>
            </div>

            <h2>Profil & Status Pendakian</h2>
            <p>Halo, <strong><?php echo htmlspecialchars($data['nama_pendaki']); ?></strong>!</p>
            
            <table class="info-table">
                <tr>
                    <th>NIK</th>
                    <td>: <?php echo htmlspecialchars($data['nik']); ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>: 
                        <?php if($data['tgl_checkout']): ?>
                            <span class="badge status-selesai">✅ Selesai (Sudah Turun)</span>
                        <?php else: ?>
                            <span class="badge status-naik">🧗 Sedang Mendaki</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Waktu Naik</th>
                    <td>: <?php echo date('d M Y, H:i', strtotime($data['tgl_naik'])); ?> WITA</td>
                </tr>
                <tr>
                    <th>Waktu Turun</th>
                    <td>: 
                        <?php 
                        if (!empty($data['tgl_checkout'])) {
                            echo "<strong>" . date('d M Y, H:i', strtotime($data['tgl_checkout'])) . " WITA</strong>";
                        } else {
                            echo "<span style='color: #856404; font-style: italic;'>Menunggu konfirmasi turun dari Admin...</span>";
                        }
                        ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>

</body>
</html>