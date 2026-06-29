<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE id_pegawai='$id'");
$pegawai = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jabatan = $_POST['jabatan'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $foto_baru = $_FILES['foto']['name'];

    if ($foto_baru != "") {
        $nama_foto = time() . "_" . $foto_baru;
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $nama_foto);

        if (!empty($pegawai['foto']) && file_exists("uploads/" . $pegawai['foto'])) {
            unlink("uploads/" . $pegawai['foto']);
        }

        mysqli_query($koneksi, "UPDATE pegawai SET
            nama_pegawai='$nama',
            jenis_kelamin='$jenis_kelamin',
            tanggal_lahir='$tanggal_lahir',
            jabatan='$jabatan',
            foto='$nama_foto',
            keterangan='$keterangan'
            WHERE id_pegawai='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE pegawai SET
            nama_pegawai='$nama',
            jenis_kelamin='$jenis_kelamin',
            tanggal_lahir='$tanggal_lahir',
            jabatan='$jabatan',
            keterangan='$keterangan'
            WHERE id_pegawai='$id'");
    }

    header("Location: pegawai.php");
    exit;
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Edit Pegawai</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header>Edit Pegawai Hotel</header>

<div class="container">
    <aside>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="pegawai.php" class="aktif">Data Pegawai</a></li>
            <li><a href="tamu.php">Data Tamu</a></li>
            <li><a href="logout.php">Keluar</a></li>
        </ul>
    </aside>

    <section class="main">
        <h2 class="judul">Form Edit Pegawai</h2>

        <form method="POST" enctype="multipart/form-data">
            <label>Nama Pegawai</label>
            <input type="text" name="nama_pegawai" value="<?= htmlspecialchars($pegawai['nama_pegawai']); ?>" required>

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" <?= $pegawai['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= $pegawai['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
            </select>

            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="<?= $pegawai['tanggal_lahir']; ?>" required>

            <label>Jabatan</label>
            <select name="jabatan" required>
                <?php
                $jabatan_list = ['Resepsionis', 'Housekeeping', 'Chef', 'Front Office', 'Security', 'Manager'];
                foreach ($jabatan_list as $jabatan) {
                    $selected = $pegawai['jabatan'] == $jabatan ? 'selected' : '';
                    echo "<option $selected>$jabatan</option>";
                }
                ?>
            </select>

            <label>Upload Foto Baru</label>
            <input type="file" name="foto" accept="image/*">

            <label>Keterangan</label>
            <textarea name="keterangan"><?= htmlspecialchars($pegawai['keterangan']); ?></textarea>

            <button type="submit" name="update" class="tombol">Update</button>
        </form>
    </section>
</div>

<footer>Copyright &copy; 2026 Claro Makassar</footer>
</body>
</html>