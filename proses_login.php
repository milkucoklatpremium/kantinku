<?php
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit;
}

// Ambil input form dan amankan dengan mysqli_real_escape_string
$nomor_induk  = mysqli_real_escape_string($conn, trim($_POST['nomor_induk']));
$nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
$role         = mysqli_real_escape_string($conn, trim($_POST['role']));

if ($nomor_induk == '' || $nama_lengkap == '') {
    set_flash('error', 'Nomor Induk dan Nama Lengkap wajib diisi.');
    header("Location: login.php");
    exit;
}

// Cek apakah nomor induk sudah terdaftar di tabel users
$query_cek = mysqli_query($conn, "SELECT * FROM users WHERE nomor_induk = '$nomor_induk' LIMIT 1");

if (mysqli_num_rows($query_cek) > 0) {
    // Jika sudah ada, langsung ambil datanya dan simpan ke session
    $user = mysqli_fetch_assoc($query_cek);
    $_SESSION['user_id']      = $user['id'];
    $_SESSION['nomor_induk']  = $user['nomor_induk'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['role']         = $user['role'];

    set_flash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
    header("Location: user/index.php");
    exit;
} else {
    // Jika NIM baru (misal teman ikut mencoba saat presentasi), daftarkan otomatis ke database
    $daftar_role = ['mahasiswa', 'dosen', 'staf'];
    if (!in_array($role, $daftar_role)) {
        $role = 'mahasiswa';
    }

    $saldo_awal = 150000;
    $sql_insert = "INSERT INTO users (nomor_induk, nama_lengkap, role, saldo_campuspay)
                   VALUES ('$nomor_induk', '$nama_lengkap', '$role', '$saldo_awal')";
    $query_insert = mysqli_query($conn, $sql_insert);

    if ($query_insert) {
        $_SESSION['user_id']      = mysqli_insert_id($conn);
        $_SESSION['nomor_induk']  = $nomor_induk;
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $_SESSION['role']         = $role;

        set_flash('success', 'Akun civitas baru terdaftar di MySQL! Selamat datang, ' . $nama_lengkap . '.');
        header("Location: user/index.php");
        exit;
    } else {
        set_flash('error', 'Gagal memproses login: ' . mysqli_error($conn));
        header("Location: login.php");
        exit;
    }
}
?>