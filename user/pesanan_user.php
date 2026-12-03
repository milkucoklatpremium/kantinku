<?php
include '../config/koneksi.php';
cek_login_user();

$user_id = (int)$_SESSION['user_id'];

// Ambil semua pesanan user dari tabel orders MySQL
$q_orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC, id DESC");

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pesanan Saya — KantinKu</title>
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
    <div class="max-w-5xl mx-auto px-4 sm:px-6 min-h-[3.75rem] py-2.5 flex items-center justify-between gap-2">
      <a href="index.php" class="text-xs font-bold text-blue-600 hover:underline shrink-0">
        <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 text-xs font-bold shrink-0 transition">&larr; 
          Kembali</span>
      </a>
      <span class="font-display font-extrabold text-xs sm:text-base text-slate-900 text-center leading-tight truncate">
        Pesanan Saya
      </span>
      <a href="../logout.php" class="hidden md:inline-block p-2.5 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition text-xs font-bold">Keluar</a>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 sm:px-6 py-5 sm:py-8 space-y-5 sm:space-y-6">

    <?php if ($flash): ?>
      <div class="p-3.5 sm:p-4 rounded-2xl text-xs font-semibold <?= $flash['type'] == 'error' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' ?>">
        <?= htmlspecialchars($flash['message']) ?>
      </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($q_orders) == 0): ?>
      <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center">
        <h2 class="font-display font-bold text-base sm:text-lg text-slate-900">Belum Ada Riwayat Pesanan</h2>
        <p class="text-xs text-slate-500 mt-1">Semua pesanan yang Anda buat akan tercatat otomatis di database MySQL.</p>
        <a href="index.php" class="inline-block mt-5 px-6 py-3 rounded-xl bg-blue-600 text-white text-xs font-bold">Mulai Pesan Sekarang</a>
      </div>
    <?php else: ?>
      <?php
      $status_map = [
        'diterima'     => ['step' => 1, 'next' => 'dimasak',      'btn' => 'Simulasi Dapur: Mulai Masak →'],
        'dimasak'      => ['step' => 2, 'next' => 'siap_diambil', 'btn' => 'Simulasi Dapur: Siap Diambil →'],
        'siap_diambil' => ['step' => 3, 'next' => 'selesai',      'btn' => 'Konfirmasi Pesanan Diterima ✓'],
        'selesai'      => ['step' => 4, 'next' => '',             'btn' => '']
      ];
      $steps_ui = [
        1 => ['label' => 'Lunas & Diterima', 'desc' => 'Pesanan masuk sistem'],
        2 => ['label' => 'Sedang Dimasak',   'desc' => 'Disiapkan stand'],
        3 => ['label' => 'Siap Diambil',     'desc' => 'Tunggu di counter'],
        4 => ['label' => 'Selesai',          'desc' => 'Pesanan diterima']
      ];
      ?>

      <div class="space-y-5 sm:space-y-6">
        <?php while ($ord = mysqli_fetch_assoc($q_orders)):
          $oid          = (int)$ord['id'];
          $st_key       = $ord['status_pesanan'];
          $info         = isset($status_map[$st_key]) ? $status_map[$st_key] : ['step' => 1, 'next' => '', 'btn' => ''];
          $current_step = $info['step'];
          $is_done      = ($st_key == 'selesai');

          // Query item detail untuk pesanan ini
          $q_items = mysqli_query($conn, "SELECT oi.*, m.nama_menu, t.nama_stand
                                          FROM order_items oi
                                          JOIN menus m ON oi.menu_id = m.id
                                          JOIN tenants t ON oi.tenant_id = t.id
                                          WHERE oi.order_id = '$oid'");
        ?>
          <div class="bg-white rounded-3xl border <?= $is_done ? 'border-slate-200' : 'border-blue-300 shadow-md' ?> overflow-hidden">
            <!-- Header Pesanan -->
            <div class="p-4 sm:p-6 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="font-mono font-extrabold text-sm text-slate-900"><?= htmlspecialchars($ord['kode_tiket']) ?></span>
                  <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full <?= $is_done ? 'bg-slate-200 text-slate-700' : 'bg-emerald-100 text-emerald-800' ?>">
                    <?= $is_done ? 'Selesai' : 'Aktif' ?>
                  </span>
                </div>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-1.5 leading-relaxed">
                  <span class="inline-block">Waktu Order: <?= date('d M Y, H:i', strtotime($ord['created_at'])) ?> WIB</span>
                  <span class="hidden sm:inline"> • </span>
                  <span class="block sm:inline">Jadwal Ambil: <strong class="text-blue-700"><?= htmlspecialchars($ord['jadwal_ambil']) ?></strong></span>
                </p>
              </div>

              <a href="cetak_struk.php?id=<?= $ord['id'] ?>"
                class="w-full sm:w-auto text-center px-4 py-2.5 sm:py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-100 text-slate-800 text-xs font-bold shrink-0">
                Cetak Struk Digital
              </a>
            </div>

            <!-- Progress Stepper -->
            <div class="p-4 sm:p-6 border-b border-slate-100">
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
                <?php foreach ($steps_ui as $num => $sui):
                  $passed = ($current_step >= $num);
                ?>
                  <div class="p-2.5 sm:p-3 rounded-2xl border <?= $passed ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200 opacity-60' ?>">
                    <div class="flex items-center gap-1.5 sm:gap-2">
                      <span class="w-5 h-5 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 <?= $passed ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-600' ?>">
                        <?= $passed ? '✓' : $num ?>
                      </span>
                      <span class="text-[11px] sm:text-xs font-bold text-slate-900 leading-tight"><?= $sui['label'] ?></span>
                    </div>
                    <p class="text-[10px] sm:text-[11px] text-slate-500 pl-6 sm:pl-7 mt-0.5 leading-snug"><?= $sui['desc'] ?></p>
                  </div>
                <?php endforeach; ?>
              </div>

              <?php if (!$is_done && $info['next'] != ''): ?>
                <form action="proses_status.php" method="POST" class="mt-4 pt-3 border-t border-dashed border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <p class="text-[11px] text-slate-500 leading-relaxed">
                    <strong class="text-blue-700">Simulasi Presentasi:</strong> Klik tombol di kanan untuk memperbarui <code>status_pesanan</code> di MySQL.
                  </p>
                  <input type="hidden" name="order_id" value="<?= $ord['id'] ?>">
                  <input type="hidden" name="next_status" value="<?= $info['next'] ?>">
                  <button type="submit" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-xl bg-slate-900 hover:bg-blue-600 text-white text-xs font-bold transition shrink-0">
                    <?= $info['btn'] ?>
                  </button>
                </form>
              <?php endif; ?>
            </div>

            <!-- Daftar Item dalam Pesanan -->
            <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
              <div class="space-y-2.5 flex-1 min-w-0">
                <?php while ($it = mysqli_fetch_assoc($q_items)): ?>
                  <div class="text-xs leading-relaxed">
                    <div class="flex flex-wrap items-center gap-1.5">
                      <span class="font-bold text-slate-900"><?= (int)$it['jumlah'] ?>x <?= htmlspecialchars($it['nama_menu']) ?></span>
                      <span class="text-[10px] font-semibold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">
                        <?= htmlspecialchars($it['nama_stand']) ?>
                      </span>
                    </div>
                    <?php if (!empty($it['catatan'])): ?>
                      <p class="text-[11px] text-amber-700 italic mt-0.5">Catatan: "<?= htmlspecialchars($it['catatan']) ?>"</p>
                    <?php endif; ?>
                  </div>
                <?php endwhile; ?>
              </div>

              <div class="pt-3 border-t border-slate-100 sm:pt-0 sm:border-t-0 flex items-center justify-between sm:block text-left sm:text-right shrink-0">
                <p class="text-[11px] text-slate-400">Metode: <?= htmlspecialchars($ord['metode_bayar']) ?> (Lunas)</p>
                <p class="font-display text-base sm:text-lg font-extrabold text-slate-900"><?= rupiah($ord['total_harga']) ?></p>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </main>

</body>
</html>