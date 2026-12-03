<?php
    $nilaiNumerik = 92;

    $jarakSaatini = 0;
    $JarakTarget = 500;
    $peningkatanHarian = 30;

    $jumlahLahan = 10;
    $tanamanPerLahan = 5;
    $buahPerTanaman = 10;
    $jumlahBuah = 0;

    $skorUjian = [85, 92, 78, 96, 88];
    $totalSkor = 0;

    $nilaiSiswa = [85, 92, 58, 64, 90, 55, 88, 79, 70, 96];

    if ($nilaiNumerik >= 90 && $nilaiNumerik <= 100) {
        echo "Nilai A<br><br>";
    } elseif ($nilaiNumerik >= 80 && $nilaiNumerik < 90) {
        echo "Nilai B<br><br>";
    } elseif ($nilaiNumerik >= 70 && $nilaiNumerik < 80) {
        echo "Nilai C<br><br>";
    } elseif ($nilaiNumerik < 70) {
        echo "Nilai D<br><br>";
    }

    $hari = 0;
    while ($jarakSaatini < $JarakTarget) {
        $jarakSaatini += $peningkatanHarian;
        $hari++;
    }
    echo "Atlet tersebut memerlukan $hari hari untuk mencapai jarak $JarakTarget kilometer<br>";

    for($i = 1; $i <= $jumlahLahan; $i++) {
        $jumlahBuah += $tanamanPerLahan * $buahPerTanaman;
    }
    echo "<br>Jumlah buah yang dihasilkan adalah $jumlahBuah buah";

    foreach ($skorUjian as $skor) {
        $totalSkor += $skor;
    }
    echo "<br><br>Total skor ujian adalah $totalSkor <br>";

    foreach ($nilaiSiswa as $nilai){
        if ($nilai < 60){
            echo "Nilai: $nilai (tidak lulus) <br>";
            continue;
        }
        echo "Nilai: $nilai (lulus)<br>";
    }

    $nilaiMhs = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];

    

?>