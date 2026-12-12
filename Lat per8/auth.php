<?php
session_start();

// Batas waktu tidak aktif 15 menit
$batas = 900;

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Pemeriksaan idle timeout
if (isset($_SESSION['last']) &&
    time() - $_SESSION['last'] > $batas) {

    session_unset();
    session_destroy();

    header("Location: login.php?expired=1");
    exit();
}

$_SESSION['last'] = time();

// Fungsi pemeriksaan role
function cekRole($roles) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], (array)$roles, true)) {
        http_response_code(403);
        exit("Akses ditolak!");
    }
}
?>