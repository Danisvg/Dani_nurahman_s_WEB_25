<?php
    $a = 10;
    $b = 5;
    $c = $a + 5;
    $d =$b + (10 * 5);
    $e = $d - $c;

    echo " variabel a = $a, variabel b = $b, variabel c = $c, variabel d = $d, variabel e = $e";
    var_dump($e);

    $nilaiMatematika = 5.1;
    $nilaiIPA = 6.5;
    $nialailBahasaIndonesia = 9;

    $rataRata = ($nilaiMatematika + $nilaiIPA + $nialailBahasaIndonesia) / 3;
    echo "nilai matematika: $nilaiMatematika <br>, nilai IPA: $nilaiIPA <br>, nilai bahasa Indonesia: $nialailBahasaIndonesia <br>";
    echo "Rata-rata nilai: $rataRata";
    var_dump($rataRata);

    $apakasSiswaLulus = true;
    $apakahSiswaSudahUjian = false;

    var_dump($apakasSiswaLulus);
    echo"<br>";
    var_dump($apakahSiswaSudahUjian);

    $namaDepan = "Budi";
    $namaBelakang = "Santoso";
    $namaLengkap ="{$namaDepan} {$namaBelakang}";
    $namaLengkap2 = $namaDepan . " " . $namaBelakang;

    echo "Nama Depan: {$namaDepan} <br>";
    echo 'Nama Belakang: ' . $namaBelakang . '<br>';
    echo $namaLengkap . '<br>';

    $listMahasiswa = ["Budi", "Santoso", "Lala", "Rina"];
    echo $listMahasiswa[0] . '<br>';
    ?>