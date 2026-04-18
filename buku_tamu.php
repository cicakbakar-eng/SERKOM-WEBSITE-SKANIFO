<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="asset/LOGO/SKANIFLOGO.ico">
    <link rel="stylesheet" href="styleCSS/bukutamu.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>TAMU | SKANIFO</title>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <!-- HERO -->
    <section class="hero">
        <div class="hero__text">
            <h1>TAMU</h1>
            <p>SMK Negeri 4 Kendal (SKANIFO)</p>
        </div>
    </section>

    <!-- BUKU TAMU -->
    <section class="guestbook">
        <div class="container">

            <h2 class="text-center mb-4">Buku Tamu</h2>

            <div class="row g-4">

                <!-- FORM KIRIM PESAN -->
                <div class="col-md-5">
                    <div class="card-box">
                        <form method="POST" action="proses/proses_tamu.php">

                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pesan</label>
                                <textarea name="pesan" class="form-control" rows="4"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Kirim</button>

                        </form>
                    </div>
                </div>

                <!-- LIST PESAN PENGUNJUNG -->
                <div class="col-md-7">
                    <div class="card-box">
                        <h5 class="mb-3">Pesan Pengunjung</h5>
                        <div class="message-list">
                            <?php
                            $data = mysqli_query($conn, "SELECT * FROM buku_tamu ORDER BY id_tamu DESC");
                            while ($d = mysqli_fetch_assoc($data)) : ?>

                                <div class="message-item">
                                    <strong><?= htmlspecialchars($d['nama']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($d['email']) ?></small>
                                    <p class="mb-1"><?= htmlspecialchars($d['pesan']) ?></p>
                                    <small class="text-muted"><?= $d['waktu_aktivitas'] ?></small>
                                </div>
                                <hr>

                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>