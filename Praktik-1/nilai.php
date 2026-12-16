
<?php
$nilai=90;

if($nilai >= 85){
    $grade = "A";
}elseif($nilai >= 70){
    $grade = "B";
}elseif($nilai >= 55){
    $grade = "C";
}elseif($nilai >= 40){
    $grade = "D";
}else{
    $grade = "E";
}
echo "Nilai $nilai, Grade $grade<br>";

//Operator Ternary
$status = ($nilai >= 55) ? "Lulus" : "Tidak Lulus";
echo "Status: $status<br>";

//switch
$hari = date("N"); //1 = Senin, 2 = Selasa, ..., 7 = Minggu
switch($hari) {
    case 1:
        echo "Hari ini adalah Senin<br>";
        break;
    case 2:
        echo "Hari ini adalah Selasa<br>";
        break;
    case 3:
        echo "Hari ini adalah Rabu<br>";
        break;
    case 4:
        echo "Hari ini adalah Kamis<br>";
        break;
    case 5:
        echo "Hari ini adalah Jumat<br>";
        break;
    case 6:
        echo "Hari ini adalah Sabtu<br>";
        break;
    case 7:
        echo "Hari ini adalah akhir pekan<br>";
        break;
    default:
    echo "Hari tidak ada<br>";
}

//Match (PHP 8.0+)
$Keterangan = match($grade) {
    "A" => "Sangat Baik",
    "B" => "Baik",
    "C" => "Cukup",
    "D" => "Kurang",
    "E" => "Tidak Lulus",
};
echo "Keterangan: $Keterangan<br>";
?>