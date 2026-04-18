<?php
include '../config/koneksi.php';

$email = $_POST['email'];
$nama  = $_POST['nama'];
$pesan = $_POST['pesan'];

mysqli_query($conn, "INSERT INTO email_pesan (email, nama, pesan)
VALUES ('$email', '$nama', '$pesan')");

header("Location: ../kontak.php");
?>