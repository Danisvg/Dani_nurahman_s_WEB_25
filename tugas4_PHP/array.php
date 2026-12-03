<?php
    $nilailMahasiswa =  [85, 92, 78, 64, 90, 55, 88, 79, 70, 96];
    $nilaiLulus = [];

    foreach ($nilailMahasiswa as $nilai) {
        if ($nilai >= 75) {
            $nilaiLulus[] = $nilai;
        }
    }

    echo "Daftar nilai mahasiswa yang lulus: " . implode(", ", $nilaiLulus) . "<br><br>";
   
    
    $daftarKaryawan = [
        ['alice', 7],
        ['bob', 5],
        ['charlie', 8],
        ['david', 6],
        ['eve', 9]
    ];

    $karyawanPengalamanLimaTahun = [];

    foreach ($daftarKaryawan as $karyawan){
        if ($karyawan[1] > 5){
            $karyawanPengalamanLimaTahun[] = $karyawan[0];
        }
    }

    echo "dafatr karyawan dengan pengalaman kerja lebih dari 5 tahun: " . implode(',',$karyawanPengalamanLimaTahun)."<br><br>";


    $daftarNilali = [
        'matematika' => [
            ['alice', 85],
            ['bob', 92],
            ['charlie', 78]
        ],
        'fisika' => [
            ['alice', 90],
            ['bob', 88],
            ['charlie', 75]
        ],
        'kimia' => [
            ['alice', 92],
            ['bob', 80],
            ['charlie', 85]
        ],
    ];

    $matakuliah = "fisika";

    echo "Daftar nilai mahasiswa dalam mata kuliah $matakuliah: <br>";

    foreach ($daftarNilali[$matakuliah] as $nilai){
        echo "nama: {$nilai[0]},<br> Nilai: {$nilai[1]} <br>";
    };echo "<br><br>";


    $daftarNilai = [
        ["Alice", 85],
        ["Bob", 92],
        ["Charlie", 78],
        ["David", 64],
        ["Eva", 90]
    ];

    $totalNilai = 0;
    foreach ($daftarNilai as $siswa) {
        $totalNilai += $siswa[1];
    }

    $rataRata = $totalNilai / count($daftarNilai);

    echo "Rata-rata nilai kelas: " . $rataRata . "<br><br>";
    echo "Daftar siswa dengan nilai di atas rata-rata:<br>";

    foreach ($daftarNilai as $siswa) {
        if ($siswa[1] > $rataRata) {
            echo "Nama: " . $siswa[0] . ", Nilai: " . $siswa[1] . "<br>";
        }
    }
?>