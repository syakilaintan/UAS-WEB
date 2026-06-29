<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tamu WHERE id_tamu='$id'");
$tamu = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_tamu']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $tipe_kamar = $_POST['tipe_kamar'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $status = $_POST['status'];

    mysqli_query($koneksi, "UPDATE tamu SET
        nama_tamu='$nama',
        email='$email',
        no_hp='$no_hp',
        tipe_kamar='$tipe_kamar',
        checkin='$checkin',
        checkout='$checkout',
        keterangan='$keterangan',
        status='$status'
        WHERE id_tamu='$id'");

    header("Location: tamu.php");
    exit;
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Edit Booking Tamu</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header>Edit Booking Tamu Hotel</header>

<div class="container">
    <aside>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="pegawai.php">Data Pegawai</a></li>
            <li><a href="tamu.php" class="aktif">Data Tamu</a></li>
            <li><a href="logout.php">Keluar</a></li>
        </ul>
    </aside>

    <section class="main">
        <h2 class="judul">Form Edit Booking Tamu</h2>

        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_tamu" value="<?= htmlspecialchars($tamu['nama_tamu']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($tamu['email']); ?>" required>

            <label>No HP</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($tamu['no_hp']); ?>" required>

            <label>Tipe Kamar</label>
            <select name="tipe_kamar" required>
                <?php
                $list_kamar = ['Family Room', 'Deluxe Room', 'Executive Room', 'Junior Suite', 'President Suite'];
                foreach ($list_kamar as $kamar) {
                    $selected = $tamu['tipe_kamar'] == $kamar ? 'selected' : '';
                    echo "<option $selected>$kamar</option>";
                }
                ?>
            </select>

            <label>Tanggal Check-in</label>
            <input type="date" name="checkin" value="<?= $tamu['checkin']; ?>" required>

            <label>Tanggal Check-out</label>
            <input type="date" name="checkout" value="<?= $tamu['checkout']; ?>" required>

            <label>Status Booking</label>
            <select name="status">
                <option <?= $tamu['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                <option <?= $tamu['status'] == 'Check-in' ? 'selected' : ''; ?>>Check-in</option>
                <option <?= $tamu['status'] == 'Check-out' ? 'selected' : ''; ?>>Check-out</option>
            </select>

            <label>Keterangan</label>
            <textarea name="keterangan"><?= htmlspecialchars($tamu['keterangan']); ?></textarea>

            <button type="submit" name="update" class="tombol">Update</button>
        </form>
    </section>
</div>

<footer>Copyright &copy; 2026 Claro Makassar</footer>
</body>
</html>