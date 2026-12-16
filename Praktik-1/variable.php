<?php
$nama = "Matius Remon";
$umur = 20;
$IPK = 3.5;
$aktif = true;
$hobi = null;

echo "Nama : $nama <br>";
echo "Umur : " . $umur . " tahun<br>";
echo "IPK : {$IPK} <br>";

// Melihat Tipe Data
var_dump($nama); echo "<br>";
var_dump($umur); echo "<br>";
var_dump($IPK); echo "<br>";
var_dump($aktif); echo "<br>";
var_dump($hobi); echo "<br>";

//Konstanta

define ("KAMPUS", "Politeknik Negeri Medan");
const Prodi = "Teknik Informatika";
echo KAMPUS . "-" . Prodi;
?>