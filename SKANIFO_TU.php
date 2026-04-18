<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="asset/LOGO/SKANIFLOGO.ico">
    <link rel="stylesheet" href="styleCSS/skanif_tu.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard TU | SKANIFO</title>
    <style>
        .message-list {
            height: 300px;
            overflow-y: auto;
            padding-right: 10px;
        }
    </style>
</head>
<body>
    <?php include 'components/navbardashboard.php'; ?>
        <section class="hero">
        <div class="hero__text">
            <h1>DASHBOADR TATA USAHA | SKANIFO </h1>
            <p>SMK Negeri 4 Kendal (SKANIFO)</p>
        </div>
    </section>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard TU - SKANIFO</h2>
            <a href="../SERKOM/proses/proses_logout.php" class="btn btn-danger">Logout</a>
        </div>

        <div class="row g-4">

            <!-- PESAN MASUK -->
            <div class="col-md-6">
                <div class="card p-3">
                    <h5>Pesan Masuk</h5>
                    <hr>
                    <div class="message-list">
                        <?php
                        $data = mysqli_query($conn, "SELECT * FROM buku_tamu ORDER BY id_tamu DESC");
                        while ($d = mysqli_fetch_assoc($data)) : ?>

                            <div class="mb-3">
                                <strong><?= htmlspecialchars($d['nama']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($d['email']) ?></small>
                                <p><?= htmlspecialchars($d['pesan']) ?></p>
                                <a href="proses/hapus_pesan.php?id=<?= (int) $d['id_tamu'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus pesan ini?')">
                                    Hapus
                                </a>
                            </div>
                            <hr>

                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <!-- UPLOAD GALERI -->
            <div class="col-md-6">
                <div class="card p-3">
                    <h5>Upload Galeri</h5>
                    <hr>
                    <form action="proses/upload_galeri.php" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Pilih Gambar</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Upload</button>

                    </form>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>