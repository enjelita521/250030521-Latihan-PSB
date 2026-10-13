<?php
$x = 10;
$y = "10";

echo "Tampilkan hasil:<br>";

echo "Nilai sama: ";
var_dump($x == $y);
echo "<br>";

echo "Nilai identik: ";
var_dump($x === $y);
echo "<br>";

echo "Lebih besar: ";
var_dump($x > $y);
echo "<br>";

echo "Lebih kecil: ";
var_dump($x < $y);
?>