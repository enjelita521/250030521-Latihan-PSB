<?php
// Membuat array berisi angka 1 sampai 20[span_1](start_span)[span_1](end_span)
$angka = range(1, 20);

// Menggunakan perulangan (foreach) dan percabangan (if)[span_2](start_span)[span_2](end_span)
foreach ($angka as $item) {
    // Percabangan untuk mengecek apakah angka habis dibagi 3 (sisa bagi 0)[span_3](start_span)[span_3](end_span)
    if ($item % 3 == 0) {
        echo "$item <br>";
    }
}
?>