<?php
echo "<h3>Bilangan Ganjil dan Genap</h3>";
echo "<table border='1' cellpadding='5'>";

for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 == 0) {
        echo "<tr style='background-color: lightblue;'>";
    } else {
        echo "<tr style='background-color: yellow;'>";
    }

    echo "<td>$i</td>";
    echo "</tr>";
}

echo "</table>";
?>
