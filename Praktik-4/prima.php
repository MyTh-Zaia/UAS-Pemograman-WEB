<?php
// Memeriksa apakah angka merupakan bilangan prima
function isPrima(int $n): bool
{
    // Bilangan prima harus lebih besar dari 1
    if ($n < 2) {
        return false;
    }

    // Cek apakah angka habis dibagi bilangan lain
    for ($pembagi = 2; $pembagi < $n; $pembagi++) {
        if ($n % $pembagi == 0) {
            return false;
        }
    }

    return true;
}

// Periksa angka 1 sampai 100 dan tampilkan yang prima
echo "<h3>Bilangan Prima 1-100</h3>";
for ($i = 1; $i <= 100; $i++) {
    if (isPrima($i)) {
        echo $i . " ";
    }
}
?>
