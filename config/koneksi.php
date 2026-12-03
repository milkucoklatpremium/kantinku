<?php
// Mengaktifkan session untuk menyimpan data login & keranjang belanja
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi koneksi database MySQL (PHP Procedural)
$host     = "localhost";
$username = "root";
$password = "";
$database = "kantinku";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Fungsi format angka ke mata uang Rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi menyimpan pesan notifikasi sementara (flash message)
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

// Fungsi menampilkan dan menghapus pesan notifikasi
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Fungsi mengecek apakah user sudah login
function cek_login_user() {
    if (!isset($_SESSION['user_id'])) {
        set_flash('error', 'Silakan login menggunakan identitas civitas terlebih dahulu.');
        header("Location: ../login.php");
        exit;
    }
}
?>