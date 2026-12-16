<?php
// Fungsi tanpa parameter
function salam(): void
{
    echo "Selamat datang di praktikum PHP<br>";
}

// Fungsi dengan parameter dan nilai default
function sapa(string $nama, string $waktu = "pagi"): string
{
    return "Selamat $waktu, $nama!";
}

// Fungsi dengan nilai kembali
function hitungGrade(float $nilai): string
{
    return match (true) {
        $nilai >= 85 => "A",
        $nilai >= 70 => "B",
        $nilai >= 55 => "C",
        $nilai >= 40 => "D",
        default => "E",
    };
}

// Fungsi rekursif
function faktorial(int $n): int
{
    return ($n <= 1) ? 1 : $n * faktorial($n - 1);
}

salam();
echo sapa("Andi") . "<br>";
echo sapa("Sari", "malam") . "<br>";
echo "Nilai 82 = grade " . hitungGrade(82) . "<br>";
echo "5! = " . faktorial(5) . "<br>";

// Fungsi anonim dan arrow function
$kuadrat = fn($x) => $x * $x;
echo "Kuadrat 9 = " . $kuadrat(9);
?>