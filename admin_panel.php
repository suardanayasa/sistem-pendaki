<?php
session_start();
// SET WAKTU KE WITA
date_default_timezone_set('Asia/Makassar'); 

require_once 'config.php'; // Mengambil objek $dbObj
require_once 'ClassPendaki.php'; // Mengambil class Pendaki

$pendakiObj = new Pendaki($dbObj);

// Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// --- LOGIKA AKSI ---

// 1. TAMBAH DATA BARU
if (isset($_POST['tambah'])) {
    if ($pendakiObj->register($_POST)) {
        header("Location: admin_panel.php?status=success");
        exit();
    }
}

// 2. SIMPAN PERUBAHAN EDIT
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $nama = $dbObj->clean_input($_POST['nama_pendaki']);
    $nik = $dbObj->clean_input($_POST['nik']);
    $alamat = $dbObj->clean_input($_POST['alamat']);
    $umur = $dbObj->clean_input($_POST['umur']);
    $tinggi = $dbObj->clean_input($_POST['tinggi']);
    $hp = $dbObj->clean_input($_POST['no_hp']);
    $tgl_naik = $dbObj->clean_input($_POST['tgl_naik']);
    
    if (!empty($_POST['new_password'])) {
        $pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $sql = "UPDATE tbpendaki SET nama_pendaki='$nama', nik='$nik', alamat='$alamat', umur='$umur', tinggi='$tinggi', no_hp='$hp', tgl_naik='$tgl_naik', password='$pass' WHERE id='$id'";
    } else {
        $sql = "UPDATE tbpendaki SET nama_pendaki='$nama', nik='$nik', alamat='$alamat', umur='$umur', tinggi='$tinggi', no_hp='$hp', tgl_naik='$tgl_naik' WHERE id='$id'";
    }
    
    $dbObj->query($sql);
    header("Location: admin_panel.php?msg=updated");
    exit();
}

