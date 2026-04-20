<?php
include 'config.php';
cek_login();
$id_user = $_SESSION['user_id'];

// 1. DEFINISI BULAN (Wajib di atas agar tidak error di Header)
$bulan_nama = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

// 2. FILTER BULAN & TAHUN
$bulan_pilihan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('n');
$tahun_pilihan = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

// 3. DATA TAHUNAN & GRAFIK TREN
$q_masuk_thn = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi WHERE id_user='$id_user' AND jenis='masuk' AND YEAR(tanggal)='$tahun_pilihan'");
$total_masuk_thn = mysqli_fetch_assoc($q_masuk_thn)['total'] ?? 0;

$q_keluar_thn = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi WHERE id_user='$id_user' AND jenis='keluar' AND YEAR(tanggal)='$tahun_pilihan'");
$total_keluar_thn = mysqli_fetch_assoc($q_keluar_thn)['total'] ?? 0;
$saldo_tahunan = $total_masuk_thn - $total_keluar_thn;

$data_grafik = [];
for ($m = 1; $m <= 12; $m++) {
    $q_g = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi WHERE id_user='$id_user' AND jenis='keluar' AND MONTH(tanggal)='$m' AND YEAR(tanggal)='$tahun_pilihan'");
    $data_grafik[] = mysqli_fetch_assoc($q_g)['total'] ?? 0;
}
$json_grafik = json_encode($data_grafik);

// 4. LOGIKA ALOKASI BULANAN
$settings = get_user_settings($id_user, $conn);
$target_nom = $settings['target_nominal'] ?? 0;
$target_bln = $settings['target_bulan'] ?? 1;
$p_darurat  = $settings['persen_darurat'] ?? 0;

$query_masuk = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi WHERE id_user='$id_user' AND jenis='masuk' AND MONTH(tanggal)='$bulan_pilihan' AND YEAR(tanggal)='$tahun_pilihan'");
$total_masuk = mysqli_fetch_assoc($query_masuk)['total'] ?? 0;

$query_primer = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi WHERE id_user='$id_user' AND kategori='primer' AND jenis='keluar' AND MONTH(tanggal)='$bulan_pilihan' AND YEAR(tanggal)='$tahun_pilihan'");
$total_primer = mysqli_fetch_assoc($query_primer)['total'] ?? 0;

$sisa_bersih = $total_masuk - $total_primer;

if ($target_nom > 0 && $sisa_bersih > 0) {
    $butuh_per_bulan = $target_nom / $target_bln;
    $p_tabungan = ($butuh_per_bulan / $sisa_bersih) * 100;
    if ($p_tabungan > (100 - $p_darurat)) { $p_tabungan = 100 - $p_darurat; }
    $p_lifestyle = 100 - $p_tabungan - $p_darurat;
    $mode_aktif = "Target Mode";
} else {
    $p_tabungan  = $settings['persen_tabungan'] ?? 0;
    $p_lifestyle = $settings['persen_lifestyle'] ?? 0;
    $mode_aktif  = "Manual Mode";
}

$nom_tabungan  = ($sisa_bersih > 0) ? $sisa_bersih * ($p_tabungan / 100) : 0;
$nom_darurat   = ($sisa_bersih > 0) ? $sisa_bersih * ($p_darurat / 100) : 0;
$nom_lifestyle = ($sisa_bersih > 0) ? $sisa_bersih * ($p_lifestyle / 100) : 0;

