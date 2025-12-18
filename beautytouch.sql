-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2025 pada 18.59
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `beautytouch`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `kategori`, `deskripsi`, `gambar`) VALUES
(1, 'Facial Glow Radiance', 120000, 'Wajah', 'Facial ringan untuk mencerahkan dan meratakan warna kulit.', 'facial1.jpg'),
(2, 'Deep Cleansing Facial', 150000, 'Wajah', 'Membersihkan pori-pori, mengangkat komedo, dan menghaluskan kulit.', 'facial2.jpg'),
(3, 'Hydration Boost Facial', 170000, 'Wajah', 'Perawatan wajah untuk kulit kering agar lebih lembap dan glowing.', 'facial3.jpg'),
(4, 'Anti-Acne Facial', 160000, 'Wajah', 'Perawatan khusus jerawat untuk mengurangi minyak dan meredakan breakout.', 'facial4.jpg'),
(5, 'Anti-Aging Facial Premium', 225000, 'Wajah', 'Mengurangi garis halus dan menjaga elastisitas kulit.', 'facial5.jpg'),
(6, 'Hair Spa Aloe Vera', 130000, 'Rambut', 'Hair spa dengan aloe vera untuk rambut rusak dan rontok.', 'hair1.jpg'),
(7, 'Keratin Smooth Treatment', 200000, 'Rambut', 'Melembutkan rambut dan mengurangi frizz hingga 70%.', 'hair2.jpg'),
(8, 'Hair Coloring Basic', 250000, 'Rambut', 'Pewarnaan rambut standar dengan hasil natural.', 'hair3.jpg'),
(9, 'Balayage Premium', 450000, 'Rambut', 'Teknik pewarnaan highlight lembut dan modern.', 'hair4.jpg'),
(10, 'Creambath Ginseng', 110000, 'Rambut', 'Menutrisi akar rambut dan menambah kesegaran kulit kepala.', 'hair5.jpg'),
(11, 'Manicure Standard', 60000, 'Kuku', 'Pembersihan, pemotongan kuku, dan perawatan kutikula.', 'nails1.jpg'),
(12, 'Pedicure Standard', 70000, 'Kuku', 'Perawatan kuku kaki lengkap untuk kebersihan maksimal.', 'nails2.jpg'),
(13, 'Nail Art Simple', 90000, 'Kuku', 'Motif nail art sederhana minimalis.', 'nails3.jpg'),
(14, 'Nail Art Premium', 150000, 'Kuku', 'Motif nail art detail dan glam.', 'nails4.jpg'),
(15, 'Gel Polish Manicure', 130000, 'Kuku', 'Kuteks gel tahan lama hingga 3 minggu.', 'nails5.jpg'),
(16, 'Body Scrub Coffee', 140000, 'Body Spa', 'Scrub kopi untuk mengangkat sel kulit mati & bikin glowing.', 'spa1.jpg'),
(17, 'Body Whitening Milk Scrub', 160000, 'Body Spa', 'Mencerahkan kulit dan menutrisi dari dalam.', 'spa2.jpg'),
(18, 'Aromatherapy Massage', 180000, 'Body Spa', 'Pijat relaksasi dengan essential oil premium.', 'spa3.jpg'),
(19, 'Hot Stone Massage', 250000, 'Body Spa', 'Mengurangi pegal maksimal dengan batu panas.', 'spa4.jpg'),
(20, 'Relaxing Body Spa Premium', 300000, 'Body Spa', 'Full body spa + masker tubuh + pijat aromatherapy.', 'spa5.jpg'),
(21, 'Haircut Woman Basic', 50000, 'Hair Styling', 'Potong rambut wanita gaya basic dan rapi.', 'style1.jpg'),
(22, 'Haircut Woman Premium', 100000, 'Hair Styling', 'Model potong rambut modern sesuai request.', 'style2.jpg'),
(23, 'Blow Dry Natural', 40000, 'Hair Styling', 'Blow dry natural untuk tampilan sehari-hari.', 'style3.jpg'),
(24, 'Blow Dry Volume', 60000, 'Hair Styling', 'Tampilan bervolume untuk acara spesial.', 'style4.jpg'),
(25, 'Curly Hair Styling', 90000, 'Hair Styling', 'Styling curly estetis yang tahan lama.', 'style5.jpg'),
(26, 'Paket Glow Up Basic', 250000, 'Paket Treatment', 'Facial + Hair Spa + Manicure Basic.', 'package1.jpg'),
(27, 'Paket Glow Up Premium', 450000, 'Paket Treatment', 'Facial Premium + Hair Spa + Body Scrub.', 'package2.jpg'),
(28, 'Paket Wedding Beauty', 800000, 'Paket Treatment', 'Perawatan lengkap untuk calon pengantin.', 'package3.jpg'),
(29, 'Paket Party Night', 350000, 'Paket Treatment', 'Hair styling + makeup simple + nail art.', 'package4.jpg'),
(30, 'Paket Self Care Day', 300000, 'Paket Treatment', 'Spa tubuh + facial + relaxing massage.', 'package5.jpg'),
(31, 'Serum Brightening', 85000, 'Produk Skincare', 'Serum pencerah kulit dengan vitamin C premium.', 'skincare1.jpg'),
(32, 'Moisturizer Hydrating', 95000, 'Produk Skincare', 'Krim pelembap untuk kulit kering dan normal.', 'skincare2.jpg'),
(33, 'Sunscreen SPF 50+', 75000, 'Produk Skincare', 'Perlindungan maksimal untuk aktivitas harian.', 'skincare3.jpg'),
(34, 'Facial Wash Gentle', 45000, 'Produk Skincare', 'Sabun wajah lembut untuk semua jenis kulit.', 'skincare4.jpg'),
(35, 'Night Cream Anti Aging', 110000, 'Produk Skincare', 'Krim malam untuk kulit dewasa.', 'skincare5.jpg'),
(36, 'Hair Serum Vitamin E', 70000, 'Produk Rambut', 'Serum rambut untuk kelembutan ekstra.', 'hairserum1.jpg'),
(37, 'Hair Mist Fresh', 55000, 'Produk Rambut', 'Hair mist wangi untuk kesegaran rambut.', 'hairserum2.jpg'),
(38, 'Shampoo Anti Dandruff', 65000, 'Produk Rambut', 'Mengatasi ketombe tanpa membuat rambut kering.', 'hairserum3.jpg'),
(39, 'Conditioner Repair', 75000, 'Produk Rambut', 'Memperbaiki rambut bercabang dan rusak.', 'hairserum4.jpg'),
(40, 'Hair Mask Coconut', 85000, 'Produk Rambut', 'Masker rambut dengan minyak kelapa murni.', 'hairserum5.jpg'),
(41, 'Aloe Vera Gel', 45000, 'Produk Tubuh', 'Gel multifungsi untuk kulit iritasi atau kering.', 'body1.jpg'),
(42, 'Body Lotion Milk Glow', 65000, 'Produk Tubuh', 'Lotion pencerah dengan tekstur ringan.', 'body2.jpg'),
(43, 'Hand Cream Soft Touch', 35000, 'Produk Tubuh', 'Melembutkan tangan dan menjaga kelembapan.', 'body3.jpg'),
(44, 'Foot Scrub Fresh Mint', 55000, 'Produk Tubuh', 'Scrub kaki untuk aroma segar dan kebersihan maksimal.', 'body4.jpg'),
(45, 'Aromatherapy Candle', 45000, 'Produk Tubuh', 'Lilin aroma terapi untuk relaksasi di rumah.', 'body5.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'wemvi', '2413025052', 'user'),
(2, 'wemvi', '$2y$10$jx8tow768ByTBrpBNQzTP.grDtNyl4W/SBDfHWel5COuoknOiSfpO', 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users_asli`
--

CREATE TABLE `users_asli` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users_asli`
--

INSERT INTO `users_asli` (`id`, `username`, `password`) VALUES
(1, 'aida', '12345');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users_asli`
--
ALTER TABLE `users_asli`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users_asli`
--
ALTER TABLE `users_asli`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
