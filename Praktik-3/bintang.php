<?php
echo "<h3>Segitiga Bintang</h3>";

for ($baris = 1; $baris <= 5; $baris++) {
    for ($kolom = 1; $kolom <= $baris; $kolom++) {
        echo "* ";
    }
    echo "<br>";
}
?>
