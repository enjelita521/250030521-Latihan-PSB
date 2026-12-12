<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'db.php';

$users = [
    ['admin', 'admin123', 'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer']
];

foreach ($users as $user) {
    $username = $user[0];
    $password = password_hash($user[1], PASSWORD_DEFAULT);
    $role = $user[2];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (username, password, role)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "sss", $username, $password, $role
    );

    mysqli_stmt_execute($stmt);
}

echo "Semua akun berhasil dibuat!";
?>