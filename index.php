<?php
include_once '../config/Database.php';
include_once '../class/buku.php';

$database = new Database();
$db = $database->getConnection();

$buku = new Buku($db);
$data = $buku->tampilkanData();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Buku Di Perpustakaan</h2>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = $data->fetch(PDO::FETCH_ASSOC)) : ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['judul'] ?></td>
        <td><?= $row['penulis'] ?></td>
        <td><?= $row['tahun_terbit'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>