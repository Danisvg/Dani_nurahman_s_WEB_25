<?php
    $a = 10;
    $b = 5;

    $hasilTambah = $a + $b;
    $hasilKurang = $a - $b;
    $hasilKali = $a * $b;
    $hasilBagi = $a / $b;
    $hasilModulus = $a % $b;
    $pangkat = $a ** $b;

    $hasilSama = ($a == $b);
    $hasilTidakSama = ($a != $b);
    $hasilLebihBesar = ($a > $b);
    $hasilLebihKecil = ($a < $b);
    $hasilLebihBesarSama = ($a >= $b);
    $hasilLebihKecilSama = ($a <= $b);

    $hasilAnd = $a && $b;
    $hasilOr = $a || $b;
    $hasilNota = !$a;
    $hasilNotb = !$b;

    $hasilPe1 =$a += $b;
    $hasilPe2 =$a -= $b;
    $hasilPe3 =$a *= $b;
    $hasilPe4 =$a /= $b;
    $hasilPe5 =$a %= $b;

    $hasilIdentik = $a === $b;
    $hasilTidakIdentik = $a !== $b;

    $totalKursi = 45;
    $kursiTerisi = 28;
    $kursiKosong = $totalKursi - $kursiTerisi;
    $presentaseKursiKosong = ($kursiKosong / $totalKursi) * 100;
    $hasilPembulatan = round($presentaseKursiKosong, 2);

    echo "hasil tambah: $hasilTambah <br>";
    echo "hasil kurang: $hasilKurang <br>";
    echo "hasil kali: $hasilKali <br>";
    echo "hasil bagi: $hasilBagi <br>";
    echo "hasil modulus: $hasilModulus <br>";
    echo "pangkat: $pangkat <br><br>";

    echo "hasil sama: $hasilSama <br>";
    echo "hasil tidak sama: $hasilTidakSama <br>";
    echo "hasil lebih besar: $hasilLebihBesar <br>";
    echo "hasil lebih kecil: $hasilLebihKecil <br>";
    echo "hasil lebih besar sama: $hasilLebihBesarSama <br>";
    echo "hasil lebih kecil sama: $hasilLebihKecilSama <br><br>";

    echo "hasil and: $hasilAnd <br>";
    echo "hasil or: $hasilOr <br>";
    echo "hasil not a: $hasilNota <br>";
    echo "hasil not b: $hasilNotb <br><br>";

    echo "hasil +=: $hasilPe1 <br>";
    echo "hasil -=: $hasilPe2 <br>";
    echo "hasil *=: $hasilPe3 <br>";
    echo "hasil /=: $hasilPe4 <br>";
    echo "hasil %=: $hasilPe5 <br><br>";

    echo "hasil identik: $hasilIdentik <br>";
    echo "hasil tidak identik: $hasilTidakIdentik <br><br>";

    echo "Total kursi: $totalKursi <br>";
    echo "Kursi terisi: $kursiTerisi <br>";
    echo "Kursi kosong: $kursiKosong <br>";
    echo "Presentase kursi kosong: $hasilPembulatan% <br><br>";


$nilai = array(85, 92, 78, 64, 90, 75, 88, 79, 70, 96);

sort($nilai);

$nilai_terpilih = array_slice($nilai, 2, count($nilai) - 4);

$total_nilai = array_sum($nilai_terpilih);
$rata_rata = $total_nilai / count($nilai_terpilih);

echo "Nilai yang digunakan: " . implode(", ", $nilai_terpilih) . "<br>";
echo "Total nilai: " . $total_nilai . "<br>";
echo "Nilai rata-rata: " . $rata_rata . "<br><br>";



$harga_awal = 120000;
$diskon = 0;

if ($harga_awal > 100000) {
    $diskon = 0.20 * $harga_awal;
}

$harga_bayar = $harga_awal - $diskon;

echo "Harga awal: Rp " . number_format($harga_awal, 0, ',', '.') . "<br>";
echo "Diskon (20%): Rp " . number_format($diskon, 0, ',', '.') . "<br>";
echo "Harga yang harus dibayar: Rp " . number_format($harga_bayar, 0, ',', '.') . "<br><br>";



$poin = 650;

$hadiah = ($poin > 500) ? "YA" : "TIDAK";

echo "Total skor pemain adalah: " . $poin . "<br>";
echo "Apakah pemain mendapatkan hadiah tambahan? " . $hadiah . "<br>";
?>

