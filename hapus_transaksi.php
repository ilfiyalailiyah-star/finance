<?php
include 'config.php';
cek_login();

$id = $_GET['id'];
$id_user = $_SESSION['user_id'];

// Security check: jangan sampai user menghapus transaksi user lain via URL
$query = "DELETE FROM transaksi WHERE id_transaksi = '$id' AND id_user = '$id_user'";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Gagal menghapus data.";
}
?>