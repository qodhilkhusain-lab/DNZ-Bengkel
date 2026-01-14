<div class="section-header">
    <h2>Our Products</h2>
</div>

<div class="woody-grid">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");
    while($row = mysqli_fetch_assoc($query)) {
    ?>
    <div class="card-woody">
        <div class="card-img-wrapper">
            <img src="assets/uploads/<?= $row['gambar']; ?>" alt="<?= $row['nama_produk']; ?>">
        </div>
        <div class="card-body">
            <h3 class="card-title"><?= $row['nama_produk']; ?></h3>
            <p class="card-text">
                Harga: <strong>Rp <?= number_format($row['harga']); ?></strong><br>
                <?= substr($row['deskripsi_produk'], 0, 80); ?>...
            </p>
            <a href="#" class="btn-read-more">View Detail <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <?php } ?>
</div>