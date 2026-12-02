<?php
include 'config/koneksi.php';

unset($_SESSION['user_id'], $_SESSION['nama_lengkap'], $_SESSION['nomor_induk'], $_SESSION['role']);
set_flash('success', 'Anda telah keluar dari akun civitas.');
header("Location: index.php");
exit;
?>