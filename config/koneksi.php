<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
$host = "sql306.infinityfree.com";
$user = "if0_41696308";
$password = "yRvHIpnrkgRo";
$db = "if0_41696308_serkom";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>