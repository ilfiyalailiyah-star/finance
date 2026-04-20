<style>
    .navbar-blue-light {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(67, 97, 238, 0.1);
    }
    
    .navbar-blue-light .navbar-brand {
        color: #1e293b !important;
    }
    
    .navbar-blue-light .nav-link {
        color: #64748b !important;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .navbar-blue-light .nav-link:hover {
        color: #4361ee !important;
        background: rgba(67, 97, 238, 0.05);
        border-radius: 10px;
    }
    
    .navbar-blue-light .nav-link.active {
        color: #4361ee !important;
        background: rgba(67, 97, 238, 0.1);
        border-radius: 10px;
    }

    .navbar-blue-light .text-primary {
        color: #4361ee !important;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light navbar-blue-light sticky-top shadow-sm mb-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
            <div class="bg-primary rounded-3 p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-wallet2 text-white" style="font-size: 18px;"></i>
            </div>
            <span style="letter-spacing: -0.5px;">MyFinance <span class="text-primary">ILY</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="transform: scale(0.85);"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-1 py-2 py-lg-0">
                <?php 
                $current_page = basename($_SERVER['PHP_SELF']); 
                ?>
                
                <li class="nav-item">
                    <a class="nav-link small px-3 <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link small px-3 <?= $current_page == 'semua_transaksi.php' ? 'active' : '' ?>" href="semua_transaksi.php">
                        <i class="bi bi-arrow-left-right me-1"></i> Riwayat
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link small px-3 <?= $current_page == 'settings.php' ? 'active' : '' ?>" href="settings.php">
                        <i class="bi bi-sliders me-1"></i> Settings
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link small px-3 <?= $current_page == 'profil.php' ? 'active' : '' ?>" href="profil.php">
                        <i class="bi bi-person-fill me-1"></i> Profil
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>