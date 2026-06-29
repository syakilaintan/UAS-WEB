<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$data_pegawai = mysqli_query($koneksi, "SELECT * FROM pegawai ORDER BY id_pegawai DESC");
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Data Pegawai Hotel</title>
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
            <li><a href="pegawai.php" class="aktif">Data Pegawai</a></li>
            <li><a href="tamu.php">Data Tamu (Booking)</a></li>
            <li><a href="logout.php">Keluar</a></li>
        </ul>
    </aside>

    <section class="main">
        <h2 class="judul">Data Pegawai Hotel</h2>
        <a class="tombol" href="tambah_pegawai.php">Tambah</a>

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>Jabatan</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; ?>

                <?php while ($pegawai = mysqli_fetch_assoc($data_pegawai)) { ?>
                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <?php
                        $path_foto = "img/" . $pegawai['foto'];

                        if (!empty($pegawai['foto']) && file_exists($path_foto)) {
                        ?>
                            <img 
                                src="<?= htmlspecialchars($path_foto); ?>" 
                                width="100" 
                                height="100"
                                style="object-fit: cover;"
                                alt="Foto <?= htmlspecialchars($pegawai['nama_pegawai']); ?>"
                            >
                        <?php } else { ?>
                            <span>Tidak ada foto</span>
                        <?php } ?>
                    </td>

                    <td><?= htmlspecialchars($pegawai['nama_pegawai']); ?></td>
                    <td><?= $pegawai['jenis_kelamin'] == 'Laki-laki' ? 'L' : 'P'; ?></td>
                    <td><?= date('d F Y', strtotime($pegawai['tanggal_lahir'])); ?></td>
                    <td><?= htmlspecialchars($pegawai['jabatan']); ?></td>
                    <td><?= htmlspecialchars($pegawai['keterangan']); ?></td>

                    <td>
                        <a class="tombol edit" href="edit_pegawai.php?id=<?= $pegawai['id_pegawai']; ?>">Edit</a>

                        <a 
                            class="tombol hapus" 
                            href="hapus_pegawai.php?id=<?= $pegawai['id_pegawai']; ?>" 
                            onclick="return confirm('Yakin ingin menghapus data pegawai ini?')"
                        >
                            Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($data_pegawai) == 0) { ?>
                <tr>
                    <td colspan="8">Belum ada data pegawai.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
</div>

<footer>Copyright &copy; 2026 Claro Makassar</footer>
</body>
</html>