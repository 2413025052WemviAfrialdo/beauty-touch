<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil · <?= $username ?></title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="lux-header">
    <div style="display:flex;align-items:center;gap:12px">
      <img src="img/background2.jpg" alt="logo" style="width:40px;height:40px;border-radius:8px;object-fit:cover">
      <h1 style="margin:0;font-size:18px">Beauty Touch</h1>
    </div>
    <nav>
      <a href="home_user.php" style="color:#fff">Beranda</a>
      <a href="produk.php" style="color:#fff">Produk</a>
      <a href="profil_user.php" style="color:#fff">Profil</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
  </header>

  <main style="padding:40px 10%; text-align:center">
    <h2>Halo, <?= $username ?></h2>
    <p>Ini halaman profil sederhana. Nantinya bisa ditambah edit data, riwayat booking, dsb.</p>

    <div style="max-width:420px;margin:20px auto;text-align:left">
      <label>Username</label>
      <input type="text" value="<?= $username ?>" style="width:100%;padding:10px;border-radius:8px;border:1px solid #ccc" readonly>
      <p style="margin-top:12px"></p>
    </div>
  </main>

  <footer style="text-align:center;padding:30px;background:#fff">
    © 2025 Beauty Touch
  </footer>
</body>
</html>
