<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
$host = "localhost";
$user = "root";
$pass = "";
$db   = "keuangan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
	die("Koneksi ke database gagal: " . mysqli_connect_error());
}
function cek_login() {
	if (!isset($_SESSION['login'])) {
		header("Location: login.php");
		exit;
	}
}
// Fungsi bantu untuk ambil data setting user
function get_user_settings($id_user, $conn) {
	$query = "SELECT * FROM settings WHERE id_user = '$id_user'";
	$result = mysqli_query($conn, $query);
	return mysqli_fetch_assoc($result);
}
?>