// 3. CHECKOUT & HAPUS
if (isset($_GET['checkout'])) {
    $pendakiObj->checkout($_GET['checkout']);
    header("Location: admin_panel.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $pendakiObj->delete($_GET['hapus']);
    header("Location: admin_panel.php");
    exit();
}

// FITUR START ULANG / CHECKIN (LOGIKA AWAL)
if (isset($_GET['start_ulang'])) {
    $pendakiObj->startUlang($_GET['start_ulang']);
    header("Location: admin_panel.php");
    exit();
}

// AMBIL DATA
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';
$data_array = $pendakiObj->getAll($keyword, $sort);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Sistem Pendataan Pendaki</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); max-width: 1400px; margin: auto; }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #1b4332; padding-bottom: 15px; margin-bottom: 20px; }
        h2 { color: #1b4332; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 12px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #1b4332; color: white; }
        .img-pendaki { width: 45px; height: 45px; border-radius: 5px; object-fit: cover; border: 1px solid #ddd; }
        .btn-hapus { color: white; background: #e63946; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-edit { color: white; background: #f4a261; padding: 6px 10px; text-decoration: none; border-radius: 4px; border:none; cursor:pointer; font-weight: bold; }
        .btn-checkout { color: white; background: #2a9d8f; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-checkin { color: white; background: #4361ee; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .form-tambah { background: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        
        .modal { display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { 
            background: white; 
            margin: 2% auto; 
            padding: 20px; 
            width: 350px; 
            border-radius: 10px; 
            max-height: 90vh; 
            overflow-y: auto; 
        }
        .modal-content input { width: 92%; padding: 8px; margin: 8px 0; display: block; border-radius: 4px; border: 1px solid #ccc; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h2>Dashboard Admin</h2>
        <a href="logout.php" style="color:#e63946; font-weight:bold; text-decoration:none;">Logout</a>
    </header>

    <div class="form-tambah">
        <form method="POST" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="nama_pendaki" placeholder="Nama" required>
            <input type="text" name="nik" placeholder="NIK" maxlength="16" required>
            <input type="text" name="alamat" placeholder="Alamat" required>
            <input type="number" name="umur" placeholder="Umur" style="width:70px" required>
            <input type="number" name="tinggi" placeholder="Tinggi" style="width:70px" required>
            <input type="text" name="no_hp" placeholder="No HP" required>
            <input type="datetime-local" name="tgl_naik" required>
            <input type="text" name="password" placeholder="Password" required>
            <button type="submit" name="tambah" style="background:#1b4332; color:white; border:none; padding:8px 15px; border-radius:4px; cursor:pointer; font-weight:bold;">+ SIMPAN</button>
        </form>
    </div>

    <div style="margin-bottom: 15px; display: flex; gap: 20px; align-items: center;">
        <form method="GET" style="display: flex; gap: 5px;">
            <input type="text" name="keyword" placeholder="Cari Nama/NIK..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" style="cursor:pointer">Cari</button>
            <a href="admin_panel.php" style="font-size: 11px;">Reset</a>
        </form>
        <div style="font-size: 13px;">
            <strong>Urutkan:</strong>
            <a href="?sort=nama&keyword=<?= urlencode($keyword) ?>">Nama (A-Z)</a> | 
            <a href="?sort=umur&keyword=<?= urlencode($keyword) ?>">Umur Terkecil</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>Umur</th>
                <th>Tinggi</th>
                <th>Naik</th>
                <th>Turun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($data_array as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>
                    <?php if(!empty($row['foto'])): ?>
                        <img src="uploads/<?= $row['foto']; ?>" class="img-pendaki">
                    <?php else: ?>
                        <small style="color:#999;">N/A</small>
                    <?php endif; ?>
                </td>
                <td style="font-weight:bold; color:#1b4332;"><?= htmlspecialchars($row['nama_pendaki']); ?></td>
                <td><?= htmlspecialchars($row['nik']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td><?= htmlspecialchars($row['umur']); ?> Thn</td>
                <td><?= htmlspecialchars($row['tinggi']); ?> cm</td>
                <td><?= date('d/m/y H:i', strtotime($row['tgl_naik'])); ?></td>
                <td>
                    <?php if($row['tgl_checkout']): ?>
                        <span style="color:#2a9d8f; font-weight:bold;">✅ <?= date('d/m/y H:i', strtotime($row['tgl_checkout'])); ?></span>
                    <?php else: ?>
                        <span style="color:#f4a261; font-style:italic;">Mendaki...</span>
                    <?php endif; ?>
                </td>
                <td>
                    <button class="btn-edit" onclick="openEditModal('<?= $row['id']; ?>', '<?= addslashes(htmlspecialchars($row['nama_pendaki'])); ?>', '<?= $row['nik']; ?>', '<?= addslashes(htmlspecialchars($row['alamat'])); ?>', '<?= $row['umur']; ?>', '<?= $row['tinggi']; ?>', '<?= $row['no_hp']; ?>', '<?= date('Y-m-d\TH:i', strtotime($row['tgl_naik'])); ?>')">Edit</button>

                    <?php if(!$row['tgl_checkout']): ?>
                        <a href="admin_panel.php?checkout=<?= $row['id']; ?>" class="btn-checkout">Checkout</a>
                    <?php else: ?>
                        <a href="admin_panel.php?start_ulang=<?= $row['id']; ?>" class="btn-checkin" onclick="return confirm('Mulai pendakian baru untuk <?= htmlspecialchars($row['nama_pendaki']); ?>?')">Check-in</a>
                    <?php endif; ?>
                    
                    <a href="admin_panel.php?hapus=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Hapus data?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <h3>Edit Data Pendaki</h3>
        <form method="POST">
            <input type="hidden" name="id" id="edit_id">
            <label>Nama:</label><input type="text" name="nama_pendaki" id="edit_nama" required>
            <label>NIK:</label><input type="text" name="nik" id="edit_nik" maxlength="16" required>
            <label>Alamat:</label><input type="text" name="alamat" id="edit_alamat" required>
            <label>Umur:</label><input type="number" name="umur" id="edit_umur" required>
            <label>Tinggi:</label><input type="number" name="tinggi" id="edit_tinggi" required>
            <label>No HP:</label><input type="text" name="no_hp" id="edit_hp" required>
            <label>Waktu Naik:</label><input type="datetime-local" name="tgl_naik" id="edit_tgl" required>
            <label>Password Baru (Opsional):</label><input type="text" name="new_password">
            
            <button type="submit" name="update_user" style="background:#2d6a4f; color:white; border:none; width:100%; padding:10px; border-radius:5px; cursor:pointer; font-weight:bold;">Simpan Perubahan</button>
            <button type="button" onclick="closeModal()" style="background:#eee; border:none; width:100%; padding:10px; margin-top:5px; border-radius:5px; cursor:pointer;">Batal</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id, nama, nik, alamat, umur, tinggi, hp, tgl) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_nik').value = nik;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_umur').value = umur;
    document.getElementById('edit_tinggi').value = tinggi;
    document.getElementById('edit_hp').value = hp;
    document.getElementById('edit_tgl').value = tgl;
    document.getElementById('editModal').style.display = 'block';
}
function closeModal() { document.getElementById('editModal').style.display = 'none'; }
window.onclick = function(event) { if (event.target == document.getElementById('editModal')) closeModal(); }
</script>

</body>
</html>