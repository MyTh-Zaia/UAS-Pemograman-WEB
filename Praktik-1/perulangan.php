<?php
// for
echo "<h3>Perulangan Bilangan 1-10</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . "";
}

// while    
echo "<h3>While: Bilangan genap Sampai 20</h3>";
$n = 2;
while ($n <= 20) {
    echo $n . "";
    $n += 2;
}

// do while(minimal di jalankan 1x)
echo "<h3> do-while</h3>";
$x = 100;
do {
    echo "Nilai X: $x";
} while ($x <= 10);