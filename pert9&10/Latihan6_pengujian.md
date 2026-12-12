# Latihan 6: Pengujian REST API (Postman & cURL)

## 1. Daftar 8 Skenario Pengujian Postman

1. *Login Berhasil (POST /login.php):*
   * *Body (JSON):* {"username": "admin", "password": "admin123"}
   * *Hasil Diharapkan:* Status 200 OK dan mengembalikan JSON berisi token.
2. *Login Gagal (POST /login.php):*
   * *Body (JSON):* {"username": "admin", "password": "salah"}
   * *Hasil Diharapkan:* Status 401 Unauthorized ({"error": "Login gagal"}).
3. *Ambil Semua Buku (GET /buku.php):*
   * *Header:* X-API-Key: abc123
   * *Hasil Diharapkan:* Status 200 OK dan daftar seluruh data buku dalam format JSON array.
4. *Ambil Buku Tanpa API Key (GET /buku.php):*
   * *Header:* (tanpa X-API-Key)
   * *Hasil Diharapkan:* Status 401 Unauthorized ({"error": "API key tidak valid"}).
5. *Ambil Detail Buku ID Tidak Ada (GET /buku.php?id=999):*
   * *Header:* X-API-Key: abc123
   * *Hasil Diharapkan:* Status 404 Not Found ({"error": "Data buku tidak ditemukan"}).
6. *Tambah Buku Valid (POST /buku.php):*
   * *Header:* Authorization: Bearer <token>, Content-Type: application/json
   * *Body (JSON):* {"judul": "Belajar REST API", "penulis": "Rina Putri", "tahun": 2025}
   * *Hasil Diharapkan:* Status 201 Created dan pesan data dibuat beserta id baru.
7. *Tambah Buku Gagal Validasi Tahun (POST /buku.php):*
   * *Header:* Authorization: Bearer <token>, Content-Type: application/json
   * *Body (JSON):* {"judul": "Belajar REST API", "penulis": "Rina Putri", "tahun": 25}
   * *Hasil Diharapkan:* Status 422 Unprocessable Entity ({"error": "Tahun harus berupa 4 digit angka"}).
8. *Hapus Buku Berhasil (DELETE /buku.php?id=6):*
   * *Header:* Authorization: Bearer <token>
   * *Hasil Diharapkan:* Status 200 OK ({"pesan": "Data buku berhasil dihapus"}).

---

## 2. Pengujian 3 Skenario dengan cURL

### a. Ambil Semua Data Buku (GET dengan API Key)
bash
curl -i "http://localhost:8080/AA253/pert9&10/buku.php" \
  -H "X-API-Key: abc123"


### b. Tambah Data Buku (POST dengan Token Bearer)
bash
curl -i -X POST "http://localhost:8080/AA253/pert9&10/buku.php" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <token>" \
  -d '{"judul":"Belajar REST API","penulis":"Rina Putri","tahun":2025}'


### c. Hapus Data Buku (DELETE dengan Token Bearer)
bash
curl -i -X DELETE "http://localhost:8080/AA253/pert9&10/buku.php?id=6" \
  -H "Authorization: Bearer <token>"


---

## 3. Tabel Hasil Pengujian

| No | Skenario Pengujian | Request (Metode & Endpoint) | Hasil Diharapkan | Hasil Aktual |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Login dengan akun valid | POST /login.php | 200 OK + JSON token | 200 OK + JSON token (Sesuai) |
| 2 | Login dengan password salah | POST /login.php | 401 Unauthorized | 401 Unauthorized (Sesuai) |
| 3 | Ambil semua buku dengan API key valid | GET /buku.php (X-API-Key) | 200 OK + array JSON buku | 200 OK + array JSON buku (Sesuai) |
| 4 | Ambil buku tanpa API key | GET /buku.php (tanpa header) | 401 Unauthorized | 401 Unauthorized (Sesuai) |
| 5 | Ambil detail buku dengan ID tidak ada | GET /buku.php?id=999 | 404 Not Found | 404 Not Found (Sesuai) |
| 6 | Tambah buku dengan data lengkap & token valid | POST /buku.php (Bearer) | 201 Created + ID baru | 201 Created + ID baru (Sesuai) |
| 7 | Tambah buku dengan tahun bukan 4 digit | POST /buku.php (tahun: 25) | 422 Unprocessable Entity | 422 Unprocessable Entity (Sesuai) |
| 8 | Hapus buku dengan ID valid & token valid | DELETE /buku.php?id=6 | 200 OK + pesan dihapus | 200 OK + pesan dihapus (Sesuai) |
````[span_9](start_span)[span_9](end_span)[span_10](start_span)[span_10](end_span)[span_11](start_span)[span_11](end_span)[span_12](start_span)[span_12](end_span)[span_13](start_span)[span_13](end_span)[span_14](start_span)[span_14](end_span)

---