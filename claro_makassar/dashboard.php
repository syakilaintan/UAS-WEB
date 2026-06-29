<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$total_pegawai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pegawai"));
$total_tamu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tamu"));
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Dashboard Hotel</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header>Dashboard Hotel Claro Makassar</header>

<div class="container">
    <aside>
        <ul class="menu">
            <li><a href="dashboard.php" class="aktif">Dashboard</a></li>
            <li><a href="pegawai.php">Data Pegawai</a></li>
            <li><a href="tamu.php">Data Tamu (Booking)</a></li>
            <li><a href="logout.php">Keluar</a></li>
        </ul>
    </aside>

    <section class="main">
        <h1>Selamat Datang di Dashboard Hotel</h1>
        <h3>Anda login sebagai <?= htmlspecialchars($_SESSION['nama']); ?></h3>

        <p>Gunakan menu di samping untuk mengelola data pegawai dan data tamu yang melakukan pemesanan kamar.</p>

        <div class="dashboard-card">
            <div class="card-info">
                <h3><?= $total_pegawai; ?></h3>
                <p>Total Pegawai</p>
            </div>

            <div class="card-info">
                <h3><?= $total_tamu; ?></h3>
                <p>Total Booking Tamu</p>
            </div>
        </div>
    </section>
</div>

<footer>Copyright &copy; 2026 Claro Makassar</footer>
</body>
</html>