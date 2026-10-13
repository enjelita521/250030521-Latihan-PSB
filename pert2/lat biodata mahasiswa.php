<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Mahasiswa</title>
</head>
<body>
    <h1>Biodata Mahasiswa</h1>
    <div id="biodata"></div>

    <script>
        // Membuat variabel biodata mahasiswa
        const nim = "250030521";
        const nama = "Enjelita";
        const kodeJurusan = "SI";
        const angkatan = 2025;
        const umur = 19;
        const gender = "Perempuan";
        const hobi = ["Memasak", "minum kopi"];

        // Menampilkan biodata pada browser
        document.getElementById("biodata").innerHTML = `
            <p><b>NIM:</b> ${nim}</p>
            <p><b>Nama:</b> ${nama}</p>
            <p><b>Kode Jurusan:</b> ${kodeJurusan}</p>
            <p><b>Angkatan:</b> ${angkatan}</p>
            <p><b>Umur:</b> ${umur} tahun</p>
            <p><b>Gender:</b> ${gender}</p>
            <p><b>Hobi:</b> ${hobi.join(", ")}</p>
        `;
    </script>
</body>
</html>