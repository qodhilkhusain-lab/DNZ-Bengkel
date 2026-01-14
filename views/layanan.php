<div class="section-header">
    <h2>Our Services</h2>
</div>

<div class="woody-grid">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id_layanan ASC");
    while($row = mysqli_fetch_assoc($query)) {
        // Cek jika ada gambar, jika tidak pakai placeholder
        $img = !empty($row['gambar']) ? $row['gambar'] : 'https://via.placeholder.com/400x300?text=No+Image';
    ?>
    <div class="card-woody">
        <div class="card-img-wrapper">
            <img src="assets/uploads/<?= $img; ?>" alt="<?= $row['nama_layanan']; ?>">
        </div>
        <div class="card-body">
            <h3 class="card-title"><?= $row['nama_layanan']; ?></h3>
            <p class="card-text">
                <?= substr($row['deskripsi_layanan'], 0, 100); ?>...
            </p>
            <a href="#" class="btn-read-more">Read More <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <?php } ?>
</div>