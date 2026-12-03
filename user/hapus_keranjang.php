<?php
include '../config/koneksi.php';

$menu_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($menu_id > 0 && isset($_SESSION['cart'][$menu_id])) {
    unset($_SESSION['cart'][$menu_id]);
    set_flash('success', 'Item berhasil dihapus dari keranjang.');
}

header("Location: cart.php");
exit;
?>