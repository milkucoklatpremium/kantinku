-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Des 2026 pada 17.09
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kantinku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`) VALUES
(4, 'Camilan'),
(1, 'Makanan Berat'),
(2, 'Mie & Kuah'),
(3, 'Minuman');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `nama_menu` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok_harian` int(11) NOT NULL DEFAULT 20,
  `estimasi_menit` int(11) NOT NULL DEFAULT 10,
  `rating` decimal(2,1) NOT NULL DEFAULT 4.8,
  `is_available` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `tenant_id`, `category_id`, `nama_menu`, `deskripsi`, `harga`, `stok_harian`, `estimasi_menit`, `rating`, `is_available`) VALUES
(1, 1, 1, 'Nasi Ayam Geprek Sambal Bawang', 'Ayam crispy geprek dengan sambal bawang segar, lalapan, dan nasi pulen.', '15000.00', 13, 10, '4.9', 1),
(2, 1, 1, 'Nasi Goreng Spesial Tom Yum', 'Nasi goreng bumbu tom yum khas dengan telur mata sapi dan kerupuk.', '18000.00', 9, 12, '4.8', 1),
(3, 1, 1, 'Nasi Telur Dadar Krispi Pontianak', 'Menu hemat favorit mahasiswa dengan siraman saus kecap manis gurih.', '12000.00', 20, 7, '4.7', 1),
(4, 2, 2, 'Mie Ayam Pangsit Jamur', 'Mie kenyal racikan sendiri dengan topping ayam jamur kecap dan pangsit goreng.', '14000.00', 11, 8, '4.9', 1),
(5, 2, 2, 'Bakso Urat Komplit Kuah Kaldu', 'Bakso urat sapi asli disajikan dengan bihun, sawi hijau, dan kuah kaldu hangat.', '16000.00', 6, 6, '4.8', 1),
(6, 3, 3, 'Es Kopi Susu Gula Aren', 'Espresso house blend dipadukan susu segar dan gula aren organik.', '12000.00', 24, 3, '4.9', 1),
(7, 3, 3, 'Es Jeruk Peras Murni', 'Perasan jeruk segar tanpa pemanis buatan, menyegarkan di sela kuliah.', '8000.00', 17, 3, '4.8', 1),
(8, 3, 3, 'Matcha Latte Ice', 'Pure Uji Matcha dengan susu creamy dan sedikit es batu.', '15000.00', 0, 4, '4.9', 0),
(9, 4, 4, 'Dimsum Ayam Udang (Isi 4)', 'Dimsum kukus hangat lengkap dengan saus chili oil spesial.', '13000.00', 15, 5, '4.8', 1),
(10, 4, 4, 'Roti Bakar Cokelat Keju', 'Roti bakar lembut dengan melimpahnya parutan keju dan meses cokelat.', '11000.00', 10, 6, '4.7', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `kode_tiket` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jadwal_ambil` varchar(60) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `metode_bayar` enum('CampusPay','QRIS') NOT NULL,
  `status_pembayaran` enum('pending','paid','expired') NOT NULL DEFAULT 'paid',
  `status_pesanan` enum('diterima','dimasak','siap_diambil','selesai','dibatalkan') NOT NULL DEFAULT 'diterima',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `kode_tiket`, `user_id`, `jadwal_ambil`, `total_harga`, `metode_bayar`, `status_pembayaran`, `status_pesanan`, `created_at`) VALUES
(1, 'KNT-2026-1001', 1, 'Istirahat Siang • 12:00 WIB', '27000.00', 'CampusPay', 'paid', 'selesai', '2026-12-02 13:57:48'),
(2, 'KNT-2026-9100', 1, 'Istirahat I • 10:00 WIB', '23000.00', 'CampusPay', 'paid', 'selesai', '2026-12-02 15:16:10'),
(3, 'KNT-2026-4136', 4, 'Ambil Segera (10-15 mnt)', '12000.00', 'CampusPay', 'paid', 'selesai', '2026-12-02 16:04:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_id`, `tenant_id`, `jumlah`, `harga_satuan`, `subtotal`, `catatan`) VALUES
(1, 1, 1, 1, 1, '15000.00', '15000.00', 'Pedas sedang, sambal dipisah'),
(2, 1, 6, 3, 1, '12000.00', '12000.00', 'Es batu normal'),
(3, 2, 1, 1, 1, '15000.00', '15000.00', ''),
(4, 2, 7, 3, 1, '8000.00', '8000.00', ''),
(5, 3, 6, 3, 1, '12000.00', '12000.00', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tenants`
--

CREATE TABLE `tenants` (
  `id` int(11) NOT NULL,
  `kode_stand` varchar(15) NOT NULL,
  `nama_stand` varchar(100) NOT NULL,
  `spesialisasi` varchar(100) NOT NULL,
  `persentase_bagi_hasil` decimal(5,2) NOT NULL DEFAULT 10.00,
  `status_buka` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tenants`
--

INSERT INTO `tenants` (`id`, `kode_stand`, `nama_stand`, `spesialisasi`, `persentase_bagi_hasil`, `status_buka`, `created_at`) VALUES
(1, 'ST-01', 'Warung Bu Siti', 'Nasi & Ayam Geprek', '10.00', 1, '2026-12-02 13:57:48'),
(2, 'ST-02', 'Mie & Bakso Mas Agung', 'Mie Ayam & Kuah', '10.00', 1, '2026-12-02 13:57:48'),
(3, 'ST-03', 'Kedai Kopi Kampus', 'Kopi & Es Segar', '12.00', 1, '2026-12-02 13:57:48'),
(4, 'ST-04', 'Dimsum & Snack Corner', 'Camilan & Gorengan', '10.00', 1, '2026-12-02 13:57:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nomor_induk` varchar(30) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('mahasiswa','dosen','staf','tenant','super_admin') NOT NULL DEFAULT 'mahasiswa',
  `saldo_campuspay` decimal(12,2) NOT NULL DEFAULT 150000.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nomor_induk`, `nama_lengkap`, `role`, `saldo_campuspay`, `created_at`) VALUES
(1, '202543501584', 'Ihsan Lutfi Rohman', 'mahasiswa', '152000.00', '2026-12-02 13:57:48'),
(2, '19880512201504', 'Dr. Budi Santoso, M.Kom.', 'dosen', '300000.00', '2026-12-02 13:57:48'),
(3, 'ADM-001', 'Pengelola Kantin Pusat', 'super_admin', '0.00', '2026-12-02 13:57:48'),
(4, '202543500205', 'Mohammad Tiar Alfiat', 'mahasiswa', '138000.00', '2026-12-02 16:02:50');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_menu_tenant` (`tenant_id`),
  ADD KEY `idx_menu_category` (`category_id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_kode_tiket` (`kode_tiket`),
  ADD KEY `idx_order_user` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_item_order` (`order_id`),
  ADD KEY `idx_item_menu` (`menu_id`),
  ADD KEY `idx_item_tenant` (`tenant_id`);

--
-- Indeks untuk tabel `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_kode_stand` (`kode_stand`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_nomor_induk` (`nomor_induk`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `fk_menu_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_menu_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_item_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_item_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
