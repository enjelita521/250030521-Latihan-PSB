# Latihan 1: Konsep Web Service dan REST API

## 1. Perbedaan Web Service dan API
*API (Application Programming Interface)* adalah aturan dan antarmuka penghubung yang memungkinkan dua aplikasi saling berkomunikasi dan meminta data tanpa klien harus mengakses basis data secara langsung. 

Sementara itu, *Web Service* adalah metode komunikasi antar dua aplikasi (yang bisa berbeda perangkat, lokasi, maupun bahasa pemrograman) yang berjalan melalui jaringan menggunakan protokol web standar seperti *HTTP* dan bertukar data dalam format *JSON* atau *XML*. Dengan kata lain, setiap web service pasti merupakan bagian dari API, sedangkan tidak semua API berbasis layanan web.

---

## 2. 3 Contoh API yang Digunakan Sehari-hari
1. *API Cuaca (Weather API):* Digunakan aplikasi cuaca di ponsel untuk mengambil data suhu, kelembapan, dan prakiraan hujan terkini dari server penyedia data meteorologi.
2. *API Peta (Maps & Navigation API):* Digunakan aplikasi transportasi online atau navigasi untuk menampilkan peta digital, mencari titik lokasi, serta menghitung rute dan estimasi waktu tempuh.
3. *API Pembayaran (Payment Gateway / QRIS API):* Digunakan aplikasi toko online maupun sistem kasir untuk menghubungkan aplikasi dengan bank atau dompet digital saat memproses dan memverifikasi transaksi pembayaran.

---

## 3. Alur Aplikasi Mobile Toko Online Mengambil Data Produk dari Server
1. *Aksi Pengguna:* Pengguna membuka halaman katalog produk di aplikasi mobile toko online (klien).
2. *Mengirim Request:* Aplikasi mobile mengirimkan permintaan (*HTTP Request, misalnya GET /produk) menuju **API*, bukan langsung ke basis data.
3. *Memproses & Query Basis Data:* API meneruskan permintaan ke *server backend, lalu server mengambil data produk yang diminta dari **basis data*.
4. *Mengirim Response:* Server mengemas hasil data produk menjadi format *JSON* beserta kode status HTTP (misalnya 200 OK) dan mengirimkannya kembali melalui API ke aplikasi mobile.
5. *Menampilkan Data:* Aplikasi mobile membaca data JSON tersebut dan menampilkannya sebagai daftar produk di layar pengguna.

---

## 4. Kapan Memilih REST dan Kapan Memilih SOAP?
* *Memilih REST:* Digunakan saat membangun aplikasi web maupun mobile modern yang membutuhkan komunikasi ringan, cepat, sederhana, berjalan di atas protokol HTTP, serta mendukung format data ringkas seperti *JSON*.
* *Memilih SOAP:* Digunakan pada sistem enterprise berskala besar atau integrasi antar-sistem formal (seperti perbankan/instansi) yang membutuhkan standar protokol ketat, kontrak layanan formal (*WSDL), keamanan/keandalan tingkat tinggi, dan berbasis format **XML*.