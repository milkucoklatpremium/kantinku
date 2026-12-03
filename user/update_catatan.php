<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $menu_id = isset($_POST['menu_id']) ? (int)$_POST['menu_id'] : 0;
    $catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';

    if ($menu_id > 0 && isset($_SESSION['cart'][$menu_id])) {
        $_SESSION['cart'][$menu_id]['catatan'] = $catatan;
        set_flash('success', 'Catatan pesanan berhasil diperbarui.');
    }
}

header("Location: cart.php");
exit;
?>