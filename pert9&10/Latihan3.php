<?php
// Mengubah array asosiatif PHP menjadi JSON dengan json_encode()
$buku = [
    "judul" => "Pengembangan Web Service dengan PHP",
    "penulis" => "Budi Santoso",
    "tahun" => 2025,
    "tersedia" => true
];

$jsonBuku = json_encode($buku, JSON_PRETTY_PRINT);
echo "Hasil json_encode:\n" . $jsonBuku . "\n\n";

// Decode JSON lalu tampilkan judul bukunya dengan echo
$data = json_decode($jsonBuku, true);
echo "Judul buku: " . $data["judul"] . PHP_EOL;