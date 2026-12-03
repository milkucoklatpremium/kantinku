<?php
include '../config/koneksi.php';

$menu_id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aksi     = isset($_GET['aksi']) ? $_GET['aksi'] : 'tambah';
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';


$menu_id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aksi     = isset($_GET['aksi']) ? $_GET['aksi'] : 'tambah';
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

if ($menu_id <= 0) {
    header("Location: $redirect");
    exit;
}

// Ambil data menu dan cek sisa stok_harian dari tabel menus (PHP Procedural)
$query_menu = mysqli_query($conn, "SELECT * FROM menus WHERE id = '$menu_id' LIMIT 1");
$menu       = mysqli_fetch_assoc($query_menu);

if (!$menu || (int)$menu['stok_harian'] <= 0 || (int)$menu['is_available'] == 0) {
    set_flash('error', 'Maaf, stok menu tersebut sedang habis.');
    header("Location: $redirect");
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$current_qty  = isset($_SESSION['cart'][$menu_id]['qty']) ? $_SESSION['cart'][$menu_id]['qty'] : 0;
$current_note = isset($_SESSION['cart'][$menu_id]['catatan']) ? $_SESSION['cart'][$menu_id]['catatan'] : '';

if ($aksi == 'kurang') {
    if ($current_qty - 1 <= 0) {
        unset($_SESSION['cart'][$menu_id]);
        set_flash('success', $menu['nama_menu'] . ' dihapus dari keranjang.');
    } else {
        $_SESSION['cart'][$menu_id]['qty'] = $current_qty - 1;
    }
} else {
    if ($current_qty + 1 > (int)$menu['stok_harian']) {
        set_flash('error', 'Jumlah melebihi sisa stok harian (' . $menu['stok_harian'] . ' porsi).');
    } else {
        $_SESSION['cart'][$menu_id] = [
            'qty'     => $current_qty + 1,
            'catatan' => $current_note
        ];
        set_flash('success', $menu['nama_menu'] . ' ditambahkan ke keranjang.');
    }
}

header("Location: $redirect");
exit;
?>