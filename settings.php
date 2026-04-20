<?php
include 'config.php';
cek_login();
$id_user = $_SESSION['user_id'];

// Logika Update Settings
if (isset($_POST['update_settings'])) {
    $p_tabungan = $_POST['p_tabungan'];
    $p_darurat = $_POST['p_darurat'];
    $p_lifestyle = $_POST['p_lifestyle'];
    mysqli_query($conn, "UPDATE settings SET persen_tabungan='$p_tabungan', persen_darurat='$p_darurat', persen_lifestyle='$p_lifestyle', target_nominal=0 WHERE id_user='$id_user'");
    header("Location: index.php?status=success");
}

if (isset($_POST['update_target'])) {
    $target_nom = $_POST['target_nominal'];
    $target_bln = $_POST['target_bulan'];
    $p_darurat  = $_POST['p_darurat_t'];
    mysqli_query($conn, "UPDATE settings SET target_nominal='$target_nom', target_bulan='$target_bln', persen_darurat='$p_darurat' WHERE id_user='$id_user'");
    header("Location: index.php?status=target_active");
}

$s = get_user_settings($id_user, $conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body { 
            background-color: #f4f7fa; 
            font-family: 'Inter', sans-serif; 
            color: #334155;
        }

        .navbar-brand { font-weight: 700; color: #4e73df; }

        .card-custom {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: transform 0.3s ease;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: #eef2ff;
            color: #4e73df;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .form-label-custom {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 0.5px;
        }

        .form-control-custom {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 15px;
            background-color: #f8fafc;
        }

        .form-control-custom:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
        }

        .btn-blue {
            background-color: #4e73df;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .btn-blue:hover {
            background-color: #224abe;
            color: white;
            transform: translateY(-1px);
        }

        .btn-outline-custom {
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-outline-custom:hover:not(:disabled) {
            background-color: #f8fafc;
            border-color: #4e73df;
            color: #4e73df;
        }

        .nav-back {
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .nav-back:hover { color: #4e73df; }

        /* Styling Range Slider */
        .form-range::-webkit-slider-thumb { background: #4e73df; }
        .form-range::-moz-range-thumb { background: #4e73df; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>
    <div class="row g-4 justify-content-center">
        <div class="col-lg-5">
            <div class="card card-custom p-4 h-100 border-top border-primary border-4">
                <div class="icon-box shadow-sm">
                    <i class="bi bi-cpu-fill fs-4"></i>
                </div>
                <h5 class="fw-bold mb-1">Smart Target</h5>
                <p class="text-muted small mb-4">Alokasi otomatis berdasarkan tujuan finansial Anda.</p>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label-custom">Target Tabungan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted small fw-bold">Rp</span>
                            <input type="number" name="target_nominal" class="form-control form-control-custom border-start-0" value="<?= $s['target_nominal'] ?>" placeholder="Contoh: 5000000">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Waktu (Bulan)</label>
                        <input type="number" name="target_bulan" class="form-control form-control-custom" value="<?= $s['target_bulan'] ?>" placeholder="Contoh: 12">
                    </div>
                    <div class="mb-4">
                        <label class="form-label-custom text-primary">Porsi Dana Darurat: <span id="valDarurat"><?= $s['persen_darurat'] ?></span>%</label>
                        <input type="range" class="form-range" name="p_darurat_t" min="0" max="50" step="5" value="<?= $s['persen_darurat'] ?>" oninput="document.getElementById('valDarurat').innerText = this.value">
                    </div>
                    <button type="submit" name="update_target" class="btn btn-blue w-100 mt-auto shadow-sm">
                        Aktifkan Smart Target
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-custom p-4 h-100">
                <div class="icon-box shadow-sm" style="background: #f8fafc; color: #64748b;">
                    <i class="bi bi-sliders fs-4"></i>
                </div>
                <h5 class="fw-bold mb-1">Alokasi Manual</h5>
                <p class="text-muted small mb-4">Atur persentase secara bebas (Wajib 100%).</p>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label-custom text-success">Persen Tabungan (%)</label>
                        <input type="number" name="p_tabungan" class="form-control form-control-custom manual-input" value="<?= $s['persen_tabungan'] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom text-info">Persen Dana Darurat (%)</label>
                        <input type="number" name="p_darurat" class="form-control form-control-custom manual-input" value="<?= $s['persen_darurat'] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom text-primary">Persen Lifestyle (%)</label>
                        <input type="number" name="p_lifestyle" class="form-control form-control-custom manual-input" value="<?= $s['persen_lifestyle'] ?>">
                    </div>
                    
                    <div id="totalBadge" class="alert py-2 text-center small fw-bold mb-4 border-0">
                        Total Alokasi: <span id="currentTotal">0</span>%
                    </div>

                    <button type="submit" id="btnManual" name="update_settings" class="btn btn-outline-custom w-100 py-2">
                        Simpan Konfigurasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const inputs = document.querySelectorAll('.manual-input');
    const badge = document.getElementById('totalBadge');
    const totalSpan = document.getElementById('currentTotal');
    const btn = document.getElementById('btnManual');

    function validate() {
        let total = 0;
        inputs.forEach(i => total += parseInt(i.value || 0));
        totalSpan.innerText = total;

        if (total === 100) {
            badge.style.backgroundColor = "#dcfce7";
            badge.style.color = "#15803d";
            btn.disabled = false;
        } else {
            badge.style.backgroundColor = "#fee2e2";
            badge.style.color = "#b91c1c";
            btn.disabled = true;
        }
    }

    inputs.forEach(i => i.addEventListener('input', validate));
    validate();
</script>

</body>
</html>