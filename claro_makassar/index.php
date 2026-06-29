<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claro Makassar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; }
        header { background-color: #9fb6d8; color: white; padding: 15px 0; }
        nav ul { list-style: none; }
        nav ul li a { color: white; text-decoration: none; font-weight: bold; }
        nav ul li a:hover { color: #ffc107; }
        section { padding: 60px 0; }
        h2 { text-align: center; margin-bottom: 30px; color: #384f72; }
        .hero { position: relative; width: 100vw; height: 400px; left: 50%; transform: translateX(-50%); overflow: hidden; margin-bottom: 30px; }
        .hero img { width: 100%; height: 100%; object-fit: cover; }
        .overlay { position: absolute; top: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(0,0,0,0.6), rgba(0,0,0,0.2), rgba(0,0,0,0)); }
        #about p { font-size: 20px; line-height: 1.8; max-width: 800px; margin: auto; }
        .room-card img { height: 220px; object-fit: cover; }
        .room-card:hover { transform: scale(1.05); transition: 0.3s; }
        .room-card { border-bottom: 4px solid #0d6efd; }
        footer { background-color: #0d6efd; color: white; text-align: center; padding: 15px; }
    </style>
</head>

<body>

<header class="d-flex align-items-center justify-content-between px-4">
    <div class="d-flex align-items-center gap-3">
        <img src="img/logo.png" style="height:50px;">
        <h1 class="m-0">CLARO MAKASSAR</h1>
    </div>

    <nav>
        <ul class="d-flex gap-4 m-0">
            <li><a href="#about">Tentang Hotel</a></li>
            <li><a href="#rooms">Kamar</a></li>
            <li><a href="#booking">Reservasi</a></li>
            <li><a href="#location">Lokasi</a></li>
            <li><a href="login.php">Login Admin</a></li>
        </ul>
    </nav>
</header>

<main>
<section id="about" class="text-center">
    <h2>Tentang Hotel</h2>
    <div class="hero">
        <img src="img/hotel.jpg">
        <div class="overlay"></div>
    </div>

    <p>590 kamar dan suite, hotel dan pusat konvensi bintang empat plus, berlokasi strategis di pusat kota Makassar.</p>
</section>

<section id="rooms" class="bg-light">
<div class="container">
<h2>Tipe Kamar</h2>

<div class="row g-4">
<?php
$kamar = [
    ["Family Room", "Rp 700.000 / malam", "img/family.jpg", "col-md-4"],
    ["Deluxe Room", "Rp 1.000.000 / malam", "img/deluxe.jpg", "col-md-4"],
    ["Executive Room", "Rp 1.500.000 / malam", "img/executive.jpg", "col-md-4"],
    ["Junior Suite", "Rp 2.000.000 / malam", "img/junior.jpg", "col-md-6"],
    ["President Suite", "Rp 5.000.000 / malam", "img/president.jpg", "col-md-6"]
];

foreach ($kamar as $data) {
?>
    <div class="<?= $data[3]; ?>">
        <div class="card room-card shadow">
            <img src="<?= $data[2]; ?>">
            <div class="card-body text-center">
                <h5><?= $data[0]; ?></h5>
                <p><?= $data[1]; ?></p>
                <a href="tambah_tamu.php?tipe_kamar=<?= urlencode($data[0]); ?>" class="btn btn-outline-primary">Pesan</a>
            </div>
        </div>
    </div>
<?php } ?>
</div>
</div>
</section>

<section id="booking" class="bg-light text-center">
<div class="container">
    <h2>Reservasi</h2>
    <p>Silakan pesan kamar sekarang</p>
    <a href="tambah_tamu.php" class="btn btn-primary">Pesan Sekarang</a>
</div>
</section>
</main>

<section id="location" class="text-center">
<div class="container">
    <h2>Lokasi</h2>
    <p>Claro Hotel Makassar<br>Jl. A. P. Pettarani No.03, Makassar</p>
    <a href="https://www.google.com/maps?q=Claro+Hotel+Makassar" target="_blank" class="btn btn-success">📍 Lihat di Google Maps</a>
</div>
</section>

<footer><p>© 2026 Claro Makassar</p></footer>
</body>
</html>