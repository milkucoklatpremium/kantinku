<?php
include '../config/koneksi.php';
cek_login_user();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: checkout.php");
    exit;
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    set_flash('error', 'Keranjang belanja masih kosong.');
    header("Location: index.php");
    exit;
}

$user_id      = (int)$_SESSION['user_id'];
$jadwal_ambil = mysqli_real_escape_string($conn, trim($_POST['jadwal_ambil']));
$metode_bayar = ($_POST['metode_bayar'] == 'QRIS') ? 'QRIS' : 'CampusPay';

// 1. Cek stok menu di database dan hitung total harga keseluruhan
$daftar_item = [];
$total_harga = 0;

foreach ($cart as $menu_id => $c_item) {
    $mid     = (int)$menu_id;
    $qty     = (int)$c_item['qty'];
    $catatan = mysqli_real_escape_string($conn, trim($c_item['catatan']));

    $q_menu = mysqli_query($conn, "SELECT * FROM menus WHERE id = '$mid' LIMIT 1");
    $menu   = mysqli_fetch_assoc($q_menu);

    if (!$menu || (int)$menu['stok_harian'] < $qty) {
        $nama_m = isset($menu['nama_menu']) ? $menu['nama_menu'] : 'Pilihan';
        set_flash('error', "Stok menu '$nama_m' tidak mencukupi.");
        header("Location: checkout.php");
        exit;
    }

    $subtotal = $menu['harga'] * $qty;
    $total_harga += $subtotal;

    $daftar_item[] = [
        'menu_id'      => $mid,
        'tenant_id'    => (int)$menu['tenant_id'],
        'jumlah'       => $qty,
        'harga_satuan' => $menu['harga'],
        'subtotal'     => $subtotal,
        'catatan'      => $catatan,
        'stok_lama'    => (int)$menu['stok_harian']
    ];
}

// 2. Jika metode bayar CampusPay, cek apakah saldo mencukupi lalu potong saldo
if ($metode_bayar == 'CampusPay') {
    $q_user = mysqli_query($conn, "SELECT saldo_campuspay FROM users WHERE id = '$user_id' LIMIT 1");
    $u_data = mysqli_fetch_assoc($q_user);

    if (!$u_data || (float)$u_data['saldo_campuspay'] < $total_harga) {
        set_flash('error', "Saldo CampusPay tidak mencukupi untuk total tagihan " . rupiah($total_harga) . ".");
        header("Location: checkout.php");
        exit;
    }

    // Kurangi saldo user di tabel users
    $sql_potong_saldo = "UPDATE users SET saldo_campuspay = saldo_campuspay - $total_harga WHERE id = '$user_id'";
    mysqli_query($conn, $sql_potong_saldo);
}

// 3. Simpan data transaksi utama ke tabel orders
$kode_tiket     = "KNT-" . date("Y") . "-" . rand(1000, 9999);
$status_bayar   = "paid";
$status_pesanan = "diterima";

$sql_order = "INSERT INTO orders (kode_tiket, user_id, jadwal_ambil, total_harga, metode_bayar, status_pembayaran, status_pesanan)
              VALUES ('$kode_tiket', '$user_id', '$jadwal_ambil', '$total_harga', '$metode_bayar', '$status_bayar', '$status_pesanan')";
$query_order = mysqli_query($conn, $sql_order);

if ($query_order) {
    $order_id = mysqli_insert_id($conn);

    // 4. Simpan rincian item ke tabel order_items dan kurangi stok_harian di tabel menus
    foreach ($daftar_item as $it) {
        $m_id   = $it['menu_id'];
        $t_id   = $it['tenant_id'];
        $jml    = $it['jumlah'];
        $harga  = $it['harga_satuan'];
        $sub    = $it['subtotal'];
        $cat    = $it['catatan'];

        $sql_detail = "INSERT INTO order_items (order_id, menu_id, tenant_id, jumlah, harga_satuan, subtotal, catatan)
                       VALUES ('$order_id', '$m_id', '$t_id', '$jml', '$harga', '$sub', '$cat')";
        mysqli_query($conn, $sql_detail);

        // Hitung sisa stok baru
        $sisa_stok = $it['stok_lama'] - $jml;
        $tersedia  = ($sisa_stok <= 0) ? 0 : 1;

        $sql_update_stok = "UPDATE menus SET stok_harian = '$sisa_stok', is_available = '$tersedia' WHERE id = '$m_id'";
        mysqli_query($conn, $sql_update_stok);
    }

    // Kosongkan keranjang belanja di session
    unset($_SESSION['cart']);

    set_flash('success', "Transaksi berhasil disimpan ke MySQL! Kode Tiket Antrean: $kode_tiket");
    header("Location: pesanan_user.php");
    exit;
} else {
    set_flash('error', "Gagal menyimpan pesanan: " . mysqli_error($conn));
    header("Location: checkout.php");
    exit;
}
?>