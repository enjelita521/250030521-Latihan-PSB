<?php
function hitungNilaiAkhir($tugas, $uts, $uas) {
    
    $nilaiAkhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);
    
    
    if ($nilaiAkhir >= 70) {
        $status = "Lulus";
    } else {
        $status = "Tidak Lulus";
    }
    
    
    echo "Output : <br>";
    echo "Nilai Akhir: $nilaiAkhir <br>";
    echo "Status: $status <br>";
}


hitungNilaiAkhir(80, 80, 87);
?>