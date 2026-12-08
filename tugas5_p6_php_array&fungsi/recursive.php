<?php
    // function tampilkan(){
    //     echo"hello world <br>";

    //     tampilkan();
    // }

    // tampilkan();

    function tampilkanAngka(int $jumlah, int $indeks = 1) {
        echo "perulangan ke-{$indeks} <br>";

        if ($indeks < $jumlah) {
            tampilkanAngka($jumlah, $indeks + 1);
        }
    }
    tampilkanAngka(20);
    ?>