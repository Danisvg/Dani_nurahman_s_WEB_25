<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dosen</title>
    <style>
        table {
            border-collapse: collapse;
            width: 350px;
            font-family: Arial, sans-serif;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 10px;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<?php
$Dosen = [
    'nama' => 'nur',
    'domisili' => 'bandung',
    'jenis_kelamin' => 'laki-laki',
];
?>

<table>
    <tr>
        <th colspan="2">Biodata Dosen</th>
    </tr>
    <tr>
        <td><strong>Nama</strong></td>
        <td><?php echo $Dosen['nama']; ?></td>
    </tr>
    <tr>
        <td><strong>Domisili</strong></td>
        <td><?php echo $Dosen['domisili']; ?></td>
    </tr>
    <tr>
        <td><strong>Jenis Kelamin</strong></td>
        <td><?php echo $Dosen['jenis_kelamin']; ?></td>
    </tr>
</table>

</body>
</html>
