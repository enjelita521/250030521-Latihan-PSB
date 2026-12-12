# Latihan 3: JSON di PHP

## 1. JSON Objek untuk 1 Buku
json
{
  "judul": "Pengembangan Web Service dengan PHP",
  "penulis": "Budi Santoso",
  "tahun": 2025,
  "tersedia": true
}


## 2 & 3. json_encode dan json_decode di PHP
php
<?php
// Mengubah array asosiatif PHP menjadi JSON dengan json_encode
$buku = [
    "judul" => "Pengembangan Web Service dengan PHP",
    "penulis" => "Budi Santoso",
    "tahun" => 2025,
    "tersedia" => true
];

$jsonBuku = json_encode($buku, JSON_PRETTY_PRINT);
echo $jsonBuku . "\n\n";

// Decode JSON lalu tampilkan judul bukunya dengan echo
$data = json_decode($jsonBuku, true);
echo "Judul buku: " . $data["judul"] . "\n";


## 4. JSON Array Berisi 2 Buku
json
[
  {
    "judul": "Pengembangan Web Service dengan PHP",
    "penulis": "Budi Santoso",
    "tahun": 2025,
    "tersedia": true
  },
  {
    "judul": "Dasar Basis Data Relasional",
    "penulis": "Siti Rahma",
    "tahun": 2024,
    "tersedia": false
  }
]