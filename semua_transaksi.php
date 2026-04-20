<?php
include 'config.php';
cek_login();
$id_user = $_SESSION['user_id'];

// --- LOGIKA FILTER RENTANG WAKTU ---
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

// --- LOGIKA HAPUS ---
if (isset($_GET['hapus'])) {
    $id_del = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi='$id_del' AND id_user='$id_user'");
    header("Location: semua_transaksi.php?tgl_mulai=$tgl_mulai&tgl_akhir=$tgl_akhir&status=deleted");
    exit();
}

// --- QUERY DENGAN FILTER TANGGAL ---
$query = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_user='$id_user' 
  AND tanggal BETWEEN '$tgl_mulai' AND '$tgl_akhir' 
  ORDER BY tanggal DESC");
  ?>

  <!DOCTYPE html>
  <html lang="id">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - MyFinance PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
        body { background-color: #f4f7fa; font-family: 'Inter', sans-serif; font-size: 0.82rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 1px solid #ddd; padding: 4px 10px; }
        .badge-income { background-color: #e6fcf5; color: #099268; border: 1px solid #c3fae8; }
        .badge-expense { background-color: #fff5f5; color: #fa5252; border: 1px solid #ffe3e3; }
        .table thead th { background-color: #f8f9fa; font-size: 0.72rem; text-transform: uppercase; color: #666; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container pb-5">
        <div class="row mb-3 align-items-end g-2">
            <div class="col-md-6">
                <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>
                <p class="text-muted small mb-0">Periode: <?= date('d M', strtotime($tgl_mulai)) ?> - <?= date('d M Y', strtotime($tgl_akhir)) ?></p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="tambah_transaksi.php" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm fw-bold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah
                </a>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12 mx-auto"> <div class="card shadow-sm border-0 p-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-5 col-5">
                        <label class="form-label small fw-bold mb-1 text-muted">Dari Tanggal</label>
                        <input type="date" name="tgl_mulai" class="form-control form-control-sm border-light-subtle" value="<?= $tgl_mulai ?>">
                    </div>
                    <div class="col-md-5 col-5">
                        <label class="form-label small fw-bold mb-1 text-muted">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" class="form-control form-control-sm border-light-subtle" value="<?= $tgl_akhir ?>">
                    </div>
                    <div class="col-md-2 col-2">
                        <button type="submit" class="btn btn-dark btn-sm w-100 shadow-sm" style="height: 31px;">
                            <i class="bi bi-filter"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table id="tabelTransaksi" class="table table-hover align-middle mb-0" style="width:100%">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Kategori</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="text-muted"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                            <td>
                                <div class="fw-bold mb-0"><?= htmlspecialchars($row['keterangan']) ?></div>
                                <span class="badge <?= $row['jenis'] == 'masuk' ? 'badge-income' : 'badge-expense' ?>" style="font-size: 0.6rem;">
                                    <?= strtoupper($row['jenis']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="text-capitalize small text-secondary">
                                    <?= ($row['jenis'] == 'masuk') ? '<span class="text-muted">-</span>' : ($row['kategori'] ?: '-') ?>
                                </span>
                            </td>
                            <td class="text-end fw-bold <?= $row['jenis'] == 'masuk' ? 'text-success' : 'text-danger' ?>">
                                Rp <?= number_format($row['jumlah']) ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="edit_transaksi.php?id=<?= $row['id_transaksi'] ?>" class="text-primary"><i class="bi bi-pencil-square"></i></a>
                                    <a href="?hapus=<?= $row['id_transaksi'] ?>&tgl_mulai=<?= $tgl_mulai ?>&tgl_akhir=<?= $tgl_akhir ?>" 
                                     class="text-danger" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
                                 </div>
                             </td>
                         </tr>
                     <?php endwhile; ?>
                 </tbody>
             </table>
         </div>
     </div>
 </div>

 <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

 <script>
    $(document).ready(function() {
        $('#tabelTransaksi').DataTable({
        "order": [[ 0, "desc" ]], // Urutan tanggal terbaru
        "pageLength": 10,
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampil _MENU_ data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ transaksi",
            "paginate": {
                "next": "Lanjut",
                "previous": "Balik"
            }
        }
    });
    });
</script>

</body>
</html>