<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $cek_user = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama')";
        if (mysqli_query($conn, $query)) {
            $user_id = mysqli_insert_id($conn);
            mysqli_query($conn, "INSERT INTO settings (id_user, persen_tabungan, persen_darurat, persen_lifestyle) 
                                 VALUES ('$user_id', 40, 30, 30)");

            $success = "Akun berhasil dibuat! Mengalihkan...";
            header("refresh:2;url=login.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Finance Pro Blue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        :root {
            --primary-blue: #4361ee;
            --dark-blue: #3f37c9;
            --soft-blue: #f0f3ff;
            --text-main: #1e293b;
        }

        body { 
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            margin: 0;
        }

        .register-card {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        .card-body { padding: 40px; }

        .icon-box {
            width: 56px;
            height: 56px;
            background: var(--soft-blue);
            color: var(--primary-blue);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 20px;
        }

        .header-title { font-weight: 700; color: var(--text-main); font-size: 22px; }
        .header-sub { color: #64748b; font-size: 14px; margin-bottom: 30px; }

        .form-label {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            background-color: #f8fafc;
            transition: all 0.2s;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }

        .btn-primary {
            background: var(--primary-blue);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(67, 97, 238, 0.3);
        }

        .alert { border-radius: 12px; font-size: 13px; border: none; }

        .footer-link { font-size: 14px; color: #64748b; margin-top: 25px; }
        .footer-link a { color: var(--primary-blue); font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="card">
        <div class="card-body text-center">
            <div class="icon-box">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            
            <h3 class="header-title">Daftar Akun</h3>
            <p class="header-sub">Kelola finansialmu dengan aman bersama kami.</p>

            <?php if (isset($error)) : ?>
                <div class="alert alert-danger py-2">
                    <i class="bi bi-exclamation-circle me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success)) : ?>
                <div class="alert alert-success py-2">
                    <i class="bi bi-check-lg me-2"></i> <?= $success ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="text-start">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama asli kamu" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Pilih username" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="register" class="btn btn-primary w-100">
                    Konfirmasi Pendaftaran
                </button>
            </form>

            <div class="footer-link">
                Punya akun? <a href="login.php">Masuk kembali</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>