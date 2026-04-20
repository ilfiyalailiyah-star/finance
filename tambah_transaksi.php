<?php
include 'config.php';
cek_login();

if (isset($_POST['simpan'])) {
    $id_user    = $_SESSION['user_id'];
    $tanggal    = $_POST['tanggal'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $jumlah     = $_POST['jumlah'];
    $jenis      = $_POST['jenis'];
    
    // Logika kategori: Jika masuk, set NULL. Jika keluar, ambil dari input.
    $kategori   = ($jenis == 'masuk') ? "NULL" : "'".$_POST['kategori']."'";

    $query = "INSERT INTO transaksi (id_user, tanggal, keterangan, jumlah, jenis, kategori) 
              VALUES ('$id_user', '$tanggal', '$keterangan', '$jumlah', '$jenis', $kategori)";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=success");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
        
        body { 
            background-color: #f4f7fa; 
            font-family: 'Inter', sans-serif; 
            font-size: 0.85rem; 
            height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .card-compact { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
            background: #fff;
        }

        .form-label { font-weight: 600; color: #444; margin-bottom: 0.2rem; font-size: 0.8rem; }
        
        .form-control, .form-select {
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
        }

        .input-group-text {
            background: #f8f9fa;
            font-size: 0.8rem;
            font-weight: 600;
            border-color: #e0e0e0;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4e73df, #224abe);
            border: none;
            font-weight: 600;
            padding: 0.6rem;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        .bg-category-box {
            background-color: #f0f4ff;
            border: 1px dashed #4e73df;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 col-sm-10">
            <div class="mb-3">
                <a href="index.php" class="text-decoration-none text-muted small">
                    <i class="bi bi-arrow-left me-1"></i> Dashboard
                </a>
            </div>
            
            <div class="card card-compact p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                        <i class="bi bi-plus-circle-fill text-primary fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-0">Catat Transaksi</h6>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tipe Transaksi</label>
                        <select name="jenis" id="jenis" class="form-select" onchange="toggleKategori()" required>
                            <option value="masuk">Uang Masuk (Income)</option>
                            <option value="keluar" selected>Uang Keluar (Expense)</option>
                        </select>
                    </div>

                    <div id="section_kategori" class="mb-3 p-3 rounded-3 bg-category-box">
                        <label class="form-label text-primary">Kategori Biaya</label>
                        <select name="kategori" class="form-select border-primary shadow-sm">
                            <option value="primer">Primer (Kebutuhan Pokok)</option>
                            <option value="lifestyle">Lifestyle (Keinginan/Hobi)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Beli apa hari ini?" required>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Jumlah (Rp)</label>
                            <div class="input-group">
                                <input type="number" name="jumlah" class="form-control" placeholder="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="simpan" class="btn btn-primary shadow-sm">
                            Simpan Data
                        </button>
                        <a href="index.php" class="btn btn-light btn-sm text-muted">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi untuk menyembunyikan/menampilkan kategori secara dinamis
function toggleKategori() {
    const jenis = document.getElementById('jenis').value;
    const section = document.getElementById('section_kategori');
    if (jenis === 'keluar') {
        section.style.display = 'block';
    } else {
        section.style.display = 'none';
    }
}

// Jalankan saat load pertama kali untuk memastikan status kategori benar
window.onload = toggleKategori;
</script>

</body>
</html>