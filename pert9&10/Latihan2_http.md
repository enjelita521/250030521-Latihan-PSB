# Latihan 2: HTTP (Metode, Endpoint, dan Kode Status)

| Kasus / Skenario | Metode HTTP | Contoh Endpoint | Kode Status Sukses / Respons |
| :--- | :--- | :--- | :--- |
| Menampilkan daftar buku | GET | /buku.php | 200 OK |
| Menambah anggota baru | POST | /anggota.php | 201 Created |
| Mengubah alamat anggota id 5 | PUT | /anggota.php?id=5 | 200 OK |
| Menghapus peminjaman id 12 | DELETE | /peminjaman.php?id=12 | 200 OK |
| Mengakses data tanpa API key | GET (atau metode terkait) | /buku.php | 401 Unauthorized |

---

## Catatan Singkat
* *200 OK:* Digunakan saat permintaan GET, PUT, atau DELETE berhasil dijalankan.
* *201 Created:* Digunakan saat data baru berhasil dibuat melalui POST.
* *401 Unauthorized:* Digunakan ketika permintaan belum terautentikasi (misalnya API key atau token tidak disertakan atau tidak valid).