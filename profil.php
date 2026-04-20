<?php
include 'config.php';
cek_login();
$id_user = $_SESSION['user_id'];

// Ambil data user dari database
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query_user);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { background-color: #f4f7fa; font-family: 'Inter', sans-serif; font-size: 0.85rem; }
        .card-profile { border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .profile-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            height: 100px;
            border-radius: 16px 16px 0 0;
        }
        .profile-img {
            width: 80px;
            height: 80px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: -40px;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            font-size: 2rem;
            color: #4e73df;
        }
        .info-label { font-size: 0.75rem; color: #888; text-transform: uppercase; font-weight: 600; }
        .info-value { font-size: 0.9rem; font-weight: 600; color: #333; }
        .btn-logout { 
            background-color: #fff5f5; 
            color: #fa5252; 
            border: 1px solid #ffe3e3; 
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-logout:hover { background-color: #fa5252; color: white; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card card-profile mb-4">
                    <div class="profile-header"></div>

                    <div class="card-body text-center pt-0">
                        <div class="d-flex justify-content-center">
                            <div class="profile-img">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        </div>

                        <h5 class="fw-bold mt-3 mb-1"><?= $user['nama_lengkap'] ?? 'Pengguna' ?></h5>
                        <p class="text-muted small mb-4">Member MyFinance PRO</p>

                        <hr class="opacity-10">

                        <div class="text-start px-3">
                            <div class="mb-3">
                                <div class="info-label">Username</div>
                                <div class="info-value"><?= $user['username'] ?? '-' ?></div>
                            </div>
                            <div class="col-12">
                            <p class="info-label">Password</p>
                            <p class="info-value">•••••••• </p>
                        </div>
                            <div class="mb-4">
                                <div class="info-label">Status Akun</div>
                                <div class="info-value text-success">
                                    <i class="bi bi-patch-check-fill me-1"></i> Aktif
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="edit_profil.php?id=<?= $user['id_user']; ?>" class="btn btn-light btn-sm fw-bold border text-secondary py-2 px-3">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profil
                            </a>
                            <a href="logout.php" class="btn btn-logout btn-sm py-2 mt-2" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar dari Aplikasi
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-muted" style="font-size: 0.7rem;">MyFinanceIly &copy; 2026</p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>