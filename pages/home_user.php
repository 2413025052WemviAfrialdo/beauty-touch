<?php
session_start();
if (empty($_SESSION['username']) || $_SESSION['role'] != 'user'){
  header("Location:  /beautytouch/login.php");
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Beauty Touch · Beranda</title>
  <link rel="stylesheet" href="../style.css">
  <script src="../script.js"></script>

</head>
<body>

  <!-- TOP BAR / NAV -->
  <header class="lux-header">
    <div style="display:flex;align-items:center;gap:12px">
      <img src="../img/background2.jpg" alt="logo" style="width:48px;height:48px;border-radius:8px;object-fit:cover">
      <h1 style="margin:0;font-size:20px">Beauty Touch</h1>
    </div>

    <nav style="display:flex;align-items:center;gap:14px">
      <a href="home_user.php" style="color:#fff;text-decoration:none">Beranda</a>
      <a href="../produk.php" style="color:#fff;text-decoration:none">Produk</a>
      <a href="../profil_user.php" style="color:#fff;text-decoration:none">Profil</a>

      <!-- icons -->
      <a href="../login.php" title="Sign In" style="color:#fff;text-decoration:none">🔐</a>
      <a href="../menu.php" title="Menu" style="color:#fff;text-decoration:none">＋</a>
      <a href="../logout.php" class="logout-btn" style="margin-left:8px">Logout</a>
    </nav>
  </header>

  <!-- SEARCH BAR -->
<section class="search-section">
  <input 
    type="text" 
    id="searchInput" 
    placeholder="Cari layanan favoritmu..." 
    onkeyup="searchProduct()"
  >
  <button>🔍</button>
</section>


  <!-- HERO -->
<section class="hero-modern">
  <div class="hero-box">
    <h2>Promo Hari Ini ✨</h2>
    <p>Diskon spesial untuk perawatan premium favoritmu</p>
    <a href="../produk.php" class="gold-btn">Booking Sekarang</a>
  </div>

  <div class="hero-box outline">
    <h2>Member Area 💎</h2>
    <p>Hai, <?= $username ?> 💖 siap tampil flawless hari ini?</p>
    <a href="../profil_user.php" class="gold-btn-outline">Profil Saya</a>
  </div>
</section>


  <!-- QUICK MENU STYLE APP -->
<section class="app-menu">
  <div class="menu-grid">

    <a href="../produk.php" class="menu-card">
      <span>💆‍♀️</span>
      <p>Facial</p>
    </a>

    <a href="../produk.php" class="menu-card">
      <span>💇‍♀️</span>
      <p>Hair Spa</p>
    </a>

    <a href="../produk.php" class="menu-card">
      <span>💅</span>
      <p>Manicure</p>
    </a>

    <a href="#" class="menu-card">
      <span>📅</span>
      <p>Booking</p>
    </a>

    <a href="../cart.php" class="menu-card">
      <span>🛍️</span>
      <p>Keranjang</p>
    </a>

    <a href="#" class="menu-card">
      <span>🔥</span>
      <p>Promo</p>
    </a>

  </div>
</section>


  <!-- LAYANAN / SERVICES -->
  <section id="services">
    <h2 style="color:#1F3D2B">Layanan Unggulan</h2>
    <div class="modern-grid" style="padding:20px 10%; gap:18px">
      <div class="product-card">
        <img src="../img/wajah.jpg" alt="Facial">
        <h3>Facial Glow</h3>
        <p>Kulit cerah, lembap, dan glowing.</p>
      </div>

      <div class="product-card">
        <img src="../img/rambut.jpg" alt="Hair Spa">
        <h3>Hair Spa</h3>
        <p>Rambut sehat, halus, wangi tahan lama.</p>
      </div>

      <div class="product-card">
        <img src="../img/manicure.jpg" alt="Manicure">
        <h3>Manicure</h3>
        <p>Kuku rapi & dihias profesional.</p>
      </div>
    </div>
    <a href="../produk.php" class="btn" style="margin-bottom:40px">Lihat Semua Layanan</a>
  </section>

  <section class="kategori">
  <h2>Kategori Populer</h2>
  <div class="kategori-grid">

    <div class="kategori-item">💆 Facial</div>
    <div class="kategori-item">💇 Hair</div>
    <div class="kategori-item">💅 Nail Art</div>
    <div class="kategori-item">🌸 Body Care</div>

  </div>
</section>


  <?php include '../component/footer.php'; ?>

</body>
</html>
