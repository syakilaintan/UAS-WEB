<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $nama_foto = "";

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $nama_file_asli = $_FILES['foto']['name'];
        $tmp_foto = $_FILES['foto']['tmp_name'];

        $ekstensi = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));
        $format_diizinkan = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ekstensi, $format_diizinkan)) {
            echo "<script>
                    alert('Foto harus berformat JPG, JPEG, PNG, atau GIF!');
                    window.history.back();
                  </script>";
            exit;
        }

        $nama_foto = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $nama_file_asli);

        if (!move_uploaded_file($tmp_foto, "img/" . $nama_foto)) {
            echo "<script>
                    alert('Foto gagal diupload. Pastikan folder img tersedia.');
                    window.history.back();
                  </script>";
            exit;
        }
    }

    $query = "INSERT INTO pegawai 
        (nama_pegawai, jenis_kelamin, tanggal_lahir, jabatan, foto, keterangan) 
        VALUES 
        ('$nama', '$jenis_kelamin', '$tanggal_lahir', '$jabatan', '$nama_foto', '$keterangan')";

    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        header("Location: pegawai.php");
        exit;
    } else {
        echo "<script>
                alert('Data pegawai gagal disimpan!');
                window.history.back();
              </script>";
    }
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Form Tambah Pegawai</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header>Form Tambah Pegawai Hotel</header>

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
        <h2 class="judul">Form Tambah Pegawai</h2>

        <form method="POST" enctype="multipart/form-data">
            <label>Nama Pegawai</label>
            <input type="text" name="nama_pegawai" placeholder="Masukkan nama pegawai" required>

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>

            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required>

            <label>Jabatan</label>
            <select name="jabatan" required>
                <option value="">-- Pilih Jabatan --</option>
                <option>Resepsionis</option>
                <option>Housekeeping</option>
                <option>Chef</option>
                <option>Front Office</option>
                <option>Security</option>
                <option>Manager</option>
            </select>

            <label>Upload Foto</label>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.gif,image/*">

            <label>Keterangan</label>
            <textarea name="keterangan" placeholder="Tambahan (opsional)"></textarea>

            <button type="submit" name="simpan" class="tombol">Simpan</button>
        </form>
    </section>
</div>

<footer>Copyright &copy; 2026 Claro Makassar</footer>
</body>
</html>