<?php
// Perulangan for menampilkan angka 1 sampai 10
echo "<h3>For : bilangan 1-10</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . "<br>";
}

// Perulangan while menampilkan bilangan genap sampai 20
echo "<h3>While : bilangan genap s.d 20</h3>";
$n = 2;
while ($n <= 20) {
    echo $n . "<br>";
    // Menambah 2 agar tetap ke bilangan genap berikutnya
    $n += 2;
}

// do-while menjalankan isi blok sebelum memeriksa kondisi
echo "<h3>do-while</h3>";
$x = 100;
do {
    echo "Nilai x = $x";
} while ($x < 10);

// Perulangan bersarang untuk membuat tabel perkalian 1 sampai 5
echo "<h3>Tabel Perkalian 1-5</h3>";
echo "<table border='1' cellpadding='5'>";
// Perulangan luar membuat baris
for ($baris = 1; $baris <= 5; $baris++) {
    echo "<tr>";
    // Perulangan dalam membuat kolom dan menghitung hasil perkalian
    for ($kolom = 1; $kolom <= 5; $kolom++) {
        echo "<td>" . ($baris * $kolom) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

// Contoh penggunaan break dan continue
echo "<h3>break &amp; continue</h3>";
for ($i = 1; $i <= 10; $i++) {
    // continue melewati angka 3
    if ($i == 3) continue;
    // break menghentikan perulangan saat angka 8
    if ($i == 8) break;
    echo $i . " ";
}
