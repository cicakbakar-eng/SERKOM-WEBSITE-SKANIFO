<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login TU</title>
    <link rel="stylesheet" href="styleCSS/LOGIN.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <?php include 'components/navbardashboard.php'; ?>

<section class="hero d-flex justify-content-center align-items-center">
    <div class="hero__text text-center text-white">
        <h1>LOGIN TU | SKANIFO</h1>
        <p>SMK Negeri 4 Kendal (SKANIFO)</p>

        <!-- FORM LOGIN DI DALAM HERO -->
        <div class="card p-4 mt-4" style="width: 350px;">
            <h4 class="text-center mb-3">Login TU</h4>

            <form action="proses/proses_login.php" method="POST">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Login</button>
            </form>
        </div>

    </div>
</section>
</html>