<?php
include 'config.php';
cek_login();
$id_user = $_SESSION['user_id'];

// 1. LOGIKA AMBIL DAFTAR TAHUN SECARA DINAMIS (Bebas & Otomatis)
$q_list_tahun = mysqli_query($conn, "SELECT DISTINCT YEAR(tanggal) as thn FROM transaksi WHERE id_user='$id_user' ORDER BY thn DESC");
$list_tahun = [];
while($row_t = mysqli_fetch_assoc($q_list_tahun)) {
    $list_tahun[] = $row_t['thn'];
}
// Pastikan tahun ini selalu ada di pilihan meskipun belum ada transaksi
if (!in_array(date('Y'), $list_tahun)) {
    $list_tahun[] = (int)date('Y');
    rsort($list_tahun); // Urutkan dari yang terbaru
}

// Filter Tahun Aktif
$tahun_pilih = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

// 2. QUERY TOTAL TAHUNAN
$q_total = mysqli_query($conn, "SELECT 
    SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as total_keluar
    FROM transaksi WHERE id_user='$id_user' AND YEAR(tanggal)='$tahun_pilih'");
$res_total = mysqli_fetch_assoc($q_total);
$t_masuk = $res_total['total_masuk'] ?? 0;
$t_keluar = $res_total['total_keluar'] ?? 0;
$t_saldo = $t_masuk - $t_keluar;

// 3. QUERY DATA BULANAN
$bulanan = [];
$labels = [1=>'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
for ($m = 1; $m <= 12; $m++) {
    $q = mysqli_query($conn, "SELECT 
        SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) as m,
        SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as k
        FROM transaksi WHERE id_user='$id_user' AND MONTH(tanggal)='$m' AND YEAR(tanggal)='$tahun_pilih'");
    $row = mysqli_fetch_assoc($q);
    $bulanan[$m] = [
        'masuk' => $row['m'] ?? 0,
        'keluar' => $row['k'] ?? 0
    ];
}

// 4. QUERY KATEGORI TERBOROS
$q_kat = mysqli_query($conn, "SELECT kategori, SUM(jumlah) as total FROM transaksi 
    WHERE id_user='$id_user' AND jenis='keluar' AND YEAR(tanggal)='$tahun_pilih' 
    GROUP BY kategori ORDER BY total DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tahunan - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        body { background-color: #f4f7fa; font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .nav-link-back { text-decoration: none; color: #64748b; font-weight: 600; transition: 0.3s; }
        .nav-link-back:hover { color: #4e73df; transform: translateX(-3px); }
        .text-label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8; }
        .input-group-custom { background: white; border-radius: 12px; padding: 5px 15px; border: 1px solid rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-4">
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-7">
            <a href="index.php" class="nav-link-back d-inline-flex align-items-center">
                <i class="bi bi-arrow-left-circle-fill fs-4 me-2"></i> Dashboard Utama
            </a>
        </div>
        <div class="col-md-5">
            <form method="GET" action="" class="d-flex justify-content-md-end">
                <div class="input-group-custom shadow-sm d-flex align-items-center">
                    <span class="text-label me-3">Pilih Tahun:</span>
                    <select name="tahun" class="form-select border-0 fw-bold text-primary p-0" style="width: auto; background: none; cursor: pointer;" onchange="this.form.submit()">
                        <?php foreach($list_tahun as $y): ?>
                            <option value="<?= $y ?>" <?= ($y == $tahun_pilih ? 'selected' : '') ?>><?= $y ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <h4 class="fw-bold mb-4">Laporan Tahunan <span class="text-primary"><?= $tahun_pilih ?></span></h4>

    <div class="row g-3 mb-4 text-center text-md-start">
        <div class="col-md-4">
            <div class="card p-4">
                <p class="text-label mb-1">Total Pemasukan</p>
                <h3 class="fw-bold text-success mb-0">Rp <?= number_format($t_masuk) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <p class="text-label mb-1">Total Pengeluaran</p>
                <h3 class="fw-bold text-danger mb-0">Rp <?= number_format($t_keluar) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 bg-primary text-white">
                <p class="text-label text-white opacity-75 mb-1">Selisih (Tabungan)</p>
                <h3 class="fw-bold mb-0">Rp <?= number_format($t_saldo) ?></h3>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4 shadow-sm">
                <h6 class="fw-bold mb-4">Arus Kas Per Bulan</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="text-label">
                                <th class="border-0">Bulan</th>
                                <th class="border-0">Pemasukan</th>
                                <th class="border-0">Pengeluaran</th>
                                <th class="border-0 text-end">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bulanan as $m => $data): $s_bln = $data['masuk'] - $data['keluar']; ?>
                            <tr>
                                <td class="fw-semibold"><?= $labels[$m] ?></td>
                                <td class="text-success small">Rp <?= number_format($data['masuk']) ?></td>
                                <td class="text-danger small">Rp <?= number_format($data['keluar']) ?></td>
                                <td class="fw-bold text-end <?= $s_bln < 0 ? 'text-danger' : 'text-primary' ?>">
                                    Rp <?= number_format($s_bln) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 border-0 shadow-sm mb-4">
                <h6 class="fw-bold mb-4">Penggunaan Anggaran</h6>
                <?php if(mysqli_num_rows($q_kat) > 0): ?>
                    <?php while($kat = mysqli_fetch_assoc($q_kat)): 
                        $persen = ($t_keluar > 0) ? ($kat['total'] / $t_keluar) * 100 : 0;
                    ?>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-capitalize fw-semibold"><?= $kat['kategori'] ?></span>
                            <span class="text-muted"><?= round($persen) ?>%</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar bg-primary shadow-sm" style="width: <?= $persen ?>%"></div>
                        </div>
                        <div class="text-end mt-1" style="font-size: 0.75rem;">Rp <?= number_format($kat['total']) ?></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center py-4"><i class="bi bi-inbox text-muted fs-1"></i><p class="text-muted small mt-2">Belum ada data</p></div>
                <?php endif; ?>
            </div>

            <div class="card p-4 bg-soft-primary border-0">
                <h6 class="fw-bold mb-2">💡 Ringkasan Analisis</h6>
                <p class="small mb-0 text-dark" style="line-height: 1.6;">
                    <?php if($t_saldo > 0): ?>
                        Tahun ini Anda berhasil menghemat <strong><?= round(($t_saldo/$t_masuk)*100) ?>%</strong> dari total pemasukan. Pertahankan pola belanja ini!
                    <?php else: ?>
                        Hati-hati, pengeluaran tahun ini melampaui pemasukan. Fokuslah mengurangi kategori pengeluaran terbesar di atas.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>