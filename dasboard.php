<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Beauty Touch</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- 🔹 Navbar / Header -->
  <header class="navbar-dashboard">
    <div class="nav-left">
      <img src="img.jpg" alt="Logo" class="nav-logo">
      <h2>Beauty Touch</h2>
    </div>
    <div class="nav-right">
      <span class="user-info">
        <img src="profil.jpg" alt="User Profile" class="profile-img">
        <p>Hai, <?php echo $_SESSION['username']; ?>!</p>
      </span>
      <a href="logout.php" class="btn logout">Logout</a>
    </div>
  </header>

  <!-- 🔹 Isi Dashboard -->
  <section class="dashboard-content">
    <h2>Selamat Datang di Beauty Touch!</h2>
    <p>Temukan layanan kecantikan terbaik untuk kamu ✨</p>

    <div class="menu-grid">
      <a href="produk.php" class="menu-card">💄 Produk & Layanan</a>
      <a href="tentangkami.php" class="menu-card">📖 Tentang Kami</a>
      <a href="kontak.php" class="menu-card">📞 Kontak</a>
    </div>
  </section>

</body>
</html>
