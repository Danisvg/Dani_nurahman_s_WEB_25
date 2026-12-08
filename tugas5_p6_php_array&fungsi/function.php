<?php
    function perkenalan(){
        echo "assswrwb<br/>";
        echo "salken, dani<br/>";
        echo "salken<br/>";
    }

    perkenalan();
    perkenalan();


    function perkenalan1($nama, $salam){
        echo $salam.",";
        echo "perkenalkan nama saya".$nama."<br/>";
        echo "salken<br/>";
    }

    perkenalan1("John", "Halo");
    
    echo "<hr/>";

    $saya = "yoga";
    $ucapansalam = "selamat pagi";

    perkenalan1($saya, $ucapansalam);


    function perkenalan2($nama, $salam="asalamualaikum"){
        echo $salam.",";
        echo "perkenalkan nama saya".$nama."<br/>";
        echo "salken<br/>";
    }

    perkenalan2("yoga","halo");
    echo"<hr/>";
    $saya = "john";
    $ucapansalam = "selamat pagi";
    perkenalan2($saya);

    // function hitungUmur($thn_lhr, $thn_skrg){
    //     $umur = $thn_skrg - $thn_lhr;
    //     return $umur;
    // }
    // echo "umur saya adalah ".hitungUmur(1998, 2026)." tahun";

    function hitungUmur1($thn_lhr, $thn_skrg){
        $umur = $thn_skrg - $thn_lhr;
        return $umur;
    }
    function perkenalan3($nama, $salam="asalamualaikum"){
        echo $salam.",";
        echo "perkenalkan nama saya".$nama."<br/>";
        echo "umur saya adalah ".hitungUmur1(1999, 2025)." tahun";
        echo "salken<br/>";
    }
    perkenalan3 ("yoga");
?>

