<?php
    $a = 17;
    $b = 5;

echo "<h3>Operator Aritmatika</h3>";
echo "$a + $b = " . ($a + $b) . "<br>";
echo "$a - $b = " . ($a - $b) . "<br>";
echo "$a * $b = " . ($a * $b) . "<br>";
echo "$a / $b = " . ($a / $b) . "<br>";
echo "$a % $b = " . ($a % $b) . "<br>";
echo "$a ** 2 = " . ($a ** 2) . "<br>";

//Perbandingan
echo "<h3>Perbandingan</h3>";
var_dump(5 == "5"); echo "(== hanya nilai)<br>";
var_dump(5 === "5"); echo "(=== nilai dan tipe data)<br>";

//Logika
echo "<h3>Logika</h3>";
$lulus = ($a > 10) && ($b > 3);
var_dump($lulus);

//Penugasan
echo "<h3>Penugasan</h3>";
$total = 100;
$total += 50; //150
$total -= 25; //125
echo "Total: $total";
?>