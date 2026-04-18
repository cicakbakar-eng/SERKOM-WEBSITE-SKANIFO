<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styleCSS/galeri.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="asset/LOGO/SKANIFLOGO.ico">
    <title>GALERI | SKANIFO</title>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <!-- HERO -->
    <section class="hero">
        <div class="hero__text">
            <h1>GALERI SEKOLAH</h1>
            <p>SMK Negeri 4 Kendal (SKANIFO)</p>
        </div>
    </section>

    <!-- GALERI -->
    <section class="gallery">
        <div class="container">
            <div class="gallery__grid">
                <?php
                $data = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id_galeri DESC");
                while ($d = mysqli_fetch_assoc($data)) : ?>

                    <img src="uploads/<?= htmlspecialchars($d['gambar']) ?>" alt="Foto Galeri">

                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>