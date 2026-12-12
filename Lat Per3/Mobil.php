<?php

class Mobil {

    // atribut / property
    private $odoMtr;

    // method
    function __construct()
    {
        $this->odoMtr = 1000;
    }

    public function nyalakan($model, $type) {
        return "Nyalakan mobil $model - $type";
    }

    public function berjalan($km) {
        return $this->odoMtr + $km;
    }
}

// object
$mobil1 = new Mobil();

// method
echo $mobil1->nyalakan("Tesla", "Roadster");
echo "<br>";
echo "Berjalan sejauh : " . $mobil1->berjalan(500);

?>