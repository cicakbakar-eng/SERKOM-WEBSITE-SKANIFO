<?php
include '../config/koneksi.php';

$nama_file = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp, "../uploads/" . $nama_file);

mysqli_query($conn, "INSERT INTO galeri (gambar) VALUES ('$nama_file')");

header("Location: ../SKANIFO_TU.php");
?>