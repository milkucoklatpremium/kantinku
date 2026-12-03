<?php
include __DIR__ . '/../config/koneksi.php';
cek_login_user();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = (int)$_SESSION['user_id'];
    $nominal = isset($_POST['nominal']) ? (int)$_POST['nominal'] : 0;

    // Daftar nominal top-up yang diizinkan
    $allowed = [25000, 50000, 100000, 200000];
    if (in_array($nominal, $allowed)) {
        // Tambah saldo_campuspay langsung ke tabel users di MySQL (PHP Procedural)
        $sql   = "UPDATE users SET saldo_campuspay = saldo_campuspay + $nominal WHERE id = '$user_id'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            set_flash('success', 'Top-Up saldo ' . rupiah($nominal) . ' berhasil disimpan ke database MySQL!');
        } else {
            set_flash('error', 'Gagal memproses top-up saldo: ' . mysqli_error($conn));
        }
    }
}

// Kembalikan ke halaman sebelumnya (index.php atau user/index.php)
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header("Location: $redirect");
exit;
?>