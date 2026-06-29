<?php
session_start();
include "koneksi.php";

$tipe_dari_landing = isset($_GET['tipe_kamar']) ? $_GET['tipe_kamar'] : "";

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_tamu']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $tipe_kamar = $_POST['tipe_kamar'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    mysqli_query($koneksi, "INSERT INTO tamu VALUES (
        NULL,
        '$nama',
        '$email',
        '$no_hp',
        '$tipe_kamar',
        '$checkin',
        '$checkout',
        '$keterangan',
        'Pending'
    )");

    if (isset($_SESSION['login'])) {
        header("Location: tamu.php");
    } else {
        header("Location: index.php");
    }
    exit;
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Form Tamu Hotel</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header>Form Booking Tamu Hotel</header>

<div class="container">
    <?php if (isset($_SESSION['login'])) { ?>
    <aside>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="pegawai.php">Data Pegawai</a></li>
            <li><a href="tamu.php" class="aktif">Data Tamu</a></li>
            <li><a href="logout.php">Keluar</a></li>
        </ul>
    </aside>
    <?php } ?>

    <section class="main">
        <h2 class="judul">Form Booking Tamu</h2>

        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_tamu" placeholder="Masukkan nama" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>No HP</label>
            <input type="text" name="no_hp" placeholder="Masukkan nomor HP" required>

            <label>Tipe Kamar</label>
            <select name="tipe_kamar" required>
                <option value="">-- Pilih Kamar --</option>
                <?php
                $list_kamar = ['Family Room', 'Deluxe Room', 'Executive Room', 'Junior Suite', 'President Suite'];
                foreach ($list_kamar as $kamar) {
                    $selected = $tipe_dari_landing == $kamar ? 'selected' : '';
                    echo "<option value='$kamar' $selected>$kamar</option>";
                }
                ?>
            </select>

            <label>Tanggal Check-in</label>
            <input type="date" name="checkin" required>

            <label>Tanggal Check-out</label>
            <input type="date" name="checkout" required>

            <label>Keterangan</label>
            <textarea name="keterangan" placeholder="Tambahan (opsional)"></textarea>

            <button type="submit" name="simpan" class="tombol">Simpan</button>
        </form>
    </section>
</div>

<footer>Copyright &copy; 2026 Claro Makassar</footer>
</body>
</html>