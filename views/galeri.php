<div class="section-header">
    <h2>Our Gallery</h2>
</div>

<div class="woody-grid">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id_galeri DESC");
    while($row = mysqli_fetch_assoc($query)) {
    ?>
    <div class="card-woody">
        <div class="card-img-wrapper">
            <img src="assets/uploads/<?= $row['gambar']; ?>" alt="<?= $row['judul']; ?>">
        </div>
        <div class="card-body">
            <h3 class="card-title"><?= $row['judul']; ?></h3>
            <p class="card-text">
                <?= $row['keterangan']; ?>
            </p>
            </div>
    </div>
    <?php } ?>
</div>