<?php
// Memulai session agar bisa menghapusnya
session_start();

// Menghapus semua variabel session
$_SESSION = array();

// Jika ingin benar-benar menghapus session secara total termasuk cookie session di browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghancurkan session
session_destroy();

// Mengarahkan pengguna kembali ke halaman login
header("location: login.php");
exit;
?>