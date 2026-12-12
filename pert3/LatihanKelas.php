<?php

// Membuat kelas
class Nilai {

    public function getNilaiRataRata($nTugas, $nKuis, $nUTS, $nUAS) {

        $rataRata = ($nTugas * 20 / 100)
                  + ($nKuis * 20 / 100)
                  + ($nUTS * 30 / 100)
                  + ($nUAS * 30 / 100);

        return $rataRata;
    }
}

$nilai1 = new Nilai();

echo "Nilai akhir: " . $nilai1->getNilaiRataRata(80, 80, 85, 90);

?>