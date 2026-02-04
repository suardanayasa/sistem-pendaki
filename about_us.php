<?php
session_start();
// Halaman ini bisa diakses tanpa login, tapi jika ingin diproteksi 
// seperti dashboard, aktifkan pengecekan session di bawah ini:
/*
if (!isset($_SESSION['nik'])) {
    header("Location: index.php");
    exit();
}
*/
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Sistem Pendaki</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; line-height: 1.6; }
        .navbar { background: #2d6a4f; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 800px; margin: 30px auto; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #2d6a4f; }
        
        h2 { color: #2d6a4f; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        h3 { color: #1b4332; margin-top: 25px; }
        
        .mission-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .mission-item { background: #f8fcfb; padding: 15px; border-left: 4px solid #40916c; border-radius: 4px; }
        
        .back-link { display: inline-block; margin-top: 25px; color: #2d6a4f; text-decoration: none; font-weight: bold; }
        .back-link:hover { text-decoration: underline; }
        
        .footer { text-align: center; margin-top: 50px; color: #888; font-size: 14px; padding-bottom: 30px; }
    </style>
</head>
<body>

    <div class="navbar">
        <span style="font-size: 20px; font-weight: bold;">🏔️ Sistem Pendaki</span>
        <a href="dashboard.php" style="color: white; text-decoration: none; font-size: 14px;">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="card">
            <h2>Tentang Sistem Pendaki</h2>
            <p>
                <strong>Sistem Pendaki</strong> adalah platform manajemen pendakian modern yang dirancang untuk meningkatkan keamanan dan kenyamanan para petualang dalam menaklukkan puncak tertinggi di Bali. Kami percaya bahwa setiap langkah di gunung harus tercatat dengan aman.
            </p>

            <h3>Visi Kami</h3>
            <p>Menjadi standar utama dalam sistem monitoring pendakian di Bali yang mengedepankan integrasi teknologi dan keselamatan alam.</p>

            <h3>Misi Kami</h3>
            <div class="mission-grid">
                <div class="mission-item">
                    <strong>Keamanan Real-time</strong>
                    <p style="font-size: 14px; margin-bottom: 0;">Memastikan data keberadaan pendaki tercatat secara akurat untuk mempermudah koordinasi petugas lapangan.</p>
                </div>
                <div class="mission-item">
                    <strong>Pelestarian Alam</strong>
                    <p style="font-size: 14px; margin-bottom: 0;">Mendorong pendakian yang bertanggung jawab melalui edukasi dan digitalisasi perizinan yang sah.</p>
                </div>
            </div>

            <h3>Lokasi Kantor</h3>
            <p>
                Pos Pengubengan Desa Besakih, kec.Rendang, Kab.Karangasem, Bali<br>
            </p>

            <a href="dashboard.php" class="back-link">← Kembali ke Halaman Utama</a>
        </div>

        <div class="footer">
            &copy; <?php echo date("Y"); ?> Sistem Pendaki Pos Pengubengan Desa Besakih. Seluruh hak cipta dilindungi.
        </div>
    </div>

</body>
</html>