<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$data_tamu = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY id_tamu DESC");
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Data Tamu Hotel</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header>Dashboard Hotel Claro Makassar</header>

<div class="container">
    <aside>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="pegawai.php">Data Pegawai</a></li>
            <li><a href="tamu.php" class="aktif">Data Tamu (Booking)</a></li>
            <li><a href="logout.php">Keluar</a></li>
        </ul>
    </aside>

    <section class="main">
        <h2 class="judul">Data Tamu Hotel</h2>
        <a class="tombol" href="tambah_tamu.php">Tambah</a>

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Tipe Kamar</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; ?>
                <?php while ($tamu = mysqli_fetch_assoc($data_tamu)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($tamu['nama_tamu']); ?></td>
                    <td><?= htmlspecialchars($tamu['email']); ?></td>
                    <td><?= htmlspecialchars($tamu['no_hp']); ?></td>
                    <td><?= htmlspecialchars($tamu['tipe_kamar']); ?></td>
                    <td><?= date('d F Y', strtotime($tamu['checkin'])); ?></td>
                    <td><?= date('d F Y', strtotime($tamu['checkout'])); ?></td>
                    <td>
                        <?php
                        $class_status = strtolower(str_replace('-', '', $tamu['status']));
                        ?>
                        <span class="status <?= $class_status; ?>"><?= $tamu['status']; ?></span>
                    </td>
                    <td>
                        <a class="tombol edit" href="edit_tamu.php?id=<?= $tamu['id_tamu']; ?>">Edit</a>
                        <a class="tombol hapus" href="hapus_tamu.php?id=<?= $tamu['id_tamu']; ?>" onclick="return confirm('Yakin ingin menghapus booking ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
</div>

<footer>Copyright &copy; 2026 Claro Makassar</footer>
</body>
</html>