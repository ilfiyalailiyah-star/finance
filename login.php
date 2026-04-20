<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Logika pencocokan teks biasa sesuai permintaanmu
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $row['id_user'];
        $_SESSION['nama'] = $row['nama_lengkap'];
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Finance Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        :root {
            --primary-color: #4361ee;
            --primary-hover: #3a56d4;
            --bg-gradient: linear-gradient(135deg, #f6f8fb 0%, #e9edf5 100%);
        }

        body { 
            background: var(--bg-gradient);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            margin: 0;
            color: #2d3748;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .card-body {
            padding: 45px 35px;
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            background: var(--primary-color);
            color: white;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 24px;
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.25);
        }

        .header-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 8px;
        }

        .header-subtitle {
            font-size: 14px;
            color: #718096;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #4a5568;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 14px;
            padding: 14px 18px;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            background-color: #fff;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 600;
            font-size: 16px;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }

        .alert {
            border-radius: 12px;
            border: none;
            background-color: #fff5f5;
            color: #c53030;
            font-size: 13px;
            padding: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .footer-text {
            margin-top: 30px;
            font-size: 14px;
            color: #718096;
        }

        .footer-text a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card">
        <div class="card-body text-center">
            <div class="brand-icon">
                <i class="bi bi-intersect"></i>
            </div>
            
            <h3 class="header-title">Finance Pro</h3>
            <p class="header-subtitle">Silakan masuk untuk mengelola saldo Anda</p>
            
            <?php if (isset($error)) : ?>
                <div class="alert shadow-sm">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    Username atau password tidak sesuai.
                </div>
            <?php endif; ?>

            <form action="" method="post" class="text-start">
                <div class="mb-3">
                    <label class="form-label">USERNAME</label>
                    <input type="text" name="username" class="form-control" required placeholder="Username" autofocus>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">PASSWORD</label>
                    <input type="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                
                <button type="submit" name="login" class="btn btn-primary w-100">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="footer-text">
                Belum punya akun? <a href="register.php">Daftar Akun Baru</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>