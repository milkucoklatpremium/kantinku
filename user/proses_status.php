<?php
include '../config/koneksi.php';
cek_login_user();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id     = (int)$_SESSION['user_id'];
    $order_id    = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    $next_status = mysqli_real_escape_string($conn, trim($_POST['next_status']));

    $allowed = ['dimasak', 'siap_diambil', 'selesai'];
    if ($order_id > 0 && in_array($next_status, $allowed)) {
        $sql = "UPDATE orders SET status_pesanan = '$next_status' WHERE id = '$order_id' AND user_id = '$user_id'";
        mysqli_query($conn, $sql);

        set_flash('success', "Status pesanan di database MySQL diperbarui menjadi: " . strtoupper(str_replace('_', ' ', $next_status)));
    }
}

header("Location: pesanan_user.php");
exit;
?>