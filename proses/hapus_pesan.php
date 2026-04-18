<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM buku_tamu WHERE id_tamu='$id'");

header("Location: ../SKANIFO_TU.php");
?>