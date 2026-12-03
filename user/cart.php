<?php
include __DIR__ . '/../config/koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_data    = null;

if ($is_logged_in) {
    $uid       = (int)$_SESSION['user_id'];
    $q_user    = mysqli_query($conn, "SELECT * FROM users WHERE id = '$uid' LIMIT 1");
    $user_data = mysqli_fetch_assoc($q_user);
}

$cart        = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$items       = [];
$total_harga = 0;
$total_qty   = 0;

if (!empty($cart)) {
    $ids     = implode(',', array_map('intval', array_keys($cart)));
    $q_menus = mysqli_query($conn, "
        SELECT m.*, t.nama_stand 
        FROM menus m 
        JOIN tenants t ON m.tenant_id = t.id 
        WHERE m.id IN ($ids)
    ");

    while ($row = mysqli_fetch_assoc($q_menus)) {
        $mid = (int)$row['id'];
        $qty = (int)$cart[$mid]['qty'];
        $sub = (int)$row['harga'] * $qty;

        $row['qty']      = $qty;
        $row['catatan']  = $cart[$mid]['catatan'] ?? '';
        $row['subtotal'] = $sub;

        $items[]      = $row;
        $total_harga += $sub;
        $total_qty   += $qty;
    }
}

$kembali_url = $is_logged_in ? 'index.php' : '../index.php';
$flash       = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Keranjang — KantinKu</title>
  <link rel="icon" type="image/png" href="../assets/logo_unindra.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col <?= !empty($items) ? 'pb-28 lg:pb-10' : 'pb-10' ?>">

  <!-- Header dengan Tombol Kembali -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
    <div class="max-w-5xl mx-auto px-3.5 sm:px-6 py-3 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">

        <div class="flex items-center gap-2 min-w-0">
          <img src="../assets/logo_unindra.png" alt="Logo UNINDRA" class="hidden sm:block w-9 h-9 object-contain shrink-0"
               onerror="this.style.display='none';">
          <div class="min-w-0">
            <h1 class="font-display font-extrabold text-sm sm:text-base text-slate-900 truncate">Keranjang Pesanan</h1>
            <p class="text-[11px] text-slate-500 truncate">KantinKu • UNINDRA</p>
          </div>
        </div>
      </div>

      <a href="<?= $kembali_url ?>"
        class="px-3 sm:px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold shrink-0 transition">
        + Menu
      </a>
    </div>
  </header>

  <main class="flex-1 max-w-5xl w-full mx-auto px-3.5 sm:px-6 py-5 sm:py-6">
    <?php if ($flash): ?>
      <div class="mb-4 p-3.5 rounded-2xl text-xs font-semibold <?= $flash['type'] == 'error' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' ?>">
        <?= htmlspecialchars($flash['message']) ?>
      </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
      <!-- Tampilan Keranjang Kosong -->
      <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center shadow-xs">
        <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-display font-extrabold text-xl">
          0
        </div>
        <h2 class="font-display font-bold text-base sm:text-lg text-slate-900">Keranjang belanja masih kosong</h2>
        <p class="text-xs text-slate-500 mt-1 mb-6 max-w-sm mx-auto">
          Belum ada menu yang dipilih. Kembali ke katalog untuk memilih makanan atau minuman dari stand kantin.
        </p>
        <a href="<?= $kembali_url ?>"
          class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-lg shadow-blue-600/20 transition">
          <span>&larr; Kembali ke Katalog Menu</span>
        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
        <!-- Daftar Item Keranjang -->
        <div class="lg:col-span-2 space-y-3.5">
          <?php foreach ($items as $it): ?>
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-3.5">
              
              <!-- Baris Atas: Nama Stand & Tombol Hapus -->
              <div class="flex items-center justify-between gap-2">
                <span class="text-[10px] sm:text-[11px] font-bold px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 truncate">
                  <?= htmlspecialchars($it['nama_stand']) ?>
                </span>
                <a href="hapus_keranjang.php?id=<?= $it['id'] ?>"
                  class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold shrink-0 transition">
                  Hapus
                </a>
              </div>

              <!-- Baris Tengah: Nama Menu & Harga Satuan -->
              <div>
                <h3 class="font-display font-bold text-sm sm:text-base text-slate-900 leading-snug">
                  <?= htmlspecialchars($it['nama_menu']) ?>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                  <?= rupiah($it['harga']) ?> / porsi <span class="text-slate-400">• Sisa stok <?= (int)$it['stok_harian'] ?></span>
                </p>
              </div>

              <!-- Baris Bawah: Subtotal & Kontrol Jumlah (- qty +) -->
              <div class="flex items-center justify-between gap-3 pt-2 border-t border-slate-100">
                <div>
                  <span class="block text-[10px] text-slate-400">Subtotal</span>
                  <span class="font-display font-extrabold text-sm sm:text-base text-blue-700">
                    <?= rupiah($it['subtotal']) ?>
                  </span>
                </div>

                <div class="inline-flex items-center gap-2.5 bg-blue-50 border border-blue-200 rounded-xl p-1 shrink-0">
                  <a href="tambah_keranjang.php?id=<?= $it['id'] ?>&aksi=kurang"
                    class="w-8 h-8 rounded-lg bg-white hover:bg-slate-50 active:scale-95 text-blue-700 font-bold flex items-center justify-center shadow-xs">
                    -
                  </a>
                  <span class="text-xs sm:text-sm font-extrabold text-blue-950 min-w-[20px] text-center">
                    <?= $it['qty'] ?>
                  </span>
                  <a href="tambah_keranjang.php?id=<?= $it['id'] ?>&aksi=tambah"
                    class="w-8 h-8 rounded-lg bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold flex items-center justify-center shadow-xs">
                    +
                  </a>
                </div>
              </div>

              <!-- Form Catatan Khusus -->
              <form action="update_catatan.php" method="POST" class="flex items-center gap-2 pt-1">
                <input type="hidden" name="menu_id" value="<?= $it['id'] ?>">
                <input type="text" name="catatan" value="<?= htmlspecialchars($it['catatan']) ?>"
                  placeholder="Catatan (misal: pedas sedang, tanpa sayur)..."
                  class="flex-1 min-w-0 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                  class="px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 active:scale-95 text-white text-xs font-semibold shrink-0 transition">
                  Simpan
                </button>
              </form>

            </div>
          <?php endforeach; ?>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs h-fit space-y-4">
          <h3 class="font-display font-bold text-base text-slate-900">Ringkasan Pesanan</h3>

          <?php if ($is_logged_in && $user_data): ?>
            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-xs">
              <span class="font-semibold text-emerald-800">Saldo CampusPay</span>
              <span class="font-extrabold text-emerald-950"><?= rupiah($user_data['saldo_campuspay']) ?></span>
            </div>
          <?php endif; ?>

          <div class="space-y-2 text-xs border-b border-slate-100 pb-4">
            <div class="flex justify-between text-slate-500">
              <span>Total Porsi</span>
              <span class="font-bold text-slate-800"><?= $total_qty ?> item</span>
            </div>
            <div class="flex justify-between text-slate-500">
              <span>Biaya Layanan</span>
              <span class="font-bold text-emerald-600">Gratis</span>
            </div>
          </div>

          <div class="flex justify-between items-center">
            <span class="text-xs font-bold text-slate-600">Total Bayar</span>
            <span class="font-display font-extrabold text-xl text-blue-700"><?= rupiah($total_harga) ?></span>
          </div>

          <?php if ($is_logged_in): ?>
            <a href="checkout.php"
              class="block w-full py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-center text-xs font-bold shadow-lg shadow-blue-600/25 transition">
              Lanjut ke Pembayaran &rarr;
            </a>
          <?php else: ?>
            <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
              Silakan login menggunakan NPM / NIDN Anda untuk menyelesaikan pembayaran.
            </div>
            <a href="../login.php"
              class="block w-full py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-center text-xs font-bold shadow-lg transition">
              Login Civitas untuk Checkout &rarr;
            </a>
          <?php endif; ?>

          <a href="<?= $kembali_url ?>"
            class="block w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-center text-xs font-bold transition">
            &larr; Kembali Pilih Menu
          </a>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <!-- Sticky Bottom Bar Khusus HP & Tablet -->
  <?php if (!empty($items)): ?>
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-slate-200 px-4 py-3 shadow-lg">
      <div class="max-w-5xl mx-auto flex items-center justify-between gap-3">
        <div class="min-w-0">
          <p class="text-[11px] text-slate-500">Total (<?= $total_qty ?> item)</p>
          <p class="font-display font-extrabold text-base text-blue-700 truncate"><?= rupiah($total_harga) ?></p>
        </div>

        <?php if ($is_logged_in): ?>
          <a href="checkout.php"
            class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs font-bold shadow-md shrink-0 transition">
            Checkout &rarr;
          </a>
        <?php else: ?>
          <a href="../login.php"
            class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs font-bold shadow-md shrink-0 transition">
            Login & Checkout &rarr;
          </a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

</body>
</html>