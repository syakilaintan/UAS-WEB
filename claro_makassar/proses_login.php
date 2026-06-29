<?php
session_start();
include "koneksi.php";

$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email' AND password='$password'");

if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['email'] = $data['email'];

    header("Location: dashboard.php");
} else {
    header("Location: login.php?pesan=Email atau password salah!");
}
?>