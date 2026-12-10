<?php
$umur;
    if (isset($umur) && $umur >= 10) {
        echo "anda sudah dewasa";
    } else {
        echo " anda belum dewasa atau variable 'umur' tidak ditemukan";
    }

    echo"<br/><br/>";

$data = array("nama" => "jane", "usia" => 25);
    if (isset($data["nama"], $data["usia"])) {
        echo "nama: ".$data["nama"]."<br/>";
        echo "usia: ".$data["usia"];
    }else{
        echo "variable 'nama' atau 'usia' tidak ditemukan";
    }
    ?>