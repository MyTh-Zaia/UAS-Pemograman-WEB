<?php
// Array berindeks: data diakses menggunakan nomor indeks
$buah = ["Mangga", "Jeruk", "Durian"];
$buah[] = "Salak"; // tambah di akhir

// Indeks pertama array adalah 0
echo "Buah pertama: $buah[0] <br>";
// count menghitung jumlah isi array
echo "Jumlah buah: " . count($buah) . "<br>";

// Array asosiatif menggunakan nama kunci
echo "<h3>Array Asosiatif</h3>";
$mhs = [
    "nim"   => "2205102045",
    "nama"  => "Matius Remon Pratama",
    "prodi" => "Manajemen Informatika",
];

echo "Nama: " . $mhs["nama"] . "<br>";
// foreach membaca setiap pasangan kunci dan nilai
foreach ($mhs as $kunci => $nilai) {
    echo ucfirst($kunci) . ": $nilai <br>";
}

// Array multidimensi berisi beberapa array data mahasiswa
echo "<h3>Array Multidimensi</h3>";
$daftar = [
    ["nim" => "001", "nama" => "Andi",  "nilai" => 88],
    ["nim" => "002", "nama" => "Sari",  "nilai" => 74],
    ["nim" => "003", "nama" => "Yosua", "nilai" => 91],
];

// Menampilkan data mahasiswa dalam tabel
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>No</th><th>NIM</th><th>Nama</th><th>Nilai</th></tr>";
foreach ($daftar as $i => $d) {
    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>{$d['nim']}</td>";
    echo "<td>{$d['nama']}</td>";
    echo "<td>{$d['nilai']}</td>";
    echo "</tr>";
}
echo "</table>";

// Contoh fungsi bawaan untuk mengolah array angka
echo "<h3>Fungsi Bawaan Array</h3>";
$angka = [45, 12, 78, 33, 90];
// Mengurutkan angka dari kecil ke besar
sort($angka);
echo "Urut naik: " . implode(", ", $angka) . "<br>";
// Menampilkan angka terbesar
echo "Maksimum: " . max($angka) . "<br>";
// Menghitung rata-rata dari seluruh angka
echo "Rata-rata: " . array_sum($angka) / count($angka) . "<br>";
// Menampilkan angka yang lebih besar dari 40
print_r(array_filter($angka, fn($n) => $n > 40));
?>