<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Array Terindeks</h1>
    <?php
        $ListDosen = ["nur","bagas","dwi"];

        for($i=0; $i<count($ListDosen); $i++){
            echo " Dosen ke-".($i+1)." adalah ".$ListDosen[$i];
        }
    ?>
</body>
</html>