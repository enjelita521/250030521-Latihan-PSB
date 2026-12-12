<?php
$a = 10;
$b = "10";
$c = 7;

echo "a = $a, b = $b, c = $c <br><br>";

// Perbandingan nilai
echo "a == b: ";
var_dump($a == $b);
echo "<br>";

echo "a === b: ";
var_dump($a === $b);
echo "<br>";

echo "a != c: ";
var_dump($a != $c);
echo "<br>";

echo "a <> c: ";
var_dump($a <> $c);
echo "<br>";

echo "a < c: ";
var_dump($a < $c);
echo "<br>";

echo "a >= 10: ";
var_dump($a >= 10);
echo "<br>";

echo "a <= 9: ";
var_dump($a <= 9);
echo "<br><br>";

// Operator spaceship
echo "Operator <=> menghasilkan: ";
echo $a <=> $c;
?>