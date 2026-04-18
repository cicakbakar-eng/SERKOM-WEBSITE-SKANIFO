<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="asset/LOGO/SKANIFLOGO.ico">
    <link rel="stylesheet" href="styleCSS/kontak.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>HUBUNGI SEKOLAH | SKANIFO</title>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <!-- HERO -->
    <section class="hero">
        <div class="hero__text">
            <h1>HUBUNGI SEKOLAH</h1>
            <p>SMK Negeri 4 Kendal (SKANIFO)</p>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="contact">
        <div class="container">

            <h2 class="text-center mb-5">Kontak Kami</h2>

            <div class="row g-4">

                <!-- INFO -->
                <div class="col-md-5">
                    <div class="contact__box">
                        <h4>SMK Negeri 4 Kendal</h4>
                        <p>📍 Alamat: Kendal, Jawa Tengah</p>
                        <p>📞 Telepon: <a href="https://wa.me/6283147371079?text=Halo%20saya%20ingin%20bertanya%20mengenai%20SMK%20NEGERI%204%20KENDAL">0831-4737-1079</a></p>
                        <p>📧 Email: info@skanifo.sch.id</p>
                        <hr>
                        <p>Hubungi kami untuk informasi pendaftaran, kegiatan sekolah, atau kerja sama.</p>
                    </div>
                </div>

                <!-- FORM -->
                <div class="col-md-7">
                    <div class="contact__box">
                        <form method="POST" action="proses/proses_kontak.php">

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
                                <textarea name="pesan" class="form-control" rows="5"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Kirim</button>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>