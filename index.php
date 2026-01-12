<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM tabungan ORDER BY tanggal DESC");
$total = mysqli_query($koneksi, "SELECT SUM(jumlah) AS total FROM tabungan");
$saldo = mysqli_fetch_assoc($total)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Nabung</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <body class="dashboard-page">
    <!-- LOGO DASHBOARD -->
    <div class="logo-wrapper">
        <img src="images/ky&mt.jpg" class="logo" alt="Logo Aplikasi Nabung">
    </div>

    <h2>yg rajin nabungnya</h2>

    <p>
        Login sebagai <b><?= $_SESSION['username']; ?></b> |
        <a href="logout.php" class="logout">Logout</a>
    </p>

    <div class="saldo">
        Saldo Total <br>
        Rp <span id="saldo"><?= number_format($saldo); ?></span>
    </div>

    <form action="simpan.php" method="post">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="number" id="jumlah" name="jumlah" placeholder="Jumlah Nabung" required>
        <button type="submit">Simpan</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($r=mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $r['nama']; ?></td>
            <td>Rp <?= number_format($r['jumlah']); ?></td>
            <td><?= $r['tanggal']; ?></td>
            <td>
                <a href="hapus.php?id=<?= $r['id']; ?>" class="hapus">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

<script>
let saldoAwal = <?= $saldo ?>;
let jumlah = document.getElementById("jumlah");
let saldo = document.getElementById("saldo");

jumlah.addEventListener("input", () => {
    saldo.innerText = (saldoAwal + (parseInt(jumlah.value)||0)).toLocaleString();
});
</script>

</body>
</html>
