<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT foto FROM pegawai WHERE id_pegawai='$id'");
$pegawai = mysqli_fetch_assoc($data);

if (!empty($pegawai['foto']) && file_exists("uploads/" . $pegawai['foto'])) {
    unlink("uploads/" . $pegawai['foto']);
}

mysqli_query($koneksi, "DELETE FROM pegawai WHERE id_pegawai='$id'");

header("Location: pegawai.php");
exit;
?>