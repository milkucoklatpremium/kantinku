<?php
include 'config/koneksi.php';

// Cek apakah pengguna sudah login atau masih sebagai pengunjung (guest)
$is_logged_in = isset($_SESSION['user_id']);
$user_data    = null;
$active_orders_count = 0;

if ($is_logged_in) {
    $user_id   = (int)$_SESSION['user_id'];
    $q_user    = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id' LIMIT 1");
    $user_data = mysqli_fetch_assoc($q_user);

    // Hitung jumlah pesanan yang masih aktif di database MySQL
    $q_active = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM orders WHERE user_id = '$user_id' AND status_pesanan != 'selesai' AND status_pesanan != 'dibatalkan'");
    $data_active = mysqli_fetch_assoc($q_active);
    $active_orders_count = (int)$data_active['jml'];
}

// Ambil daftar stand/tenant aktif dari MySQL
$q_tenants = mysqli_query($conn, "SELECT * FROM tenants WHERE status_buka = 1 ORDER BY id ASC");

// Ambil daftar kategori menu dari MySQL
$q_cat = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");

// Ambil parameter filter dari URL (GET)
$filter_tenant   = isset($_GET['tenant']) ? (int)$_GET['tenant'] : 0;
$filter_kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$cari            = isset($_GET['cari']) ? trim($_GET['cari']) : '';

// Susun kondisi WHERE query menu
$kondisi = "WHERE 1=1";
if ($filter_tenant > 0) {
    $kondisi .= " AND m.tenant_id = '$filter_tenant'";
}
if ($filter_kategori > 0) {
    $kondisi .= " AND m.category_id = '$filter_kategori'";
}
if ($cari != '') {
    $cari_aman = mysqli_real_escape_string($conn, $cari);
    $kondisi .= " AND (m.nama_menu LIKE '%$cari_aman%' OR m.deskripsi LIKE '%$cari_aman%' OR t.nama_stand LIKE '%$cari_aman%')";
}

$sql_menus = "SELECT m.*, t.nama_stand, t.kode_stand, c.nama_kategori
              FROM menus m
              JOIN tenants t ON m.tenant_id = t.id
              JOIN categories c ON m.category_id = c.id
              $kondisi
              ORDER BY m.tenant_id ASC, m.id ASC";
$q_menus = mysqli_query($conn, $sql_menus);
$jumlah_menu = mysqli_num_rows($q_menus);

// Pemetaan foto menu otomatis berdasarkan ID menu (mendukung fallback offline)
$foto_katalog = [
    1  => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=600&q=80',
    2  => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=600&q=80',
    3  => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=600&q=80',
    4  => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=600&q=80',
    5  => 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?auto=format&fit=crop&w=600&q=80',
    6  => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',
    7  => 'https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?auto=format&fit=crop&w=600&q=80',
    8  => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=600&q=80',
    9  => 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?auto=format&fit=crop&w=600&q=80',
    10 => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?auto=format&fit=crop&w=600&q=80'
];

