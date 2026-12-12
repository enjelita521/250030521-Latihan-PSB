<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_akses";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>