$query_used_life = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi WHERE id_user='$id_user' AND kategori='lifestyle' AND jenis='keluar' AND MONTH(tanggal)='$bulan_pilihan' AND YEAR(tanggal)='$tahun_pilihan'");
$used_lifestyle = mysqli_fetch_assoc($query_used_life)['total'] ?? 0;
$sisa_kuota_lifestyle = $nom_lifestyle - $used_lifestyle;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        body { background-color: #f4f7fa; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.85rem; color: #334155; }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .bg-gradient-blue { background: linear-gradient(135deg, #4e73df, #224abe); color: white; }
        .text-label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8; }
        .progress { background-color: #f1f5f9; border-radius: 10px; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-0 text-dark">Ringkasan <?= $bulan_nama[$bulan_pilihan] ?> <?= $tahun_pilihan ?></h5>
            <span class="badge bg-white text-primary border shadow-sm mt-1" style="font-size: 0.6rem;"><?= $mode_aktif ?></span>
        </div>
        <form class="d-flex gap-2">
            <select name="bulan" class="form-select form-select-sm border-0 shadow-sm" onchange="this.form.submit()">
                <?php foreach($bulan_nama as $m => $nama): ?>
                    <option value="<?= $m ?>" <?= ($m == $bulan_pilihan ? 'selected' : '') ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>
            <select name="tahun" class="form-select form-select-sm border-0 shadow-sm" onchange="this.form.submit()">
                <?php for($y=date('Y'); $y>=2024; $y--): ?>
                    <option value="<?= $y ?>" <?= ($y == $tahun_pilihan ? 'selected' : '') ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 bg-gradient-blue shadow-lg">
                <p class="text-label text-white opacity-75 mb-1">Pemasukan</p>
                <h4 class="fw-bold mb-0 text-white">Rp <?= number_format($total_masuk) ?></h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-danger border-4">
                <p class="text-label mb-1 text-danger">Pengeluaran Primer</p>
                <h4 class="fw-bold mb-0">Rp <?= number_format($total_primer) ?></h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-success border-4">
                <p class="text-label mb-1 text-success">Sisa Bersih</p>
                <h4 class="fw-bold mb-0">Rp <?= number_format($sisa_bersih) ?></h4>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <div class="row align-items-center">
                    <div class="col-sm-7">
                        <h2 class="fw-bold <?= $sisa_kuota_lifestyle < 0 ? 'text-danger' : 'text-primary' ?> mb-1">Rp <?= number_format($sisa_kuota_lifestyle) ?></h2>
                        <p class="text-muted small mb-3">Sisa Kuota Lifestyle (<?= round($p_lifestyle) ?>%)</p>
                        <span class="badge <?= $sisa_kuota_lifestyle < 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill px-3"><?= $sisa_kuota_lifestyle < 0 ? 'Overbudget' : 'Aman' ?></span>
                    </div>
                    <div class="col-sm-5 mt-3 mt-sm-0">
                        <div style="height: 150px;"><canvas id="myChart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <h6 class="fw-bold mb-3">Alokasi Kantong</h6>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1"><span>Tabungan</span><span class="fw-bold">Rp <?= number_format($nom_tabungan) ?></span></div>
                    <div class="progress" style="height: 6px;"><div class="progress-bar bg-success" style="width: <?= $p_tabungan ?>%"></div></div>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between small mb-1"><span>Dana Darurat</span><span class="fw-bold">Rp <?= number_format($nom_darurat) ?></span></div>
                    <div class="progress" style="height: 6px;"><div class="progress-bar bg-info" style="width: <?= $p_darurat ?>%"></div></div>
                </div>
                <a href="tambah_transaksi.php" class="btn btn-primary w-100 py-2 fw-bold shadow-sm" style="border-radius: 12px;"><i class="bi bi-plus-lg me-1"></i> Transaksi Baru</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-secondary">Rangkuman Tahunan <?= $tahun_pilihan ?></h6>
                <a href="laporan_tahunan.php" class="text-decoration-none small fw-bold">Detail Laporan <i class="bi bi-chevron-right"></i></a>
            </div>
            <div class="card p-3 mb-3">
                <div class="row text-center">
                    <div class="col-4 border-end"><p class="text-label mb-1">Masuk</p><span class="fw-bold text-success">+<?= number_format($total_masuk_thn) ?></span></div>
                    <div class="col-4 border-end"><p class="text-label mb-1">Keluar</p><span class="fw-bold text-danger">-<?= number_format($total_keluar_thn) ?></span></div>
                    <div class="col-4"><p class="text-label mb-1">Saldo</p><span class="fw-bold text-primary"><?= number_format($saldo_tahunan) ?></span></div>
                </div>
            </div>
            <div class="card p-4"><p class="text-label mb-3">Tren Pengeluaran Bulanan</p><div style="height: 180px;"><canvas id="yearlyChart"></canvas></div></div>
        </div>
    </div>
</div>

<script>
    // Logika Data Kosong untuk Doughnut Chart
    const nomTabungan = <?= (float)$nom_tabungan ?>;
    const nomDarurat = <?= (float)$nom_darurat ?>;
    const nomLifestyle = <?= (float)$nom_lifestyle ?>;

    let chartData, chartColors;

    // Cek apakah semua data nol
    if (nomTabungan === 0 && nomDarurat === 0 && nomLifestyle === 0) {
        chartData = [1]; // Berikan nilai 1 agar lingkaran terbentuk
        chartColors = ['#e2e8f0']; // Warna abu-abu muda (placeholder)
    } else {
        chartData = [nomTabungan, nomDarurat, nomLifestyle];
        chartColors = ['#198754', '#0dcaf0', '#4361ee'];
    }

    // Doughnut Chart
    new Chart(document.getElementById('myChart'), {
        type: 'doughnut',
        data: {
            labels: ['Tabungan', 'Darurat', 'Lifestyle'],
            datasets: [{
                data: chartData,
                backgroundColor: chartColors,
                borderWidth: 0, 
                cutout: '80%',
                borderRadius: chartData[0] === 1 && chartColors[0] === '#e2e8f0' ? 0 : 5 // Lengkungan ujung bar
            }]
        },
        options: { 
            plugins: { 
                legend: { display: false },
                tooltip: {
                    // Matikan tooltip jika hanya data placeholder
                    enabled: !(chartData[0] === 1 && chartColors[0] === '#e2e8f0')
                }
            }, 
            maintainAspectRatio: false,
            // Animasi halus
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    });

    // Bar Chart (Tetap seperti sebelumnya namun dengan warna biru yang lebih fresh)
    new Chart(document.getElementById('yearlyChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{ 
                label: 'Pengeluaran', 
                data: <?= $json_grafik ?>, 
                backgroundColor: '#4361ee', 
                borderRadius: 6 
            }]
        },
        options: { 
            maintainAspectRatio: false, 
            plugins: { legend: { display: false } }, 
            scales: { 
                y: { 
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { font: { size: 10 } }
                }, 
                x: { grid: { display: false } } 
            } 
        }
    });
</script>
</body>
</html>