// Hitung total item di keranjang session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_cart_qty = 0;
foreach ($cart as $item) {
    $total_cart_qty += $item['qty'];
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="theme-color" content="#1d4ed8" />
  <title>KantinKu UNINDRA</title>
  <link rel="icon" type="image/png" href="assets/logo_unindra.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col pb-24 md:pb-8">

  <!-- Navbar dengan Logo UNINDRA -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-2.5 sm:py-3 flex items-center justify-between gap-2">
      <!-- Brand Logo UNINDRA -->
      <a href="index.php" class="flex items-center gap-2.5 min-w-0">
        <img src="assets/logo_unindra.png" alt="Logo UNINDRA" class="w-9 h-9 sm:w-11 sm:h-11 object-contain shrink-0"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        <div style="display:none;" class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-blue-900 text-white font-bold text-[10px] items-center justify-center shadow shrink-0">
          UNINDRA
        </div>
        <div class="min-w-0">
          <div class="flex items-center gap-1.5">
            <span class="font-display font-extrabold text-base sm:text-lg text-slate-900 leading-tight">KantinKu</span>
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">UNINDRA</span>
          </div>
          <span class="text-[11px] text-slate-500 block truncate">Universitas Indraprasta PGRI</span>
        </div>
      </a>

      <!-- Menu Navigasi Tengah (Desktop) -->
      <nav class="hidden md:flex items-center bg-slate-100 p-1 rounded-2xl">
        <a href="index.php" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white text-blue-700 shadow-xs">Eksplor Menu</a>
        <a href="user/cart.php" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900">
          Keranjang (<?= $total_cart_qty ?>)
        </a>
        <?php if ($is_logged_in): ?>
          <a href="user/pesanan_user.php" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
            Pesanan Saya
            <?php if ($active_orders_count > 0): ?>
              <span class="px-1.5 py-0.5 text-[10px] font-bold bg-emerald-500 text-white rounded-full"><?= $active_orders_count ?></span>
            <?php endif; ?>
          </a>
        <?php endif; ?>
      </nav>

      <!-- Navigasi Kanan: Kondisi Belum Login vs Sudah Login -->
      <div class="flex items-center gap-2 shrink-0">
        <?php if ($is_logged_in && $user_data): ?>
          <!-- Saldo CampusPay -->
          <button onclick="document.getElementById('modal-topup').classList.remove('hidden')"
            class="flex items-center gap-1.5 bg-emerald-50 hover:bg-emerald-100 active:scale-95 border border-emerald-200 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl transition text-left">
            <div>
              <p class="text-[9px] sm:text-[10px] font-semibold text-emerald-700 leading-none">CampusPay <span class="font-extrabold">+</span></p>
              <p class="text-[11px] sm:text-xs font-extrabold text-emerald-950 mt-0.5"><?= rupiah($user_data['saldo_campuspay']) ?></p>
            </div>
          </button>

          <!-- Tombol Keranjang (Desktop) -->
          <a href="user/cart.php" class="hidden sm:flex px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold items-center gap-2">
            <span>Keranjang</span>
            <span class="px-1.5 py-0.5 text-[11px] font-bold bg-blue-500 rounded-full"><?= $total_cart_qty ?></span>
          </a>

          <!-- Info User & Logout (Desktop) -->
          <div class="hidden lg:block text-right pl-2 border-l border-slate-200">
            <p class="text-xs font-bold text-slate-800"><?= htmlspecialchars($user_data['nama_lengkap']) ?></p>
            <p class="text-[11px] text-slate-500"><?= htmlspecialchars($user_data['nomor_induk']) ?></p>
          </div>
          <a href="logout.php" class="hidden md:inline-block p-2.5 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition text-xs font-bold">
            Keluar
          </a>
        <?php else: ?>
          <!-- Tombol Keranjang Pengunjung (Desktop) -->
          <a href="user/cart.php" class="hidden sm:flex px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold items-center gap-2">
            <span>Keranjang</span>
            <span class="px-1.5 py-0.5 text-[11px] font-bold bg-blue-600 text-white rounded-full"><?= $total_cart_qty ?></span>
          </a>

          <!-- Tombol Login Civitas -->
          <a href="login.php"
            class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition flex items-center gap-1.5">
            <span>Login Civitas</span>
            <span>&rarr;</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-3.5 sm:px-6 lg:px-8 py-4 sm:py-6 space-y-5 sm:space-y-7">

    <?php if ($flash): ?>
      <div class="p-3.5 sm:p-4 rounded-2xl text-xs font-semibold <?= $flash['type'] == 'error' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' ?>">
        <?= htmlspecialchars($flash['message']) ?>
      </div>
    <?php endif; ?>

    <!-- Hero Banner & Form Pencarian -->
    <div class="bg-gradient-to-br from-blue-800 via-blue-700 to-indigo-700 rounded-2xl sm:rounded-3xl p-5 sm:p-8 text-white shadow-lg flex flex-col lg:flex-row lg:items-center justify-between gap-4 sm:gap-6">
      <div class="max-w-2xl">
        <span class="inline-block bg-white/15 px-3 py-1 rounded-full text-[10px] sm:text-xs font-semibold mb-2">
          Jam Operasional: 07.30 – 17.00 WIB • 4 Stand Aktif
        </span>
        <?php if ($is_logged_in && $user_data): ?>
          <h1 class="font-display text-xl sm:text-3xl font-extrabold leading-snug">
            Halo, <?= htmlspecialchars(explode(' ', $user_data['nama_lengkap'])[0]) ?>! Mau pesan apa hari ini?
          </h1>
          <p class="text-blue-100 text-xs sm:text-sm mt-1">Pilih menu dari berbagai stand kantin, atur catatan, dan tentukan jadwal pengambilan tanpa antre.</p>
        <?php else: ?>
          <h1 class="font-display text-xl sm:text-3xl font-extrabold leading-snug">
            Pesan Makanan Kantin Kampus Lebih Cepat Tanpa Antre
          </h1>
          <p class="text-blue-100 text-xs sm:text-sm mt-1">
            Jelajahi menu stand kantin secara real-time. <a href="login.php" class="underline font-bold text-emerald-300">Login Civitas</a> menggunakan NIM/NIDN untuk pembayaran & pelacakan pesanan.
          </p>
        <?php endif; ?>
      </div>

      <form action="index.php" method="GET" class="w-full lg:w-80 flex gap-2 shrink-0">
        <?php if ($filter_tenant > 0): ?><input type="hidden" name="tenant" value="<?= $filter_tenant ?>"><?php endif; ?>
        <?php if ($filter_kategori > 0): ?><input type="hidden" name="kategori" value="<?= $filter_kategori ?>"><?php endif; ?>
        <input type="text" name="cari" value="<?= htmlspecialchars($cari) ?>" placeholder="Cari nasi goreng, kopi..."
          class="flex-1 px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-white text-slate-800 text-xs sm:text-sm focus:outline-none shadow-xs" />
        <button type="submit" class="px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-slate-900 hover:bg-slate-800 active:scale-95 text-white text-xs font-bold transition">Cari</button>
      </form>
    </div>

    <!-- Filter Stand / Tenant: Geser Samping di HP, Grid 5 Kolom di Desktop -->
    <section>
      <div class="flex items-center justify-between mb-2.5 sm:mb-3">
        <h2 class="font-display text-base sm:text-lg font-bold text-slate-900">Stand Kantin Aktif</h2>
        <span class="sm:hidden text-[11px] text-slate-400 font-medium">Geser &rarr;</span>
      </div>
      <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-3 overflow-x-auto no-scrollbar pb-1">
        <a href="index.php"
          class="min-w-[145px] sm:min-w-0 shrink-0 p-3.5 sm:p-4 rounded-2xl border-2 transition <?= $filter_tenant == 0 ? 'border-blue-600 bg-blue-50/70' : 'border-slate-200 bg-white hover:border-blue-300' ?>">
          <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-slate-900 text-white">Semua</span>
          <p class="font-display font-bold text-xs sm:text-sm text-slate-900 mt-2">Semua Stand</p>
          <p class="text-[11px] text-slate-500">Seluruh menu kantin</p>
        </a>
        <?php while ($t = mysqli_fetch_assoc($q_tenants)): ?>
          <a href="index.php?tenant=<?= $t['id'] ?>"
            class="min-w-[165px] sm:min-w-0 shrink-0 p-3.5 sm:p-4 rounded-2xl border-2 transition <?= $filter_tenant == (int)$t['id'] ? 'border-blue-600 bg-blue-50/70' : 'border-slate-200 bg-white hover:border-blue-300' ?>">
            <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800"><?= htmlspecialchars($t['kode_stand']) ?></span>
            <p class="font-display font-bold text-xs sm:text-sm text-slate-900 mt-2 truncate"><?= htmlspecialchars($t['nama_stand']) ?></p>
            <p class="text-[11px] text-slate-500 truncate"><?= htmlspecialchars($t['spesialisasi']) ?></p>
          </a>
        <?php endwhile; ?>
      </div>
    </section>

    <!-- Filter Kategori & Grid Daftar Menu -->
    <section>
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-4 sm:mb-5">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
          <a href="index.php?tenant=<?= $filter_tenant ?>"
            class="shrink-0 px-3.5 sm:px-4 py-2 rounded-full text-xs font-semibold transition <?= $filter_kategori == 0 ? 'bg-slate-900 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' ?>">
            Semua Kategori
          </a>
          <?php while ($cat = mysqli_fetch_assoc($q_cat)): ?>
            <a href="index.php?tenant=<?= $filter_tenant ?>&kategori=<?= $cat['id'] ?>"
              class="shrink-0 px-3.5 sm:px-4 py-2 rounded-full text-xs font-semibold transition <?= $filter_kategori == (int)$cat['id'] ? 'bg-slate-900 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' ?>">
              <?= htmlspecialchars($cat['nama_kategori']) ?>
            </a>
          <?php endwhile; ?>
        </div>
        <p class="text-[11px] sm:text-xs font-semibold text-slate-500">Menampilkan <?= $jumlah_menu ?> menu dari database</p>
      </div>

      <!-- Grid Daftar Menu: 2 Kolom di HP, 3-4 Kolom di Laptop -->
      <?php if ($jumlah_menu == 0): ?>
        <div class="bg-white rounded-3xl border border-slate-200 p-10 text-center">
          <p class="font-bold text-slate-800">Menu tidak ditemukan</p>
          <a href="index.php" class="inline-block mt-3 text-xs font-bold text-blue-600 underline">Tampilkan Semua Menu</a>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-5">
          <?php while ($m = mysqli_fetch_assoc($q_menus)):
            $stok = (int)$m['stok_harian'];
            $habis = ($stok <= 0 || (int)$m['is_available'] == 0);
            $qty_di_cart = isset($cart[$m['id']]['qty']) ? $cart[$m['id']]['qty'] : 0;
            $img_url = isset($foto_katalog[$m['id']]) ? $foto_katalog[$m['id']] : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';
          ?>
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-xs hover:shadow-md transition <?= $habis ? 'opacity-75' : '' ?>">
              <div>
                <div class="relative h-32 sm:h-44 bg-slate-200 overflow-hidden">
                  <img src="<?= $img_url ?>" alt="<?= htmlspecialchars($m['nama_menu']) ?>"
                    onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22250%22><rect width=%22100%25%22 height=%22100%25%22 fill=%22%23e2e8f0%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23475569%22 font-family=%22sans-serif%22 font-size=%2216%22 font-weight=%22bold%22>Foto Menu KantinKu</text></svg>';"
                    class="w-full h-full object-cover hover:scale-105 transition duration-300" />
                  <span class="absolute top-2 left-2 sm:top-3 sm:left-3 text-[9px] sm:text-[10px] font-bold bg-white/95 text-slate-800 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full shadow max-w-[72%] truncate">
                    <?= htmlspecialchars($m['nama_stand']) ?>
                  </span>
                  <span class="absolute bottom-2 right-2 sm:top-3 sm:bottom-auto sm:right-3 text-[9px] sm:text-[10px] font-bold px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full shadow <?= $habis ? 'bg-rose-600 text-white' : ($stok <= 6 ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white') ?>">
                    <?= $habis ? 'Habis' : "Sisa $stok" ?>
                  </span>
                </div>

                <div class="p-3 sm:p-4">
                  <div class="flex items-center justify-between text-[10px] sm:text-[11px] text-slate-500 mb-1 gap-1">
                    <span class="font-semibold text-blue-600 truncate"><?= htmlspecialchars($m['nama_kategori']) ?></span>
                    <span class="shrink-0">~<?= (int)$m['estimasi_menit'] ?>m • ⭐<?= $m['rating'] ?></span>
                  </div>
                  <h3 class="font-display font-bold text-xs sm:text-base text-slate-900 leading-snug line-clamp-1 sm:line-clamp-2"><?= htmlspecialchars($m['nama_menu']) ?></h3>
                  <p class="hidden sm:block text-xs text-slate-500 mt-1.5 line-clamp-2"><?= htmlspecialchars($m['deskripsi']) ?></p>
                </div>
              </div>

              <div class="px-3 pb-3 pt-2.5 sm:px-4 sm:pb-4 sm:pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                  <p class="hidden sm:block text-[10px] text-slate-400">Harga</p>
                  <p class="font-display font-extrabold text-sm sm:text-base text-slate-900"><?= rupiah($m['harga']) ?></p>
                </div>

                <?php if ($habis): ?>
                  <button disabled class="w-full sm:w-auto px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl bg-slate-200 text-slate-500 text-[11px] sm:text-xs font-bold cursor-not-allowed text-center">
                    Habis
                  </button>
                <?php elseif ($qty_di_cart > 0): ?>
                  <div class="flex items-center justify-between sm:justify-start gap-2 bg-blue-50 border border-blue-200 rounded-xl p-1">
                    <a href="user/tambah_keranjang.php?id=<?= $m['id'] ?>&aksi=kurang" class="w-7 h-7 rounded-lg bg-white text-blue-700 font-bold flex items-center justify-center active:scale-95">-</a>
                    <span class="text-xs font-extrabold text-blue-950 px-1.5"><?= $qty_di_cart ?></span>
                    <a href="user/tambah_keranjang.php?id=<?= $m['id'] ?>&aksi=tambah" class="w-7 h-7 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center active:scale-95">+</a>
                  </div>
                <?php else: ?>
                  <a href="user/tambah_keranjang.php?id=<?= $m['id'] ?>&aksi=tambah"
                    class="w-full sm:w-auto text-center px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-[11px] sm:text-xs font-bold transition">
                    + Tambah
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <!-- Floating Cart Pill Khusus HP saat Keranjang Terisi -->
  <?php if ($total_cart_qty > 0): ?>
    <div class="md:hidden fixed bottom-16 inset-x-3.5 z-30">
      <a href="user/cart.php" class="flex items-center justify-between bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-xl border border-slate-700 active:scale-98 transition">
        <div class="flex items-center gap-2.5">
          <span class="px-2 py-0.5 rounded-lg bg-blue-500 text-white text-xs font-extrabold"><?= $total_cart_qty ?></span>
          <span class="text-xs font-bold">Lihat Keranjang</span>
        </div>
        <span class="text-xs font-bold text-emerald-400">Checkout &rarr;</span>
      </a>
    </div>
  <?php endif; ?>

  <!-- Mobile Bottom Navigation Bar -->
  <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 grid <?= $is_logged_in ? 'grid-cols-4' : 'grid-cols-3' ?> text-center py-2 shadow-lg">
    <a href="index.php" class="flex flex-col items-center justify-center text-blue-700 font-bold text-[11px]">
      <span>Eksplor</span>
    </a>
    <a href="user/cart.php" class="flex flex-col items-center justify-center text-slate-600 font-semibold text-[11px]">
      <span>Keranjang (<?= $total_cart_qty ?>)</span>
    </a>
    <?php if ($is_logged_in): ?>
      <a href="user/pesanan_user.php" class="flex flex-col items-center justify-center text-slate-600 font-semibold text-[11px]">
        <span>Pesanan<?= $active_orders_count > 0 ? " ($active_orders_count)" : '' ?></span>
      </a>
      <a href="logout.php" class="flex flex-col items-center justify-center text-rose-600 font-semibold text-[11px]">
        <span>Keluar</span>
      </a>
    <?php else: ?>
      <a href="login.php" class="flex flex-col items-center justify-center text-slate-600 font-semibold text-[11px]">
        <span>Login</span>
      </a>
    <?php endif; ?>
  </nav>

  <?php if ($is_logged_in): ?>
  <!-- Modal Top-Up Saldo CampusPay -->
  <div id="modal-topup" class="hidden fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 space-y-4 shadow-2xl">
      <div class="flex items-center justify-between">
        <h3 class="font-display font-bold text-lg text-slate-900">Top-Up Saldo CampusPay</h3>
        <button onclick="document.getElementById('modal-topup').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
      </div>
      <p class="text-xs text-slate-500">Pilih nominal penambahan saldo yang akan langsung disimpan ke tabel <code>users</code> di MySQL:</p>
      <form action="user/proses_topup.php" method="POST" class="grid grid-cols-2 gap-2.5">
        <button type="submit" name="nominal" value="25000" class="p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 font-bold text-sm">+ Rp 25.000</button>
        <button type="submit" name="nominal" value="50000" class="p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 font-bold text-sm">+ Rp 50.000</button>
        <button type="submit" name="nominal" value="100000" class="p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 font-bold text-sm">+ Rp 100.000</button>
        <button type="submit" name="nominal" value="200000" class="p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 font-bold text-sm">+ Rp 200.000</button>
      </form>
    </div>
  </div>
  <?php endif; ?>

</body>
</html>