<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beauty Touch</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'component/header.php'; ?>

  <div class="hero">
    <img src="img/background2.jpg" alt="Logo Beauty Touch" />
    <h1>Beauty Touch</h1>
  </div>

  <section id="about" class="description">
    <h2>Tentang Beauty Touch</h2>
    <p>Beauty Touch adalah salon kecantikan modern yang menghadirkan layanan profesional mulai dari perawatan wajah, rambut, hingga relaksasi tubuh. Kami percaya setiap sentuhan membawa keindahan dan kepercayaan diri.</p>
  </section>

  <section> 
    <h2>Galeri Kecantikan</h2>

    <div class="gallery">

      <div class="gallery-item">
        <img src="img/wajah.jpg" alt="Perawatan wajah" class="popup-trigger"
          data-title="Perawatan Wajah"
          data-text="Perawatan wajah untuk kulit sehat dan bercahaya ✨"
          data-img="img/wajah.jpg, img/wajah2.jpg, img/wajah3.jpg">
        <p>Perawatan wajah untuk kulit sehat dan bercahaya ✨</p>
      </div>

      <div class="gallery-item">
        <img src="img/rambut.jpg" alt="Perawatan rambut" class="popup-trigger"
          data-title="Perawatan Rambut"
          data-text="Perawatan rambut profesional untuk tampilan elegan 💇‍♀️"
          data-img="img/rambut.jpg, img/rambut2.jpg">
        <p>Perawatan rambut profesional untuk tampilan elegan 💇‍♀️</p>
      </div>

      <div class="gallery-item">
        <img src="img/manicure.jpg" alt="Manicure" class="popup-trigger"
          data-title="Manicure"
          data-text="Manicure & nail art dengan sentuhan keindahan 💅"
          data-img="img/manicure.jpg, img/manicure2.jpg">
        <p>Manicure & nail art dengan sentuhan keindahan 💅</p>
      </div>

      <div class="gallery-item">
        <img src="img/treatment.jpg" alt="Spa treatment" class="popup-trigger"
          data-title="Treatment Spa"
          data-text="Treatment spa menenangkan untuk relaksasi total 🧖‍♀️"
          data-img="img/treatment.jpg, img/treatment2.jpg">
        <p>Treatment spa menenangkan untuk relaksasi total 🧖‍♀️</p>
      </div>

    </div>
  </section>

  <!-- POPUP -->
  <div id="popup" class="popup">
    <div class="popup-box" id="popup-box">
      <span class="close-btn" id="close-btn">&times;</span>
      <h3 id="popup-title"></h3>
      <p id="popup-text"></p>
      <div id="popup-gallery" class="popup-gallery"></div>
    </div>
  </div>

  <section>
    <h2>Tentang </h2>
    <div class="features">

<div class="feature-box popup-trigger"
     data-title="Layanan Profesional"
     data-text="Kami menyediakan layanan yang dilakukan oleh tenaga ahli profesional ✨"
     data-img="img/wajah.jpg, img/rambut.jpg">
  ✨ Layanan Profesional
</div>

<div class="feature-box popup-trigger"
     data-title="Bahan Alami & Aman"
     data-text="1. Bahan Manicure: minyak zaitun, lemon, bawang putih, scrub gula-minyak. 
                 2. Bahan Treatment: kunyit, jahe, aloe vera, minyak kelapa, yoghurt, alpukat."
     data-img="img/manicure.jpg, img/treatment.jpg, img/kuku.jpg, img/treatments.jpg">
  🌿 Bahan Alami & Aman
</div>

<div class="feature-box popup-trigger"
     data-title="Ruangan Nyaman"
     data-text="Nikmati perawatan di ruangan yang nyaman dan menenangkan 💆‍♀️"
     data-img="img/tempatrambut.jpg, img/tempatwajah.jpg, img/tempattreatments.jpg, img/tempatmanicure.jpg">
  💆‍♀️ Ruangan Nyaman
</div>

<div class="feature-box popup-trigger"
     data-title="Hasil Terbukti"
     data-text="Hasil perawatan kami terbukti memuaskan pelanggan 💅"
     data-img="img/hasilwajah.jpg, img/hasilrambut.jpg, img/hasilmanicure.jpg">
  💅 Hasil Terbukti
</div>

    </div>
  </section>

  <section>
    <a href="login.php" class="btn">Masuk ke Sistem</a>
  </section>

  <script src="script.js"></script>

  <?php include 'component/footer.php'; ?>

</body>
</html>
