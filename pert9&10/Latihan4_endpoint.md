# Latihan 4: Rancang Endpoint REST API

## 1. Resource buku
Tabel: buku(id, judul, penulis, tahun)

| Metode HTTP | URL Endpoint | Aksi |
| :--- | :--- | :--- |
| GET | /buku.php | Menampilkan daftar semua buku |
| GET | /buku.php?id={id} | Menampilkan detail satu buku berdasarkan id |
| POST | /buku.php | Menambah data buku baru (body JSON) |
| PUT | /buku.php?id={id} | Mengubah data buku berdasarkan id (body JSON) |
| DELETE | /buku.php?id={id} | Menghapus data buku berdasarkan id |

---

## 2. Resource anggota
Tabel: anggota(id, nama, email)

| Metode HTTP | URL Endpoint | Aksi |
| :--- | :--- | :--- |
| GET | /anggota.php | Menampilkan daftar semua anggota |
| GET | /anggota.php?id={id} | Menampilkan detail satu anggota berdasarkan id |
| POST | /anggota.php | Menambah data anggota baru (body JSON) |
| PUT | /anggota.php?id={id} | Mengubah data anggota berdasarkan id (body JSON) |
| DELETE | /anggota.php?id={id} | Menghapus data anggota berdasarkan id |

---

## 3. Resource peminjaman
Tabel: peminjaman(id, buku_id, anggota_id, tgl_pinjam)

| Metode HTTP | URL Endpoint | Aksi |
| :--- | :--- | :--- |
| GET | /peminjaman.php | Menampilkan daftar semua transaksi peminjaman |
| GET | /peminjaman.php?id={id} | Menampilkan detail satu peminjaman berdasarkan id |
| POST | /peminjaman.php | Menambah data peminjaman baru (body JSON: buku_id, anggota_id, tgl_pinjam) |
| PUT | /peminjaman.php?id={id} | Mengubah data peminjaman berdasarkan id (body JSON) |
| DELETE | /peminjaman.php?id={id} | Menghapus data peminjaman berdasarkan id |

---

## 4. Tambahan: Riwayat Peminjaman Seorang Anggota
Untuk melihat riwayat peminjaman berdasarkan anggota_id tertentu:

| Metode HTTP | URL Endpoint | Aksi |
| :--- | :--- | :--- |
| GET | /peminjaman.php?anggota_id={id} | Menampilkan seluruh riwayat peminjaman milik anggota dengan id tersebut |