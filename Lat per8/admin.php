<?php
require 'auth.php';

cekRole(['admin']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
</head>
<body>

<h2>Halaman Khusus Admin</h2>

<p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</p>

<p>Anda berhasil masuk sebagai Admin.</p>

<a href="beranda.php">Kembali ke Beranda</a>
<br><br>

<a href="logout.php">Logout</a>

</body>
</html>