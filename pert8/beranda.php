<?php
require 'auth.php';

cekRole(['admin', 'editor', 'viewer']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Beranda</title>
</head>
<body>

<h2>Selamat Datang di Beranda</h2>

<p>Username: <?= htmlspecialchars($_SESSION['username']) ?></p>
<p>Role: <?= htmlspecialchars($_SESSION['role']) ?></p>

<a href="editor.php">Halaman Editor</a>
<br><br>

<a href="admin.php">Halaman Admin</a>
<br><br>

<a href="logout.php">Logout</a>

</body>
</html>