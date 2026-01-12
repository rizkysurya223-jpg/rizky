<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$jumlah = $_POST['jumlah'];

mysqli_query($koneksi,
    "INSERT INTO tabungan VALUES (NULL, '$nama', '$jumlah', NOW())"
);

header("Location: index.php");
