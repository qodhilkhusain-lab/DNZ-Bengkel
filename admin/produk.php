<?php
include '../config/koneksi.php';

// --- LOGIKA TAMBAH DATA (CREATE) ---
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    
    // Upload Gambar
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    $path = "../assets/uploads/" . $foto; // Simpan ke folder uploads di luar folder admin

    if (move_uploaded_file($tmp, $path)) {
        $sql = "INSERT INTO produk (nama_produk, harga, gambar, admin_id) VALUES ('$nama', '$harga', '$foto', 1)";
        mysqli_query($conn, $sql);
        echo "<script>alert('Berhasil!'); window.location='produk.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk</title>
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>
    <div class="sidebar">
        <h3>Admin Panel</h3>
        <a href="index.php">Dashboard</a>
        <a href="produk.php">Kelola Produk</a>
    </div>

    <div class="main-content">
        <h2>Kelola Produk</h2>
        
        <div style="background: white; padding: 20px; margin-bottom: 20px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="nama" placeholder="Nama Produk" required>
                <input type="number" name="harga" placeholder="Harga" required>
                <input type="file" name="foto" required>
                <button type="submit" name="simpan" class="btn-action btn-edit">Tambah</button>
            </form>
        </div>

        <table class="table-admin">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM produk");
                while($row = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><img src="../assets/uploads/<?= $row['gambar']; ?>" width="50"></td>
                    <td><?= $row['nama_produk']; ?></td>
                    <td>Rp <?= number_format($row['harga']); ?></td>
                    <td>
                        <a href="hapus.php?id=<?= $row['id_produk']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>