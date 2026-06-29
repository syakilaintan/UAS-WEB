<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Claro Makassar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { height: 100vh; margin: 0; font-family: Arial, sans-serif; background: url('img/hotel.jpg') no-repeat center center/cover; }
        .overlay { position: fixed; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .login-card { position: relative; z-index: 2; background: white; padding: 30px; border-radius: 15px; width: 100%; max-width: 400px; }
        .login-container { height: 100vh; }
        .login-title { color: #384f72; font-weight: bold; }
    </style>
</head>

<body>
<div class="overlay"></div>

<div class="container d-flex justify-content-center align-items-center login-container">
    <div class="login-card shadow">
        <h3 class="text-center login-title mb-4">Login</h3>

        <?php if (isset($_GET['pesan'])) { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_GET['pesan']); ?></div>
        <?php } ?>

        <form action="proses_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Masuk</button>
            </div>
        </form>

        <p class="text-center mt-3">
            <a href="index.php">Kembali ke halaman utama</a>
        </p>
    </div>
</div>
</body>
</html>