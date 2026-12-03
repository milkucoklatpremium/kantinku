<?php
include '../config/koneksi.php';
cek_login_user();

$user_id  = (int)$_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$q_order = mysqli_query($conn, "SELECT o.*, u.nama_lengkap, u.nomor_induk
                                FROM orders o
                                JOIN users u ON o.user_id = u.id
                                WHERE o.id = '$order_id' AND o.user_id = '$user_id'
                                LIMIT 1");
$order = mysqli_fetch_assoc($q_order);

if (!$order) {
    set_flash('error', 'Data struk pesanan tidak ditemukan.');
    header("Location: pesanan_user.php");
    exit;
}

$q_items = mysqli_query($conn, "SELECT oi.*, m.nama_menu, t.nama_stand
                                FROM order_items oi
                                JOIN menus m ON oi.menu_id = m.id
                                JOIN tenants t ON oi.tenant_id = t.id
                                WHERE oi.order_id = '$order_id'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Struk Digital <?= htmlspecialchars($order['kode_tiket']) ?> — KantinKu</title>
  <link rel="icon" type="image/png" href="../assets/logo_unindra.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: white !important; }
    }
  </style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col items-center justify-center p-4">

  <div class="bg-white w-full max-w-md rounded-3xl shadow-xl p-6 sm:p-8 space-y-5 border border-slate-200">
    <div class="text-center border-b border-dashed border-slate-300 pb-4">
      <h1 class="font-extrabold text-xl text-slate-900 tracking-tight">KANTINKU CAMPUS</h1>
      <p class="text-xs text-slate-500">Smart Food Court Information System</p>
      <div class="mt-3 inline-block px-3 py-1 rounded-lg bg-slate-100 font-mono text-xs font-bold text-slate-900">
        <?= htmlspecialchars($order['kode_tiket']) ?>
      </div>
    </div>

    <div class="text-xs space-y-1.5 text-slate-600 border-b border-dashed border-slate-300 pb-4">
      <div class="flex justify-between"><span>Pembeli:</span><strong class="text-slate-900"><?= htmlspecialchars($order['nama_lengkap']) ?></strong></div>
      <div class="flex justify-between"><span>NIM/NIDN:</span><strong class="text-slate-900"><?= htmlspecialchars($order['nomor_induk']) ?></strong></div>
      <div class="flex justify-between"><span>Waktu Transaksi:</span><strong class="text-slate-900"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?> WIB</strong></div>
      <div class="flex justify-between"><span>Jadwal Ambil:</span><strong class="text-blue-700"><?= htmlspecialchars($order['jadwal_ambil']) ?></strong></div>
      <div class="flex justify-between"><span>Metode Bayar:</span><strong class="text-emerald-700"><?= htmlspecialchars($order['metode_bayar']) ?> (LUNAS)</strong></div>
    </div>

    <div class="space-y-2.5 text-xs border-b border-dashed border-slate-300 pb-4">
      <?php while ($it = mysqli_fetch_assoc($q_items)): ?>
        <div class="flex justify-between items-start gap-2">
          <div>
            <p class="font-bold text-slate-800"><?= (int)$it['jumlah'] ?>x <?= htmlspecialchars($it['nama_menu']) ?></p>
            <p class="text-[11px] text-slate-400"><?= htmlspecialchars($it['nama_stand']) ?><?= !empty($it['catatan']) ? ' • ' . htmlspecialchars($it['catatan']) : '' ?></p>
          </div>
          <span class="font-bold text-slate-800"><?= rupiah($it['subtotal']) ?></span>
        </div>
      <?php endwhile; ?>
    </div>

    <div class="flex justify-between items-center font-extrabold text-base text-slate-900">
      <span>TOTAL PEMBAYARAN</span>
      <span class="text-blue-700"><?= rupiah($order['total_harga']) ?></span>
    </div>

    <p class="text-[11px] text-center text-slate-400">
      Tunjukkan struk digital atau kode tiket ini saat mengambil pesanan di counter stand.
    </p>

    <div class="no-print pt-2 flex gap-2.5">
      <button onclick="window.print()" class="flex-1 py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">
        Cetak / Simpan PDF
      </button>
      <a href="pesanan_user.php" class="py-3 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
        Kembali
      </a>
    </div>
  </div>

</body>
</html>