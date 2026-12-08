<?php
    // $menu = [
    // [  
    // "nama" => "Beranda",
    // ],
    // [
    //     "nama" => "berita",
    //     "subMenu" => [
    //         [
    //         "nama" => "wisata",
    //         "subMenu" => [
    //         [
    //             "nama" => "Pantai",
    //         ],
    //         [
    //             "nama" => "Gunung",
    //         ],
    //         ],
    //     ],
    //     [
    //         "nama" => "kuliner",
    //     ],
    //     [
    //         "nama" => "Hiburan",
    //     ],
    //     ],
    // ],
    // [
    //     "nama" => "tentang"
    // ],
    // [
    //     "nama"=> "kontak"
    // ],
    // ];

    // function tampilkanMenuBertingkat (array $menu){
    //     echo "<ul>";
    //     foreach ($menu as $key => $item){
    //         echo "<li>{$item['nama']}</li>";
    //     }
    //     echo "</ul>";
    // }
    // tampilkanMenuBertingkat($menu);


$menu = [
    [
        "nama" => "Beranda",
    ],
    [
        "nama" => "berita",
        "subMenu" => [
            [
                "nama" => "wisata",
                "subMenu" => [
                    [
                        "nama" => "Pantai",
                    ],
                    [
                        "nama" => "Gunung",
                    ],
                ],
            ],
            [
                "nama" => "kuliner",
            ],
            [
                "nama" => "Hiburan",
            ],
        ],
    ],
    [
        "nama" => "tentang"
    ],
    [
        "nama" => "kontak"
    ],
];

function tampilkanMenuBertingkat(array $menu) {
    echo "<ul>";
    foreach ($menu as $key => $item) {
        echo "<li>{$item['nama']}";
        
        // Cek apakah item memiliki subMenu
        if (isset($item['subMenu'])) {
            // Panggil fungsi dirinya sendiri (rekursif)
            tampilkanMenuBertingkat($item['subMenu']);
        }
        
        echo "</li>";
    }
    echo "</ul>";
}

tampilkanMenuBertingkat($menu);

?>