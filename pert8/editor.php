<?php
require 'auth.php';

cekRole(['admin', 'editor']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Editor</title>
</head>
<body>

<h2>Halaman Editor</h2>

<p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</p>

<p>Anda memiliki akses sebagai Admin atau Editor.</p>

<a href="beranda.php">Kembali ke Beranda</a>
<br><br>

<a href="logout.php">Logout</a>

</body>
</html>