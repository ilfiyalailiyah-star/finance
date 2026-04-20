<?php
include 'config.php';
cek_login();

// 1. Tangkap ID dari URL atau Session
$id_target = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : $_SESSION['user_id'];

// 2. Ambil data user dari database
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_target'");
$data_db = mysqli_fetch_assoc($query_user);

if (!$data_db) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='profil.php';</script>";
    exit();
}

// Ambil nilai dari DB (Deteksi nama kolom nama_lengkap/nama_user)
$val_nama     = $data_db['nama_lengkap'] ?? $data_db['nama_user'] ?? $data_db['nama'] ?? '';
$val_username = $data_db['username'] ?? '';
$val_password = $data_db['password'] ?? ''; // Mengambil password asli dari DB

// 3. Proses Update Data
if (isset($_POST['update'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $pass     = mysqli_real_escape_string($conn, $_POST['password']); // Simpan tanpa di-hash

    // Update semua data termasuk password secara langsung
    $sql = "UPDATE users SET 
            nama_lengkap = '$nama', 
            username     = '$username', 
            password     = '$pass' 
            WHERE id_user = '$id_target'";

    if (mysqli_query($conn, $sql)) {
        if ($id_target == $_SESSION['user_id']) {
            $_SESSION['nama_user'] = $nama; 
        }
        header("Location: profil.php?status=success");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
        body { background-color: #f4f7fa; font-family: 'Inter', sans-serif; font-size: 0.85rem; }
        .card-edit { border: none; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .btn-mata { cursor: pointer; background: white; border-left: none; }
        .input-pass { border-right: none; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-edit p-4">
                <h6 class="fw-bold mb-4">Edit Profil</h6>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($val_nama) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($val_username) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="passInput" class="form-control input-pass" value="<?= htmlspecialchars($val_password) ?>" required>
                            <span class="input-group-text btn-mata" id="togglePass">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="update" class="btn btn-primary fw-bold py-2 shadow-sm">Simpan Perubahan</button>
                        <a href="profil.php" class="btn btn-light border text-secondary fw-bold">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const togglePass = document.querySelector('#togglePass');
    const passInput = document.querySelector('#passInput');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePass.addEventListener('click', function () {
        const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passInput.setAttribute('type', type);
        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');
    });
</script>

</body>
</html>