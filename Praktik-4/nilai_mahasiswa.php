<?php
function hitungGrade(float $nilai): string
{
    //pake match untuk cek grade
    return match (true) {
        $nilai >= 85 => "A",
        $nilai >= 70 => "B",
        $nilai >= 55 => "C",
        $nilai >= 40 => "D",
        default => "E",
    };
}

// Data lima mahasiswa
$mahasiswa = [
    ["nim" => "001", "nama" => "Andi",  "tugas" => 80, "uts" => 85, "uas" => 90],
    ["nim" => "002", "nama" => "Sari",  "tugas" => 75, "uts" => 70, "uas" => 80],
    ["nim" => "003", "nama" => "Yosua", "tugas" => 90, "uts" => 88, "uas" => 92],
    ["nim" => "004", "nama" => "Dina",  "tugas" => 65, "uts" => 75, "uas" => 70],
    ["nim" => "005", "nama" => "Budi",  "tugas" => 50, "uts" => 60, "uas" => 55],
];

// Membuat tabel nilai mahasiswa
echo "<h3>Nilai Akhir Mahasiswa</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>NIM</th><th>Nama</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Grade</th></tr>";
// Menghitung nilai akhir dan menampilkan data setiap mahasiswa
foreach ($mahasiswa as $mhs) {
    // Nilai akhir: tugas 30%, UTS 30%, dan UAS 40%
    $nilaiAkhir = ($mhs["tugas"] * 0.3) + ($mhs["uts"] * 0.3) + ($mhs["uas"] * 0.4);
    echo "<tr>";
    echo "<td>{$mhs['nim']}</td>";
    echo "<td>{$mhs['nama']}</td>";
    echo "<td>{$mhs['tugas']}</td>";
    echo "<td>{$mhs['uts']}</td>";
    echo "<td>{$mhs['uas']}</td>";
    echo "<td>" . number_format($nilaiAkhir, 2) . "</td>";
    echo "<td>" . hitungGrade($nilaiAkhir) . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
