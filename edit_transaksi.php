<?php
include 'config.php';
cek_login();
$id_user = $_SESSION['user_id'];

// Ambil ID dari URL
$id_edit = $_GET['id'];

// Ambil data lama untuk ditampilkan di form
$query_lama = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi='$id_edit' AND id_user='$id_user'");
$data = mysqli_fetch_assoc($query_lama);

if (!$data) { header("Location: semua_transaksi.php"); exit(); }

if (isset($_POST['update'])) {
    $tanggal    = $_POST['tanggal'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $jumlah     = $_POST['jumlah'];
    $jenis      = $_POST['jenis'];
    $kategori   = ($jenis == 'masuk') ? "NULL" : "'".$_POST['kategori']."'";

    $query_update = "UPDATE transaksi SET 
                     tanggal='$tanggal', 
                     keterangan='$keterangan', 
                     jumlah='$jumlah', 
                     jenis='$jenis', 
                     kategori=$kategori 
                     WHERE id_transaksi='$id_edit' AND id_user='$id_user'";

    if (mysqli_query($conn, $query_update)) {
        header("Location: semua_transaksi.php?status=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
        body { background-color: #f4f7fa; font-family: 'Inter', sans-serif; font-size: 0.85rem; height: 100vh; display: flex; align-items: center; }
        .card-edit { border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); background: #fff; }
        .form-label { font-weight: 600; color: #444; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="mb-3">
                <a href="semua_transaksi.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Batal</a>
            </div>
            <div class="card card-edit p-4">
                <h6 class="fw-bold mb-4"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Transaksi</h6>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="jenis" id="jenis" class="form-select" onchange="toggleKat()" required>
                            <option value="masuk" <?= $data['jenis'] == 'masuk' ? 'selected' : '' ?>>Uang Masuk</option>
                            <option value="keluar" <?= $data['jenis'] == 'keluar' ? 'selected' : '' ?>>Uang Keluar</option>
                        </select>
                    </div>
                    <div id="kat_box" class="mb-3 p-2 bg-light rounded" style="display: <?= $data['jenis'] == 'keluar' ? 'block' : 'none' ?>;">
                        <label class="form-label text-primary">Kategori</label>
                        <select name="kategori" class="form-select border-primary">
                            <option value="primer" <?= $data['kategori'] == 'primer' ? 'selected' : '' ?>>Primer</option>
                            <option value="lifestyle" <?= $data['kategori'] == 'lifestyle' ? 'selected' : '' ?>>Lifestyle</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="<?= $data['keterangan'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah (Rp)</label>
                        <input type="number" name="jumlah" class="form-control fw-bold" value="<?= $data['jumlah'] ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleKat() {
    const jenis = document.getElementById('jenis').value;
    document.getElementById('kat_box').style.display = (jenis === 'keluar') ? 'block' : 'none';
}
</script>
</body>
</html>