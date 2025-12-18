<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

include "db_connect.php"; // koneksi database
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Produk · Beauty Touch</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<header class="lux-header">
  <div style="display:flex;align-items:center;gap:12px">
    <img src="img/background2.jpg" alt="logo" style="width:40px;height:40px;border-radius:8px;object-fit:cover">
    <h1 style="margin:0;font-size:18px">Beauty Touch</h1>
  </div>
  <nav>
    <a href="pages/home_user.php" style="color:#fff">Beranda</a>
    <a href="produk.php" style="color:#fff">Produk</a>
    <a href="profil_user.php" style="color:#fff">Profil</a>
    <a href="logout.php" class="logout-btn">Logout</a>
  </nav>
</header>

<main style="padding:40px 10%;">
  <h2 style="color:#1F3D2B;text-align:center">Produk Kami</h2>

  <div class="produk-grid">

    <?php
      $query = "SELECT * FROM produk ORDER BY id DESC";
      $hasil = $conn->query($query);

      if ($hasil->num_rows > 0) {
        while ($p = $hasil->fetch_assoc()) {

          $nama   = $p['nama_produk'] ?? 'Nama tidak ada';
          $harga  = $p['harga'] ?? 0;
          $gambar = $p['gambar'] ?? 'default.jpg';

          echo "
          <div class='produk-card'>
              <img src='img/$gambar' alt='$nama'>
              <h3>$nama</h3>
              <p>Rp " . number_format($harga, 0, ',', '.') . "</p>

              <button 
                class='btn-beli'
                data-nama='$nama'
                data-harga='$harga'
              >
                Beli / Booking
              </button>
          </div>";
        }
      } else {
        echo "<p style='text-align:center;width:100%;'>Belum ada produk</p>";
      }
    ?>

  </div>
</main>

<?php include 'component/footer.php'; ?>

<!-- ===========================
        POPUP / MODAL BELI
============================= -->
<div id="modalBeli" class="modal">
  <div class="modal-content">
      <span class="close">&times;</span>

      <h3 id="modalNama"></h3>

      <label>Jumlah:</label>
      <input type="number" id="modalQty" value="1" min="1">

      <button id="btnKirimWA" class="btn-wa">Kirim ke WhatsApp</button>
  </div>
</div>


<script>
// —————————————————————
// DATA POPUP
// —————————————————————
const modal = document.getElementById("modalBeli");
const closeBtn = document.querySelector(".close");
const modalNama = document.getElementById("modalNama");
const modalQty = document.getElementById("modalQty");
const btnWA = document.getElementById("btnKirimWA");

let produkDipilih = "";

// Event tombol beli
document.querySelectorAll(".btn-beli").forEach(btn => {
    btn.addEventListener("click", () => {
        produkDipilih = btn.dataset.nama;

        modalNama.innerText = produkDipilih;
        modalQty.value = 1;

        modal.style.display = "flex";
    });
});

// Tutup modal
closeBtn.onclick = () => modal.style.display = "none";
window.onclick = e => { if (e.target == modal) modal.style.display = "none"; }

// WhatsApp redirect
btnWA.addEventListener("click", () => {
    const qty = modalQty.value;
    const nomorWA = "6285280513096"; // ← GANTI NOMORMU

    const pesan = 
`Halo Beauty Touch,
Saya ingin memesan:

Produk: ${produkDipilih}
Jumlah: ${qty}

Terima kasih 🙏`;

    const url = "https://wa.me/" + nomorWA + "?text=" + encodeURIComponent(pesan);
    window.open(url, "_blank");
});
</script>

</body>
</html>
