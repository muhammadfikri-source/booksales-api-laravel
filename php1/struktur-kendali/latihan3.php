<?php
$nama = "Fakhriul";
$nilai = 75;

// if-else multi kondisi
if ($nilai > 85 && $nilai <= 100) {
    $grade = "A";
} else if ($nilai >= 75 && $nilai < 85) {
    $grade = "B";
} else if ($nilai >= 60 && $nilai < 75) {
    $grade = "C";
} else if ($nilai >= 30 && $nilai < 60) {
    $grade = "D";
} else if ($nilai >= 0 && $nilai < 30) {
    $grade = "E";
} else {
    $grade = "Tidak valid";
}

// Keterangan untuk setiap grade
// A = Memuaskan
// B = Baik
// C = Cukup
// D = Kurang
// E = Buruk

switch ($grade) {
    case 'A':
        $predikat = 'Memuaskan';
        break;
    case 'B':
        $predikat = 'Baik';
        break;
    case 'C':
        $predikat = 'Cukup';
        break;
    case 'D':
        $predikat = 'Kurang';
        break;
    case 'E':
        $predikat = 'Buruk';
        break;
    default:
        $predikat = 'Tidak valid';
        break;
}

echo "Nama siswa: $nama";
echo "<br/>Nilai: $nilai";
echo "<br/>Grade: $grade";
echo "<br/>Predikat: $predikat";
?>
