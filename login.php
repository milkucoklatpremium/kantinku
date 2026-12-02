<?php
include 'config/koneksi.php';

// Jika sudah login, langsung arahkan ke dashboard pembeli
if (isset($_SESSION['user_id'])) {
    header("Location: user/index.php");
    exit;
}

// Ambil akun demo cepat dari tabel users menggunakan PHP Procedural
$q_demo = mysqli_query($conn, "SELECT * FROM users WHERE role IN ('mahasiswa', 'dosen') ORDER BY id ASC LIMIT 2");

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — KantinKu</title>
  <link rel="icon" type="image/png" href="assets/logo_unindra.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900">
 
  <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 bg-white rounded-3xl shadow-2xl overflow-hidden">
    <!-- Panel Informasi Kiri -->
    <div class="lg:col-span-5 bg-gradient-to-br from-blue-600 to-blue-900 text-white p-8 flex flex-col justify-between">
      <div>
        <a href="index.php" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-200 hover:text-white mb-6">
          <span>&larr; Kembali ke Katalog Menu</span>
        </a>

        <div class="flex items-center gap-3 mb-3">
          <img src="assets/logo_unindra.png" alt="Logo UNINDRA" class="w-12 h-12 object-contain bg-white rounded-2xl p-1.5 shadow"
               onerror="this.style.display='none';">
          <div>
            <h1 class="font-display text-3xl font-extrabold leading-tight">
              KantinKu
            </h1>
            <span class="text-xs text-blue-200 font-medium">Universitas Indraprasta PGRI</span>
          </div>
        </div>

        <p class="text-blue-100 text-sm leading-relaxed mb-6">
          Verifikasi identitas civitas kampus (NPM / NIDN / NIP) untuk mengakses saldo CampusPay, menyelesaikan pembayaran pesanan, dan memantau antrean dapur.
        </p>

        <div class="space-y-3 text-xs text-blue-100">
          <div class="bg-white/10 p-3.5 rounded-2xl">
            <p class="font-bold text-white">Multi-Tenant Food Court</p>
            <p class="text-blue-200 mt-0.5">Pesan dari berbagai stand dalam satu transaksi</p>
          </div>
          <div class="bg-white/10 p-3.5 rounded-2xl">
            <p class="font-bold text-white">Pre-Order & Slot Pengambilan</p>
            <p class="text-blue-200 mt-0.5">Jadwalkan ambil sesuai jam istirahat kuliah</p>
          </div>
        </div>
      </div>

      <div class="pt-6 mt-8 border-t border-white/15 text-xs text-blue-200 flex justify-between">
        <span>Sistem Informasi</span>
        <span class="font-semibold text-white">Kelompok 5</span>
      </div>
    </div>

    <!-- Panel Form Login Kanan -->
    <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
      <div class="mb-6">
        <h2 class="font-display text-2xl font-bold text-slate-900">Portal Login</h2>
        <p class="text-sm text-slate-500 mt-1">Pilih akun demo atau masukkan NPM / NIDN Anda.</p>
      </div>

      <?php if ($flash): ?>
        <div class="mb-5 p-3.5 rounded-2xl text-xs font-semibold <?= $flash['type'] == 'error' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
          <?= htmlspecialchars($flash['message']) ?>
        </div>
      <?php endif; ?>

      <!-- Akun Demo Cepat dari Database -->
      <?php if ($q_demo && mysqli_num_rows($q_demo) > 0): ?>
      <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Login Cepat Akun Database (Presentasi)</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <?php while ($du = mysqli_fetch_assoc($q_demo)): ?>
            <form action="proses_login.php" method="POST">
              <input type="hidden" name="nomor_induk" value="<?= htmlspecialchars($du['nomor_induk']) ?>">
              <input type="hidden" name="nama_lengkap" value="<?= htmlspecialchars($du['nama_lengkap']) ?>">
              <input type="hidden" name="role" value="<?= htmlspecialchars($du['role']) ?>">
              <button type="submit" class="w-full flex items-center gap-3 p-3 rounded-2xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/60 transition text-left">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0">
                  <?= strtoupper(substr($du['nama_lengkap'], 0, 2)) ?>
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-bold text-slate-800 truncate"><?= htmlspecialchars($du['nama_lengkap']) ?></p>
                  <p class="text-xs text-slate-500 truncate"><?= ucfirst($du['role']) ?> • <?= htmlspecialchars($du['nomor_induk']) ?></p>
                </div>
              </button>
            </form>
          <?php endwhile; ?>
        </div>
      </div>
      <?php endif; ?>

      <div class="relative flex py-2 items-center mb-5">
        <div class="flex-grow border-t border-slate-200"></div>
        <span class="flex-shrink mx-3 text-xs text-slate-400 font-medium">atau masuk / daftar NIM baru</span>
        <div class="flex-grow border-t border-slate-200"></div>
      </div>

      <form action="proses_login.php" method="POST" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Induk (NPM / NIDN / NIP)</label>
          <input type="text" name="nomor_induk" required placeholder="Contoh: 2024103045"
            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required placeholder="Nama lengkap Anda"
              class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Civitas</label>
            <select name="role" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="mahasiswa">Mahasiswa</option>
              <option value="dosen">Dosen</option>
              <option value="staf">Staf Kampus</option>
            </select>
          </div>
        </div>
        <button type="submit"
          class="w-full py-3.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-lg shadow-blue-600/25 transition">
          Masuk ke Kantin Digital &rarr;
        </button>
      </form>
    </div>
  </div>

</body>
</html>