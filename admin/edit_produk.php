<?php
include '../config/koneksi.php';

// 1. Ambil ID dari URL (misal: edit_produk.php?id=1)
if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = $_GET['id'];

// 2. Ambil Data Lama untuk ditampilkan di Form
$query  = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id'");
$data   = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}

// --- LOGIKA UPDATE (SAAT TOMBOL DISIMPAN) ---
if (isset($_POST['update'])) {
    $nama       = $_POST['nama'];
    $harga      = $_POST['harga'];
    $foto_lama  = $_POST['foto_lama']; // Nama foto lama
    
    // Cek apakah user pilih gambar baru atau tidak
    if ($_FILES['foto']['error'] === 4) {
        // Jika error 4, artinya user TIDAK upload gambar baru -> Pakai foto lama
        $foto_fix = $foto_lama;
    } else {
        // Jika user upload gambar baru
        $foto_baru = $_FILES['foto']['name'];
        $tmp       = $_FILES['foto']['tmp_name'];
        $path      = "../assets/uploads/" . $foto_baru;

        // Upload gambar baru
        if (move_uploaded_file($tmp, $path)) {
            $foto_fix = $foto_baru;
            // Opsi: Hapus foto lama dari folder jika perlu (unlink)
        } else {
            echo "<script>alert('Gagal upload gambar!');</script>";
            return false;
        }
    }

    // QUERY UPDATE
    // Perhatikan WHERE id_produk = '$id'
    $sql = "UPDATE produk SET 
            nama_produk = '$nama', 
            harga = '$harga', 
            gambar = '$foto_fix' 
            WHERE id_produk = '$id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='produk.php';</script>";
    } else {
        // Tampilkan Error SQL jika gagal (PENTING UNTUK DEBUGGING)
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>
    <div class="sidebar">
        <h3>Admin Panel</h3>
        <a href="index.php">Dashboard</a>
        <a href="produk.php">Kembali</a>
    </div>

    <div class="main-content">
        <h2>Edit Produk</h2>
        
        <div style="background: white; padding: 20px; max-width: 600px;">
            <form method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="foto_lama" value="<?= $data['gambar']; ?>">

                <div style="margin-bottom: 15px;">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" value="<?= $data['nama_produk']; ?>" style="width: 100%; padding: 10px;" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Harga</label>
                    <input type="number" name="harga" value="<?= $data['harga']; ?>" style="width: 100%; padding: 10px;" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Gambar Saat Ini</label><br>
                    <img src="../assets/uploads/<?= $data['gambar']; ?>" width="100" style="margin: 10px 0;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Ganti Gambar (Kosongkan jika tidak ingin mengganti)</label>
                    <input type="file" name="foto" style="width: 100%; padding: 10px;">
                </div>

                <button type="submit" name="update" class="btn-action btn-edit">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>