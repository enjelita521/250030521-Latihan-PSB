CREATE DATABASE IF NOT EXISTS db_kampus;
USE db_kampus;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun INT NOT NULL
);

INSERT INTO buku (judul, penulis, tahun) VALUES
('Pengembangan Web Service', 'Budi Santoso', 2025),
('Dasar Basis Data', 'Siti Rahma', 2024),
('Pemrograman PHP Modern', 'Rizky Pratama', 2024),
('Desain REST API', 'Dewi Lestari', 2025),
('Keamanan Web', 'Andi Wijaya', 2023);