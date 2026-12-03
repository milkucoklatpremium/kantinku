<?php
include '../config/koneksi.php';
cek_login_user();

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    set_flash('error', 'Keranjang belanja masih kosong.');
    header("Location: index.php");
    exit;
}

$user_id   = (int)$_SESSION['user_id'];
$q_user    = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id' LIMIT 1");
$user_data = mysqli_fetch_assoc($q_user);

$ids     = implode(',', array_map('intval', array_keys($cart)));
$q_menus = mysqli_query($conn, "SELECT m.*, t.nama_stand FROM menus m JOIN tenants t ON m.tenant_id = t.id WHERE m.id IN ($ids)");

$items       = [];
$total_harga = 0;

while ($row = mysqli_fetch_assoc($q_menus)) {
    $mid = (int)$row['id'];
    $qty = (int)$cart[$mid]['qty'];
    $sub = $row['harga'] * $qty;
    $total_harga += $sub;

    $row['qty']      = $qty;
    $row['catatan']  = isset($cart[$mid]['catatan']) ? $cart[$mid]['catatan'] : '';
    $row['subtotal'] = $sub;
    $items[]         = $row;
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KantinKu</title>
  <link rel="icon" type="image/png" href="../assets/logo_unindra.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

  <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-2">
      <a href="cart.php" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 text-xs font-bold shrink-0 transition">
        &larr; Kembali
      </a>
      <span class="font-display font-extrabold text-sm sm:text-base text-slate-900 truncate">Checkout & Pembayaran</span>
      <span class="text-xs text-slate-500 shrink-0"><?= htmlspecialchars($user_data['nomor_induk']) ?></span>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

    <?php if ($flash): ?>
      <div class="mb-6 p-4 rounded-2xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
        <?= htmlspecialchars($flash['message']) ?>
      </div>
    <?php endif; ?>

    <form action="proses_checkout.php" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <!-- Kolom Kiri: Pengaturan Pre-Order & Metode Pembayaran -->
      <div class="lg:col-span-7 space-y-6">
        <!-- 1. Jadwal Pengambilan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 space-y-4">
          <h2 class="font-display font-bold text-base text-slate-900">1. Pilih Jadwal Pengambilan (Pre-Order Slot)</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <?php
            $slots = [
              'Ambil Segera (10-15 mnt)'    => 'Estimasi siap dalam 10–15 menit',
              'Istirahat I • 10:00 WIB'     => 'Ambil tepat pukul 10:00 WIB',
              'Istirahat Siang • 12:00 WIB' => 'Ambil tepat pukul 12:00 WIB',
              'Istirahat Sore • 15:30 WIB'  => 'Ambil tepat pukul 15:30 WIB'
            ];
            $first = true;
            foreach ($slots as $val => $desc):
            ?>
              <label class="flex items-start gap-2.5 p-3.5 rounded-2xl border border-slate-200 hover:border-blue-500 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/50 cursor-pointer transition">
                <input type="radio" name="jadwal_ambil" value="<?= htmlspecialchars($val) ?>" <?= $first ? 'checked' : '' ?> class="mt-0.5 text-blue-600 shrink-0">
                <div class="min-w-0">
                  <p class="font-bold text-slate-900"><?= htmlspecialchars($val) ?></p>
                  <p class="text-[11px] text-slate-500 mt-0.5"><?= htmlspecialchars($desc) ?></p>
                </div>
              </label>
            <?php $first = false; endforeach; ?>
          </div>
        </div>

        <!-- 2. Metode Pembayaran -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 space-y-4">
          <h2 class="font-display font-bold text-base text-slate-900">2. Metode Pembayaran Non-Tunai</h2>
          <div class="space-y-3 text-xs">
            <label id="opt-campuspay" class="flex items-center justify-between gap-3 p-4 rounded-2xl border-2 border-emerald-500 bg-emerald-50/40 cursor-pointer transition">
              <div class="flex items-start sm:items-center gap-3 min-w-0">
                <input type="radio" name="metode_bayar" value="CampusPay" checked onchange="toggleQrisBox(false)" class="mt-0.5 sm:mt-0 shrink-0">
                <div class="min-w-0">
                  <p class="font-bold text-slate-900">CampusPay E-Wallet (Saldo Otomatis Terpotong)</p>
                  <p class="text-[11px] text-emerald-700 font-semibold mt-0.5">Saldo Anda saat ini: <?= rupiah($user_data['saldo_campuspay']) ?></p>
                </div>
              </div>
              <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-bold shrink-0">Instan</span>
            </label>

            <label id="opt-qris" class="flex items-center justify-between gap-3 p-4 rounded-2xl border border-slate-200 hover:border-blue-500 cursor-pointer transition">
              <div class="flex items-start sm:items-center gap-3 min-w-0">
                <input type="radio" name="metode_bayar" value="QRIS" onchange="toggleQrisBox(true)" class="mt-0.5 sm:mt-0 shrink-0">
                <div class="min-w-0">
                  <p class="font-bold text-slate-900">QRIS Terpadu Kampus</p>
                  <p class="text-[11px] text-slate-500 mt-0.5">Pembayaran via scan QRIS Mobile Banking / E-Wallet</p>
                </div>
              </div>
              <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold shrink-0">QRIS</span>
            </label>
          </div>

          <!-- Kotak Preview QRIS saat dipilih -->
          <div id="qris-preview-box" class="hidden p-4 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center space-y-2">
            <p class="text-xs font-bold text-slate-800">QRIS KantinKu Campus • NMID: ID202688910</p>
            <div class="w-32 h-32 mx-auto bg-white p-2 rounded-xl border border-slate-200 flex items-center justify-center">
              <svg class="w-full h-full text-slate-900" viewBox="0 0 100 100" fill="currentColor">
                <rect x="5" y="5" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                <rect x="11" y="11" width="13" height="13"/>
                <rect x="70" y="5" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                <rect x="76" y="11" width="13" height="13"/>
                <rect x="5" y="70" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                <rect x="11" y="76" width="13" height="13"/>
                <rect x="40" y="10" width="20" height="8"/><rect x="10" y="40" width="25" height="8"/>
                <rect x="42" y="42" width="16" height="16"/><rect x="65" y="40" width="25" height="8"/>
                <rect x="40" y="72" width="20" height="18"/><rect x="70" y="70" width="20" height="20"/>
              </svg>
            </div>
            <p class="text-[11px] text-slate-500">Klik tombol konfirmasi di samping setelah melakukan pembayaran QRIS.</p>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Rincian Pesanan -->
      <div class="lg:col-span-5">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 space-y-4 lg:sticky lg:top-20">
          <h3 class="font-display font-bold text-base text-slate-900">Rincian Item Pesanan</h3>
          <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto">
            <?php foreach ($items as $it): ?>
              <div class="py-2.5 text-xs flex justify-between items-start gap-2">
                <div class="min-w-0">
                  <p class="font-bold text-slate-800"><?= $it['qty'] ?>x <?= htmlspecialchars($it['nama_menu']) ?></p>
                  <p class="text-[11px] text-slate-400"><?= htmlspecialchars($it['nama_stand']) ?></p>
                  <?php if ($it['catatan'] != ''): ?>
                    <p class="text-[11px] text-amber-700 italic">Catatan: "<?= htmlspecialchars($it['catatan']) ?>"</p>
                  <?php endif; ?>
                </div>
                <span class="font-bold text-slate-800 shrink-0"><?= rupiah($it['subtotal']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="pt-3 border-t border-slate-200 flex justify-between items-center font-extrabold text-base text-slate-900">
            <span>Total Tagihan</span>
            <span class="text-blue-700"><?= rupiah($total_harga) ?></span>
          </div>

          <button type="submit"
            class="w-full py-3.5 px-5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-lg shadow-blue-600/25 transition">
            Bayar & Proses Pesanan ✓
          </button>
        </div>
      </div>
    </form>
  </main>

  <script>
    function toggleQrisBox(show) {
      var box = document.getElementById('qris-preview-box');
      var optCampus = document.getElementById('opt-campuspay');
      var optQris = document.getElementById('opt-qris');
      if (show) {
        box.classList.remove('hidden');
        optQris.classList.remove('border', 'border-slate-200');
        optQris.classList.add('border-2', 'border-blue-600', 'bg-blue-50/40');
        optCampus.classList.remove('border-2', 'border-emerald-500', 'bg-emerald-50/40');
        optCampus.classList.add('border', 'border-slate-200');
      } else {
        box.classList.add('hidden');
        optCampus.classList.remove('border', 'border-slate-200');
        optCampus.classList.add('border-2', 'border-emerald-500', 'bg-emerald-50/40');
        optQris.classList.remove('border-2', 'border-blue-600', 'bg-blue-50/40');
        optQris.classList.add('border', 'border-slate-200');
      }
    }
  </script>
</body>
</html>