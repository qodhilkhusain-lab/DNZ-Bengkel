<?php
$query = mysqli_query($conn, "SELECT * FROM profil LIMIT 1");
$data = mysqli_fetch_assoc($query);
?>

<h1 class="judul-halaman">Profil Bengkel</h1>

<div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2><?= $data['nama_bengkel'] ?? 'Bengkel DNZ'; ?></h2>
    <p style="font-size: 1.1rem; line-height: 1.6; color: #555;">
        <?= $data['deskripsi'] ?? 'Deskripsi belum diisi oleh admin.'; ?>
    </p>
    
    <hr>
    
    <div style="display: flex; gap: 50px; margin-top: 20px;">
        <div>
            <strong>Alamat:</strong><br>
            <?= $data['alamat'] ?? '-'; ?>
        </div>
        <div>
            <strong>Kontak:</strong><br>
            <?= $data['kontak'] ?? '-'; ?>
        </div>
    </div>
</div>