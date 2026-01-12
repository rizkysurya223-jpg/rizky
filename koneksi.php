<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_nabung");

if (!$koneksi) {
    die("Koneksi ke database gagal!");
}
