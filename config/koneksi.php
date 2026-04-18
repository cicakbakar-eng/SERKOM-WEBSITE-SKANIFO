<?php

$host = "localhost";
$user = "root";
$password = "" ;
$db = "serkom" ;

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn)  {
    die("KONEKSI LU NGACO ". mysqli_connect_error());
}

?>
